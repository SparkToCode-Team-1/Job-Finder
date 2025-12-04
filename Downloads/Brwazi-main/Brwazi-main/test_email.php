<?php

use Illuminate\Support\Facades\Mail;

try {
    Mail::raw('Test email from Brwaz Platform', function ($msg) {
        $msg->to('test@example.com')
            ->subject('Test Email from Brwaz');
    });

    echo "✅ Email sent successfully!" . PHP_EOL;
    echo "Username: " . env('MAIL_USERNAME') . PHP_EOL;
    echo "From: " . env('MAIL_FROM_ADDRESS') . PHP_EOL;

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . PHP_EOL;
}
