@php
    $user = auth()->user();
    $displayName = $user->full_name ?? trim(($user->fname . ' ' . $user->lname)) ?: 'مستخدم';
    $bioParagraphs = $user->bio ? array_filter(preg_split('/\r\n|\n|\r/', trim($user->bio))) : [];
@endphp
<x-layout>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- بطاقة الملف الشخصي -->
            <section
                class="relative bg-white rounded  shadow-sm overflow-hidden p-6 sm:p-10 mb-12">
                <div class="flex flex-col lg:flex-row-reverse gap-10">
                    <!-- صورة المستخدم + زر -->
                    <div class="w-full lg:w-80 flex flex-col items-center gap-5">
                        <div class="relative">
                            <div
                                class="h-56 w-56 rounded-2xl overflow-hidden bg-gradient-to-br from-indigo-500 to-violet-600 ring-4 ring-indigo-100 flex items-center justify-center shadow-lg">
                                @if($user->ProfileImage)
                                    <img src="{{ asset('storage/' . $user->ProfileImage) }}" alt="صورة المستخدم"
                                        class="h-full w-full object-cover">
                                @else
                                    <i class="fas fa-user text-white text-7xl"></i>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('user.profile') }}"
                            class=" text-center bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-semibold transition flex items-center justify-center gap-2 shadow-sm">
                            <i class="fa-solid fa-pen-to-square"></i> تعديل الملف الشخصي
                        </a>
                    </div>

                    <!-- محتوى النص -->
                    <div class="flex-1 flex flex-col lg:pr-8">
                        <div class="flex items-start gap-6">
                            <!-- أيقونات جانبية -->
                            <div class="flex flex-col items-center gap-4 pt-2">

                                <div class="relative">
                                    <a href="{{ route('user.messages') }}"
                                        class="h-12 w-12 rounded-full bg-cyan-600/10 text-cyan-600 flex items-center justify-center hover:scale-105 transition shadow-sm focus:outline-none focus:ring-2 focus:ring-cyan-400"
                                        title="المراسلات">
                                        <i class="fa-solid fa-comments"></i>
                                    </a>
                                    <span
                                        class="absolute -top-1 -right-1 bg-rose-500 text-white text-[10px] font-bold h-5 w-5 rounded-full flex items-center justify-center shadow">
                                        {{ $user->unread_messages_count ?: 0 }}
                                    </span>
                                </div>
                            </div>
                            <!-- العنوان والنص -->
                            <div class="flex-1 space-y-5">
                                <div>
                                    <div class="flex items-center gap-3 mb-2">
                                        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#9B4F9F] tracking-tight">
                                            {{ $displayName }}
                                        </h1>
                                        @if($user->isVerified())
                                            <div class="flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium
                                                @if($user->isPremium()) bg-amber-100 text-amber-700
                                                @else bg-blue-100 text-blue-700 @endif">
                                                <i class="{{ $user->status_icon }} text-xs"></i>
                                                {{ $user->status_label }}
                                            </div>
                                        @endif
                                    </div>
                                    <p class="text-sm sm:text-base text-cyan-700 font-medium flex items-center my-2">
                                        <i class="fas fa-sparkles text-cyan-500"></i>
                                        {{ $user->tagline ?: 'لم يتم تحديد التخصص بعد' }}
                                    </p>
                                </div>
                                <div class="flex flex-wrap gap-3">
                                    <span
                                        class="px-3 py-1 text-xs sm:text-sm rounded-full bg-indigo-50 text-indigo-700 flex items-center gap-1">
                                        <i class="fas fa-id-badge text-xs"></i>
                                        عضو منذ {{ $user->created_at?->diffForHumans() }}
                                    </span>
                                    @if($user->country)
                                        <span
                                            class="px-3 py-1 text-xs sm:text-sm rounded-full bg-violet-50 text-violet-700 flex items-center gap-1">
                                            <i class="fas fa-location-dot text-xs"></i>{{ $user->country }}
                                        </span>
                                    @endif

                                    <!-- Status Badge -->
                                    <span class="px-3 py-1 text-xs sm:text-sm rounded-full flex items-center gap-1
                                        @switch($user->status)
                                            @case(0) bg-gray-100 text-gray-600 @break
                                            @case(1) bg-blue-100 text-blue-600 @break
                                            @case(2) bg-amber-100 text-amber-600 @break
                                            @case(3) bg-red-100 text-red-600 @break
                                            @default bg-gray-100 text-gray-600
                                        @endswitch">
                                        <i class="{{ $user->status_icon }} text-xs"></i>
                                        {{ $user->status_label }}
                                    </span>
                                </div>
                                <div class="space-y-4 leading-relaxed text-gray-700 text-[15px]">
                                    @if(count($bioParagraphs))
                                        @foreach($bioParagraphs as $para)
                                            <p>{{ $para }}</p>
                                        @endforeach
                                    @else
                                        <p class="text-gray-500">هذا النص أو العديد من النصوص هذا مثال لنص يمكن أن يستبدل في
                                            نفس المساحة. يمكنك تعديل النبذة من زر تعديل الملف الشخصي.</p>
                                        <p class="text-gray-500">أضف تفاصيل عن خبراتك، مجالات اهتمامك، وأي معلومات تعرّف بك
                                            بشكل أفضل.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- زر إضافة أسفل اليسار -->
                <div class="absolute bottom-4 left-4">
                    <button
                        class="h-12 w-12 rounded-full bg-indigo-600 text-white flex items-center justify-center shadow-lg hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-300 transition"
                        title="إضافة">
                        <i class="fas fa-plus text-lg"></i>
                    </button>
                </div>
            </section>
        </div>
    </div>
</x-layout>
