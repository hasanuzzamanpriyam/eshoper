<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentGatewaysTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $gateways = [
            [
                'key_name' => 'bkash',
                'gateway_title' => 'Bkash',
                'gateway_image' => 'bkash.png',
                'mode' => 'test',
                'is_active' => 1,
                'fields' => [
                    'app_key' => '',
                    'app_secret' => '',
                    'username' => '',
                    'password' => '',
                ]
            ],
            [
                'key_name' => 'nagad',
                'gateway_title' => 'Nagad',
                'gateway_image' => 'nagad.png',
                'mode' => 'test',
                'is_active' => 1,
                'fields' => [
                    'merchant_id' => '',
                    'merchant_number' => '',
                    'public_key' => '',
                    'private_key' => '',
                    'callback_url' => url('/') . '/payment/nagad/callback',
                ]
            ],
            [
                'key_name' => 'paytic',
                'gateway_title' => 'PayTic',
                'gateway_image' => '',
                'mode' => 'live',
                'is_active' => 1,
                'fields' => [
                    'api_key' => '',
                    'base_url' => 'https://pay.tic.bd/api',
                ]
            ],
            [
                'key_name' => 'ssl_commerz',
                'gateway_title' => 'SSLCOMMERZ',
                'gateway_image' => 'ssl_commerz.png',
                'mode' => 'test',
                'is_active' => 0,
                'fields' => [
                    'store_id' => '',
                    'store_password' => '',
                ]
            ],
            [
                'key_name' => 'stripe',
                'gateway_title' => 'Stripe',
                'gateway_image' => 'stripe.png',
                'mode' => 'test',
                'is_active' => 0,
                'fields' => [
                    'api_key' => '',
                    'published_key' => '',
                ]
            ],
            [
                'key_name' => 'paypal',
                'gateway_title' => 'PayPal',
                'gateway_image' => 'paypal.png',
                'mode' => 'test',
                'is_active' => 0,
                'fields' => [
                    'client_id' => '',
                    'client_secret' => '',
                ]
            ],
            [
                'key_name' => 'razor_pay',
                'gateway_title' => 'Razor Pay',
                'gateway_image' => 'razor_pay.png',
                'mode' => 'test',
                'is_active' => 0,
                'fields' => [
                    'api_key' => '',
                    'api_secret' => '',
                ]
            ],
            [
                'key_name' => 'senang_pay',
                'gateway_title' => 'Senang Pay',
                'gateway_image' => 'senang_pay.png',
                'mode' => 'test',
                'is_active' => 0,
                'fields' => [
                    'callback_url' => '',
                    'secret_key' => '',
                    'merchant_id' => '',
                ]
            ],
            [
                'key_name' => 'paytabs',
                'gateway_title' => 'PayTabs',
                'gateway_image' => 'paytabs.png',
                'mode' => 'test',
                'is_active' => 0,
                'fields' => [
                    'profile_id' => '',
                    'server_key' => '',
                    'base_url' => '',
                ]
            ],
            [
                'key_name' => 'paystack',
                'gateway_title' => 'Paystack',
                'gateway_image' => 'paystack.png',
                'mode' => 'test',
                'is_active' => 0,
                'fields' => [
                    'public_key' => '',
                    'secret_key' => '',
                    'merchant_email' => '',
                    'callback_url' => url('/') . '/payment/paystack/callback',
                ]
            ],
            [
                'key_name' => 'paymob_accept',
                'gateway_title' => 'Paymob Accept',
                'gateway_image' => 'paymob_accept.png',
                'mode' => 'test',
                'is_active' => 0,
                'fields' => [
                    'callback_url' => '',
                    'api_key' => '',
                    'iframe_id' => '',
                    'integration_id' => '',
                    'hmac' => '',
                ]
            ],
            [
                'key_name' => 'mercadopago',
                'gateway_title' => 'Mercadopago',
                'gateway_image' => 'mercadopago.png',
                'mode' => 'test',
                'is_active' => 0,
                'fields' => [
                    'access_token' => '',
                    'public_key' => '',
                ]
            ],
            [
                'key_name' => 'liqpay',
                'gateway_title' => 'LiqPay',
                'gateway_image' => 'liqpay.png',
                'mode' => 'test',
                'is_active' => 0,
                'fields' => [
                    'private_key' => '',
                    'public_key' => '',
                ]
            ],
            [
                'key_name' => 'flutterwave',
                'gateway_title' => 'Flutterwave',
                'gateway_image' => 'flutterwave.png',
                'mode' => 'test',
                'is_active' => 0,
                'fields' => [
                    'secret_key' => '',
                    'public_key' => '',
                    'hash' => '',
                ]
            ],
            [
                'key_name' => 'paytm',
                'gateway_title' => 'Paytm',
                'gateway_image' => 'paytm.png',
                'mode' => 'test',
                'is_active' => 0,
                'fields' => [
                    'merchant_key' => '',
                    'merchant_id' => '',
                    'merchant_website_link' => '',
                ]
            ],
        ];

        foreach ($gateways as $gateway) {
            $existing = DB::table('addon_settings')
                ->where('key_name', $gateway['key_name'])
                ->where('settings_type', 'payment_config')
                ->first();

            $credentials = array_merge([
                'gateway' => $gateway['key_name'],
                'mode' => $gateway['mode'],
                'status' => $gateway['is_active'],
            ], $gateway['fields']);

            $additional_data = [
                'gateway_title' => $gateway['gateway_title'],
                'gateway_image' => $gateway['gateway_image'],
            ];

            if ($existing) {
                // Keep existing user-configured values if present, but ensure mode/status/gateway are intact
                $currentLive = json_decode($existing->live_values, true) ?: [];
                $currentTest = json_decode($existing->test_values, true) ?: [];

                $updatedLive = array_merge($credentials, $currentLive);
                $updatedTest = array_merge($credentials, $currentTest);

                DB::table('addon_settings')
                    ->where('id', $existing->id)
                    ->update([
                        'live_values' => json_encode($updatedLive),
                        'test_values' => json_encode($updatedTest),
                        'mode' => $existing->mode ?: $gateway['mode'],
                        'updated_at' => now(),
                    ]);
                echo "Updated {$gateway['key_name']}.\n";
            } else {
                DB::table('addon_settings')->insert([
                    'id' => Str::uuid(),
                    'key_name' => $gateway['key_name'],
                    'live_values' => json_encode($credentials),
                    'test_values' => json_encode($credentials),
                    'settings_type' => 'payment_config',
                    'mode' => $gateway['mode'],
                    'is_active' => $gateway['is_active'],
                    'additional_data' => json_encode($additional_data),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                echo "Inserted {$gateway['key_name']}.\n";
            }
        }
    }
}
