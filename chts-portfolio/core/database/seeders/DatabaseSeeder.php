<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Extension;
use App\Models\Frontend;
use App\Models\NotificationTemplate;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate([
            'email' => 'test@example.com',
        ], [
            'firstname' => 'Test',
            'lastname' => 'User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);

        Admin::query()->updateOrCreate([
            'email' => 'admin@site.com',
        ], [
            'name' => 'Super Admin',
            'username' => 'admin',
            'email' => 'admin@site.com',
            'password' => Hash::make('admin12345'),
        ]);

        // Notification templates (from laramin/install/database.sql)
        NotificationTemplate::query()->updateOrCreate([
            'act' => 'PASS_RESET_CODE',
        ], [
            'name' => 'Password - Reset - Code',
            'subject' => 'Password Reset',
            'push_title' => '{{site_name}} Password Reset Code',
            'email_body' => "<div>We've received a request to reset the password for your account on <b>{{time}}</b>. The request originated from\r\n            the following IP address: <b>{{ip}}</b>, using <b>{{browser}}</b> on <b>{{operating_system}}</b>.\r\n    </div><br>\r\n    <div><span>To proceed with the password reset, please use the following account recovery code</span>: <span><b><font size=\"6\">{{code}}</font></b></span></div><br>\r\n    <div><span>If you did not initiate this password reset request, please disregard this message. Your account security\r\n            remains our top priority, and we advise you to take appropriate action if you suspect any unauthorized\r\n            access to your account.</span></div>",
            'sms_body' => 'To proceed with the password reset, please use the following account recovery code: {{code}}',
            'push_body' => 'To proceed with the password reset, please use the following account recovery code: {{code}}',
            'shortcodes' => [
                'code' => 'Verification code for password reset',
                'ip' => 'IP address of the user',
                'browser' => 'Browser of the user',
                'operating_system' => 'Operating system of the user',
                'time' => 'Time of the request',
            ],
            'email_status' => 1,
            'email_sent_from_name' => '{{site_name}} Authentication Center',
            'email_sent_from_address' => null,
            'sms_status' => 0,
            'sms_sent_from' => null,
            'push_status' => 0,
        ]);

        NotificationTemplate::query()->updateOrCreate([
            'act' => 'PASS_RESET_DONE',
        ], [
            'name' => 'Password - Reset - Confirmation',
            'subject' => 'Password Reset Successful',
            'push_title' => null,
            'email_body' => '<div><div><span>We are writing to inform you that the password reset for your account was successful. This action was completed at {{time}} from the following browser</span>: <span>{{browser}}</span><span>on {{operating_system}}, with the IP address</span>: <span>{{ip}}</span>.</div><br><div><span>Your account security is our utmost priority, and we are committed to ensuring the safety of your information. If you did not initiate this password reset or notice any suspicious activity on your account, please contact our support team immediately for further assistance.</span></div></div>',
            'sms_body' => 'We are writing to inform you that the password reset for your account was successful.',
            'push_body' => 'We are writing to inform you that the password reset for your account was successful.',
            'shortcodes' => [
                'ip' => 'IP address of the user',
                'browser' => 'Browser of the user',
                'operating_system' => 'Operating system of the user',
                'time' => 'Time of the request',
            ],
            'email_status' => 1,
            'email_sent_from_name' => '{{site_name}} Authentication Center',
            'email_sent_from_address' => null,
            'sms_status' => 1,
            'sms_sent_from' => null,
            'push_status' => 0,
        ]);

        // Notification system (Step 12) — only the DEFAULT template is seeded (used by
        // admin-to-user notifications, email/sms test, etc.), not laramin's full template dump.
        NotificationTemplate::query()->updateOrCreate([
            'act' => 'DEFAULT',
        ], [
            'name' => 'Default Template',
            'subject' => '{{subject}}',
            'push_title' => '{{subject}}',
            'email_body' => '{{message}}',
            'sms_body' => '{{message}}',
            'push_body' => '{{message}}',
            'shortcodes' => [
                'subject' => 'Subject',
                'message' => 'Message',
            ],
            'email_status' => 1,
            'email_sent_from_name' => null,
            'email_sent_from_address' => null,
            'sms_status' => 1,
            'sms_sent_from' => null,
            'push_status' => 1,
        ]);

        // Manage Frontend — placeholder content for the fixed homepage sections (Step 8)
        Frontend::query()->updateOrCreate([
            'data_keys' => 'hero.data',
        ], [
            'data_values' => [
                'heading' => 'Welcome to Our Platform',
                'subheading' => 'Manage your business with ease',
                'image' => null,
            ],
        ]);

        Frontend::query()->updateOrCreate([
            'data_keys' => 'about.data',
        ], [
            'data_values' => [
                'heading' => 'About Us',
                'description' => 'Tell your visitors what makes your platform great.',
            ],
        ]);

        Frontend::query()->updateOrCreate([
            'data_keys' => 'features.data',
        ], [
            'data_values' => [
                'heading' => 'Our Features',
                'subheading' => 'Everything you need in one place',
            ],
        ]);

        Frontend::query()->updateOrCreate([
            'data_keys' => 'footer.data',
        ], [
            'data_values' => [
                'copyright_text' => '© ' . date('Y') . ' All rights reserved.',
            ],
        ]);

        // Extensions (from laramin/install/database.sql, real seeded rows)
        Extension::query()->updateOrCreate([
            'act' => 'tawk-chat',
        ], [
            'name' => 'Tawk.to',
            'description' => 'Key location is shown bellow',
            'image' => 'tawky_big.png',
            'script' => '<script>
                        var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
                        (function(){
                        var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
                        s1.async=true;
                        s1.src="https://embed.tawk.to/{{app_key}}";
                        s1.charset="UTF-8";
                        s1.setAttribute("crossorigin","*");
                        s0.parentNode.insertBefore(s1,s0);
                        })();
                    </script>',
            'shortcode' => [
                'app_key' => ['title' => 'App Key', 'value' => '------'],
            ],
            'support' => 'twak.png',
            'status' => 0,
        ]);

        Extension::query()->updateOrCreate([
            'act' => 'google-recaptcha2',
        ], [
            'name' => 'Google Recaptcha 2',
            'description' => 'Key location is shown bellow',
            'image' => 'recaptcha3.png',
            'script' => "\n<script src=\"https://www.google.com/recaptcha/api.js\"></script>\n<div class=\"g-recaptcha\" data-sitekey=\"{{site_key}}\" data-callback=\"verifyCaptcha\"></div>\n<div id=\"g-recaptcha-error\"></div>",
            'shortcode' => [
                'site_key' => ['title' => 'Site Key', 'value' => '6LdPC88fAAAAADQlUf_DV6Hrvgm-pZuLJFSLDOWV'],
                'secret_key' => ['title' => 'Secret Key', 'value' => '6LdPC88fAAAAAG5SVaRYDnV2NpCrptLg2XLYKRKB'],
            ],
            'support' => 'recaptcha.png',
            'status' => 0,
        ]);

        Extension::query()->updateOrCreate([
            'act' => 'custom-captcha',
        ], [
            'name' => 'Custom Captcha',
            'description' => 'Just put any random string',
            'image' => 'customcaptcha.png',
            'script' => null,
            'shortcode' => [
                'random_key' => ['title' => 'Random String', 'value' => 'SecureString'],
            ],
            'support' => 'na',
            'status' => 0,
        ]);

        Extension::query()->updateOrCreate([
            'act' => 'google-analytics',
        ], [
            'name' => 'Google Analytics',
            'description' => 'Key location is shown bellow',
            'image' => 'google_analytics.png',
            'script' => "<script async src=\"https://www.googletagmanager.com/gtag/js?id={{measurement_id}}\"></script>\n                <script>\n                  window.dataLayer = window.dataLayer || [];\n                  function gtag(){dataLayer.push(arguments);}\n                  gtag(\"js\", new Date());\n                \n                  gtag(\"config\", \"{{measurement_id}}\");\n                </script>",
            'shortcode' => [
                'measurement_id' => ['title' => 'Measurement ID', 'value' => '------'],
            ],
            'support' => 'ganalytics.png',
            'status' => 0,
        ]);

        Extension::query()->updateOrCreate([
            'act' => 'fb-comment',
        ], [
            'name' => 'Facebook Comment ',
            'description' => 'Key location is shown bellow',
            'image' => 'Facebook.png',
            'script' => '<div id="fb-root"></div><script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v4.0&appId={{app_key}}&autoLogAppEvents=1"></script>',
            'shortcode' => [
                'app_key' => ['title' => 'App Key', 'value' => '----'],
            ],
            'support' => 'fb_com.png',
            'status' => 0,
        ]);

        // Visitors — sample data for the visitor list/statistics pages
        $visitors = [
            ['ip' => '203.0.113.1', 'country' => 'Bangladesh', 'country_code' => 'BD', 'city' => 'Dhaka', 'state' => 'Dhaka Division', 'latitude' => '23.8103', 'longitude' => '90.4125', 'isp' => 'Grameenphone', 'browser' => 'Chrome', 'os' => 'Windows 10', 'url' => 'http://adpanel.test/', 'created_at' => now()->subDays(1)],
            ['ip' => '203.0.113.2', 'country' => 'Bangladesh', 'country_code' => 'BD', 'city' => 'Chittagong', 'state' => 'Chittagong Division', 'latitude' => '22.3569', 'longitude' => '91.7832', 'isp' => 'Banglalink', 'browser' => 'Firefox', 'os' => 'Ubuntu', 'url' => 'http://adpanel.test/', 'created_at' => now()->subDays(5)],
            ['ip' => '198.51.100.1', 'country' => 'United States', 'country_code' => 'US', 'city' => 'New York', 'state' => 'New York', 'latitude' => '40.7128', 'longitude' => '-74.0060', 'isp' => 'Comcast', 'browser' => 'Firefox', 'os' => 'Mac OS X', 'url' => 'http://adpanel.test/', 'created_at' => now()->subDays(12)],
            ['ip' => '198.51.100.2', 'country' => 'United States', 'country_code' => 'US', 'city' => 'Los Angeles', 'state' => 'California', 'latitude' => '34.0522', 'longitude' => '-118.2437', 'isp' => 'AT&T', 'browser' => 'Safari', 'os' => 'iPhone', 'url' => 'http://adpanel.test/', 'created_at' => now()->subDays(8)],
            ['ip' => '192.0.2.1', 'country' => 'India', 'country_code' => 'IN', 'city' => 'Mumbai', 'state' => 'Maharashtra', 'latitude' => '19.0760', 'longitude' => '72.8777', 'isp' => 'Jio', 'browser' => 'Chrome', 'os' => 'Android', 'url' => 'http://adpanel.test/', 'created_at' => now()->subDays(20)],
            ['ip' => '192.0.2.2', 'country' => 'India', 'country_code' => 'IN', 'city' => 'Delhi', 'state' => 'Delhi', 'latitude' => '28.7041', 'longitude' => '77.1025', 'isp' => 'Airtel', 'browser' => 'Chrome', 'os' => 'Windows 10', 'url' => 'http://adpanel.test/', 'created_at' => now()],
            ['ip' => '203.0.113.3', 'country' => 'United Kingdom', 'country_code' => 'GB', 'city' => 'London', 'state' => 'England', 'latitude' => '51.5074', 'longitude' => '-0.1278', 'isp' => 'BT', 'browser' => 'Safari', 'os' => 'Mac OS X', 'url' => 'http://adpanel.test/', 'created_at' => now()->subDays(35)],
            ['ip' => '198.51.100.3', 'country' => 'Germany', 'country_code' => 'DE', 'city' => 'Berlin', 'state' => 'Berlin', 'latitude' => '52.5200', 'longitude' => '13.4050', 'isp' => 'Deutsche Telekom', 'browser' => 'Edge', 'os' => 'Windows 10', 'url' => 'http://adpanel.test/', 'created_at' => now()->subDays(2)],
            ['ip' => '192.0.2.3', 'country' => 'Canada', 'country_code' => 'CA', 'city' => 'Toronto', 'state' => 'Ontario', 'latitude' => '43.6532', 'longitude' => '-79.3832', 'isp' => 'Rogers', 'browser' => 'Chrome', 'os' => 'Windows 7', 'url' => 'http://adpanel.test/', 'created_at' => now()->subDays(45)],
            ['ip' => '203.0.113.4', 'country' => 'Australia', 'country_code' => 'AU', 'city' => 'Sydney', 'state' => 'New South Wales', 'latitude' => '-33.8688', 'longitude' => '151.2093', 'isp' => 'Telstra', 'browser' => 'Chrome', 'os' => 'Android', 'url' => 'http://adpanel.test/', 'created_at' => now()->subDays(60)],
        ];

        foreach ($visitors as $visitor) {
            $createdAt = $visitor['created_at'];
            unset($visitor['created_at']);

            $record = Visitor::query()->updateOrCreate([
                'ip' => $visitor['ip'],
            ], $visitor);
            $record->created_at = $createdAt;
            $record->save();
        }
    }
}
