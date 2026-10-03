<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\InstallController;

class BusinessSettingsDefaultSeeder extends Seeder
{
    public function run()
    {
        // 1. Currencies
        if (!DB::table('currencies')->where('id', 1)->exists()) {
            DB::table('currencies')->insert([
                [
                    'id' => 1,
                    'name' => 'USD',
                    'symbol' => '$',
                    'code' => 'USD',
                    'exchange_rate' => '1',
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => 2,
                    'name' => 'BDT',
                    'symbol' => '৳',
                    'code' => 'BDT',
                    'exchange_rate' => '110',
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }

        // 2. Business Settings
        $settings = [
            'colors' => json_encode(['primary' => '#1455ac', 'secondary' => '#000000', 'primary_light' => '#e2f0ff']),
            'company_name' => 'eShoper',
            'company_phone' => '01700000000',
            'company_email' => 'info@eshoper.com.bd',
            'company_web_logo' => 'def.png',
            'company_mobile_logo' => 'def.png',
            'company_footer_logo' => 'def.png',
            'company_fav_icon' => 'def.png',
            'about_us' => 'Welcome to eShoper',
            'terms_condition' => 'Terms and Conditions',
            'privacy_policy' => 'Privacy Policy',
            'company_copyright_text' => 'Copyright © 2026 eShoper. All Rights Reserved.',
            'decimal_point_settings' => '2',
            'seller_registration' => '1',
            'wallet_status' => '1',
            'loyalty_point_status' => '1',
            'guest_checkout' => '1',
            'currency_model' => 'single_currency',
            'system_default_currency' => '1',
            'currency_symbol_position' => 'left',
            'product_brand' => '1',
            'digital_product' => '1',
            'recaptcha' => json_encode(['status' => 0, 'site_key' => '', 'secret_key' => '']),
            'social_login' => json_encode([]),
            'maintenance_mode' => '0',
            'business_mode' => 'multi',
            'shipping_method' => 'order_wise',
            'phone_verification' => '0',
            'email_verification' => '0',
            'forgot_password_verification' => 'email',
            'delivery_country_restriction' => '0',
            'delivery_zip_code_area_restriction' => '0',
            'billing_input_by_customer' => '1',
            'default_location' => json_encode(['lat' => '23.8103', 'lng' => '90.4125']),
            'cash_on_delivery' => json_encode(['status' => 1]),
            'digital_payment' => json_encode(['status' => 1]),
            'offline_payment' => json_encode(['status' => 0]),
            'temporary_close' => json_encode(['status' => 0]),
            'vacation_add' => json_encode(['status' => 0, 'vacation_start_date' => null, 'vacation_end_date' => null, 'vacation_note' => null]),
            'cookie_setting' => json_encode(['status' => 0, 'cookie_text' => null]),
            'ref_earning_status' => '0',
            'ref_earning_exchange_rate' => '0',
            'refund_day_limit' => '0',
            'order_verification' => '0',
            'otp_resend_time' => '60',
            'mail_config' => json_encode(['status' => 0, 'name' => '', 'host' => '', 'driver' => 'smtp', 'port' => '', 'username' => '', 'email_id' => '', 'encryption' => '', 'password' => '']),
            'admin_login_url' => 'admin',
            'employee_login_url' => 'employee',
            'free_delivery_status' => '0',
            'free_delivery_responsibility' => 'admin',
            'free_delivery_over_amount' => '0',
            'free_delivery_over_amount_seller' => '0',
            'add_funds_to_wallet' => '0',
            'minimum_add_fund_amount' => '0',
            'maximum_add_fund_amount' => '0',
            'refund-policy' => json_encode(['status' => 1, 'content' => 'Refund Policy']),
            'return-policy' => json_encode(['status' => 1, 'content' => 'Return Policy']),
            'cancellation-policy' => json_encode(['status' => 1, 'content' => 'Cancellation Policy']),
            'about-us' => json_encode(['status' => 1, 'content' => 'About Us']),
            'terms-and-conditions' => json_encode(['status' => 1, 'content' => 'Terms and Conditions']),
            'privacy-policy' => json_encode(['status' => 1, 'content' => 'Privacy Policy']),
            'faq' => json_encode([]),
            'apple_login' => json_encode([[
                'login_medium' => 'apple',
                'client_id' => '',
                'client_secret' => '',
                'status' => 0,
                'team_id' => '',
                'key_id' => '',
                'service_file' => '',
                'redirect_url' => '',
            ]]),
            'download_app_apple_stroe' => json_encode(['status' => 0, 'link' => '']),
            'download_app_google_stroe' => json_encode(['status' => 0, 'link' => '']),
            'announcement' => json_encode(['status' => 0, 'color' => '#000000', 'text_color' => '#ffffff', 'announcement' => '']),
            'stock_limit' => '10',
            'features_section_top' => json_encode([]),
            'features_section_middle' => json_encode([]),
            'features_section_bottom' => json_encode([]),
            'pagination_limit' => '12',
            'language' => json_encode([['id' => 1, 'name' => 'English', 'code' => 'en', 'direction' => 'ltr', 'status' => 1, 'default' => true]]),
            'pnc_language' => json_encode(['en']),
        ];

        foreach ($settings as $type => $value) {
            DB::table('business_settings')->updateOrInsert(
                ['type' => $type],
                ['value' => $value, 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // 3. Admin Wallet for master admin
        if (!DB::table('admin_wallets')->where('admin_id', 1)->exists()) {
            DB::table('admin_wallets')->insert([
                'admin_id' => 1,
                'withdrawn' => 0,
                'commission_earned' => 0,
                'inhouse_earning' => 0,
                'delivery_charge_earned' => 0,
                'pending_amount' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 4. Inhouse Shop (seller_id = 0)
        if (!DB::table('shops')->where('seller_id', 0)->exists()) {
            DB::table('shops')->insert([
                'seller_id' => 0,
                'name' => 'eShoper Inhouse Shop',
                'slug' => 'inhouse-shop',
                'address' => 'Dhaka, Bangladesh',
                'contact' => '01700000000',
                'image' => 'def.png',
                'banner' => 'def.png',
                'vacation_status' => 0,
                'temporary_close' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 5. Shipping Type for Inhouse
        if (!DB::table('shipping_types')->where('seller_id', 0)->exists()) {
            DB::table('shipping_types')->insert([
                'seller_id' => 0,
                'shipping_type' => 'order_wise',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 6. Notification messages & company reliability
        InstallController::notification_message_import();
        InstallController::company_riliability_import();
    }
}
