<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::table('notification_templates')->updateOrInsert(['act' => 'EVER_CODE'], [
            'name' => 'Verification - Email',
            'subject' => 'Email Verification Code',
            'push_title' => '{{site_name}} Verification Center',
            'email_body' => '<div>Your email verification code is: <b style="font-size:24px">{{code}}</b></div><br><div>Enter this code to complete your account verification. If you did not request it, please ignore this message.</div>',
            'sms_body' => '---',
            'push_body' => '---',
            'shortcodes' => json_encode(['code' => 'Email verification code']),
            'email_status' => 1,
            'email_sent_from_name' => '{{site_name}} Verification Center',
            'email_sent_from_address' => null,
            'sms_status' => 0,
            'sms_sent_from' => null,
            'push_status' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('notification_templates')->updateOrInsert(['act' => 'SVER_CODE'], [
            'name' => 'Verification - SMS',
            'subject' => 'Verify Your Mobile Number',
            'push_title' => '{{site_name}} Verification Center',
            'email_body' => '---',
            'sms_body' => 'Your mobile verification code is {{code}}. Enter this code to verify your mobile number.',
            'push_body' => '---',
            'shortcodes' => json_encode(['code' => 'SMS verification code']),
            'email_status' => 0,
            'email_sent_from_name' => null,
            'email_sent_from_address' => null,
            'sms_status' => 1,
            'sms_sent_from' => null,
            'push_status' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        DB::table('notification_templates')->whereIn('act', ['EVER_CODE', 'SVER_CODE'])->delete();
    }
};
