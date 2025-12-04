<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\ArtworkRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class MessagingController extends Controller
{
    /**
     * عرض صفحة المراسلات الرئيسية
     */
    public function index()
    {
        $user = Auth::user();

        // الحصول على المحادثات مع آخر رسالة
        $conversations = Conversation::where('user1_id', $user->id)
            ->orWhere('user2_id', $user->id)
            ->with(['user1', 'user2', 'lastMessag   e.sender'])
            ->orderBy('last_message_at', 'desc')
            ->get();

        // تحديد المستخدم الآخر في كل محادثة
        $conversations->map(function ($conversation) use ($user) {
            $conversation->otherUser = $conversation->getOtherUser($user->id);
            $conversation->unreadCount = $conversation->unreadMessagesCount($user->id);
            return $conversation;
        });

        return view('userViwes.messages', compact('conversations'));
    }

    /**
     * عرض محادثة محددة
     */
    public function show(Conversation $conversation)
    {
        $user = Auth::user();

        // التحقق من أن المستخدم جزء من المحادثة
        if ($conversation->user1_id !== $user->id && $conversation->user2_id !== $user->id) {
            abort(403, 'غير مسموح لك بالوصول لهذه المحادثة');
        }

        // تحديد المستخدم الآخر
        $otherUser = $conversation->getOtherUser($user->id);

        // الحصول على الرسائل مع العلاقات
        $messages = $conversation->messages()
            ->with(['sender', 'artworkRequest'])
            ->get();

        // تعليم الرسائل كمقروءة
        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('userViwes.conversation', compact('conversation', 'messages', 'otherUser'));
    }

    /**
     * بدء محادثة جديدة مع مستخدم
     */
    public function startConversation(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = Auth::user();
        $otherUserId = $request->user_id;

        // منع المستخدم من محادثة نفسه
        if ($user->id == $otherUserId) {
            return redirect()->back()->with('error', 'لا يمكنك بدء محادثة مع نفسك');
        }

        // إنشاء أو الحصول على المحادثة
        $conversation = Conversation::createOrGet($user->id, $otherUserId);

        return redirect()->route('user.conversation', $conversation);
    }

    /**
     * إرسال رسالة نصية
     */
    public function sendMessage(Request $request, Conversation $conversation)
    {
        $user = Auth::user();

        // التحقق من صحة الطلب
        $request->validate([
            'content' => 'required_without:image|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max
        ]);

        // التحقق من أن المستخدم جزء من المحادثة
        if ($conversation->user1_id !== $user->id && $conversation->user2_id !== $user->id) {
            abort(403, 'غير مسموح لك بإرسال رسائل في هذه المحادثة');
        }

        $imagePath = null;

        // رفع الصورة إن وجدت
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('messages', 'public');
        }

        // تحديد نوع الرسالة
        $messageType = Message::determineType($request->content, $imagePath);

        // إنشاء الرسالة
        $message = $conversation->messages()->create([
            'sender_id' => $user->id,
            'content' => $request->content,
            'image_path' => $imagePath,
            'type' => $messageType,
        ]);

        // تحديث وقت آخر رسالة في المحادثة
        $conversation->updateLastMessageTime();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message->load('sender'),
            ]);
        }

        return redirect()->back()->with('success', 'تم إرسال الرسالة بنجاح');
    }

    /**
     * إرسال طلب لوحة فنية
     */
    public function sendArtworkRequest(Request $request, Conversation $conversation)
    {
        $user = Auth::user();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'budget' => 'nullable|numeric|min:0',
            'deadline' => 'nullable|date|after:today',
            'reference_images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:1024', // 1MB per image
        ]);

        // التحقق من أن المستخدم جزء من المحادثة
        if ($conversation->user1_id !== $user->id && $conversation->user2_id !== $user->id) {
            abort(403, 'غير مسموح لك بإرسال طلبات في هذه المحادثة');
        }

        // تحديد الفنان (المستخدم الآخر)
        $artistId = $conversation->getOtherUser($user->id)->id;

        DB::beginTransaction();
        try {
            // رفع الصور المرجعية
            $referenceImages = [];
            if ($request->hasFile('reference_images')) {
                foreach ($request->file('reference_images') as $image) {
                    $referenceImages[] = $image->store('artwork-requests', 'public');
                }
            }

            // إنشاء رسالة الطلب
            $message = $conversation->messages()->create([
                'sender_id' => $user->id,
                'content' => "طلب لوحة: {$request->title}",
                'type' => 'artwork_request',
            ]);

            // إنشاء طلب اللوحة
            $artworkRequest = ArtworkRequest::create([
                'requester_id' => $user->id,
                'artist_id' => $artistId,
                'message_id' => $message->id,
                'title' => $request->title,
                'description' => $request->description,
                'budget' => $request->budget,
                'deadline' => $request->deadline,
                'reference_images' => $referenceImages,
                'status' => ArtworkRequest::STATUS_PENDING,
            ]);

            // تحديث وقت آخر رسالة
            $conversation->updateLastMessageTime();

            DB::commit();

            return redirect()->back()->with('success', 'تم إرسال طلب اللوحة بنجاح');

        } catch (\Exception $e) {
            DB::rollback();

            // حذف الصور المرفوعة في حالة الخطأ
            foreach ($referenceImages as $imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            return redirect()->back()->with('error', 'حدث خطأ أثناء إرسال الطلب');
        }
    }

    /**
     * الرد على طلب لوحة (قبول/رفض)
     */
    public function respondToArtworkRequest(Request $request, ArtworkRequest $artworkRequest)
    {
        $user = Auth::user();

        $request->validate([
            'action' => 'required|in:accept,reject',
            'notes' => 'nullable|string|max:500',
        ]);

        // التحقق من أن المستخدم هو الفنان المطلوب منه
        if ($artworkRequest->artist_id !== $user->id) {
            abort(403, 'غير مسموح لك بالرد على هذا الطلب');
        }

        // التحقق من أن الطلب لا يزال معلقاً
        if ($artworkRequest->status !== ArtworkRequest::STATUS_PENDING) {
            return redirect()->back()->with('error', 'لا يمكن تعديل هذا الطلب');
        }

        // تطبيق الإجراء
        if ($request->action === 'accept') {
            $artworkRequest->accept($request->notes);
            $statusMessage = 'تم قبول طلب اللوحة';
        } else {
            $artworkRequest->reject($request->notes);
            $statusMessage = 'تم رفض طلب اللوحة';
        }

        // إنشاء رسالة تلقائية بالرد
        $artworkRequest->message->conversation->messages()->create([
            'sender_id' => $user->id,
            'content' => $statusMessage . ($request->notes ? ": {$request->notes}" : ''),
            'type' => 'text',
        ]);

        // تحديث وقت آخر رسالة
        $artworkRequest->message->conversation->updateLastMessageTime();

        return redirect()->back()->with('success', $statusMessage);
    }

    /**
     * البحث عن المستخدمين لبدء محادثة
     */
    public function searchUsers(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2',
        ]);

        $query = $request->get('q');
        $currentUser = Auth::user();

        $users = User::where('id', '!=', $currentUser->id)
            ->where(function ($q) use ($query) {
                $q->whereRaw("CONCAT(fname, ' ', lname) LIKE ?", ["%{$query}%"])
                    ->orWhere('email', 'like', "%{$query}%");
            })
            ->limit(10)
            ->get(['id', 'fname', 'lname', 'ProfileImage', 'tagline', 'status']);

        return response()->json($users);
    }

    /**
     * تعليم جميع الرسائل في المحادثة كمقروءة
     */
    public function markAsRead(Conversation $conversation)
    {
        $user = Auth::user();

        // التحقق من أن المستخدم جزء من المحادثة
        if ($conversation->user1_id !== $user->id && $conversation->user2_id !== $user->id) {
            abort(403);
        }

        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return response()->json(['success' => true]);
    }
}
