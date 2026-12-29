<?php

namespace App\Http\Controllers\Payment_Methods;

use App\Model\PaymentRequest;
use App\Models\User;
use App\Traits\Processor;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;

class MercadoPagoController extends Controller
{
    use Processor;

    private PaymentRequest $paymentRequest;
    private $config;
    private $user;

    public function __construct(PaymentRequest $paymentRequest, User $user)
    {
        $config = $this->payment_config('mercadopago', 'payment_config');
        if (!is_null($config) && $config->mode == 'live') {
            $this->config = json_decode($config->live_values);
        } elseif (!is_null($config) && $config->mode == 'test') {
            $this->config = json_decode($config->test_values);
        }
        $this->paymentRequest = $paymentRequest;
        $this->user = $user;
    }


    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payment_id' => 'required|uuid'
        ]);

        if ($validator->fails()) {
            return response()->json($this->response_formatter(GATEWAYS_DEFAULT_400, null, $this->error_processor($validator)), 400);
        }

        $data = $this->paymentRequest::where(['id' => $request['payment_id']])->where(['is_paid' => 0])->first();
        if (!isset($data)) {
            return response()->json($this->response_formatter(GATEWAYS_DEFAULT_204), 200);
        }
        $config = $this->config;
        return view('payment.payment-view-marcedo-pogo', compact('config', 'data'));
    }

    public function make_payment(Request $request)
    {
        $accessToken = $this->config->access_token;

        $paymentData = [
            'transaction_amount' => (float)$request['transactionAmount'],
            'token' => $request['token'],
            'description' => $request['description'],
            'installments' => (int)$request['installments'],
            'payment_method_id' => $request['paymentMethodId'],
            'issuer_id' => (int)$request['issuer'],
            'payer' => [
                'email' => $request['payer']['email'],
                'identification' => [
                    "type" => $request['payer']['identification']['type'],
                    "number" => $request['payer']['identification']['number']
                ]
            ]
        ];

        $response = Http::withToken($accessToken)
            ->post('https://api.mercadopago.com/v1/payments', $paymentData);

        $res = $response->json();

        if (isset($res['status']) && $res['status'] == 'approved') {
            $this->paymentRequest::where(['id' => $request['payment_id']])->update([
                'payment_method' => 'mercadopago',
                'is_paid' => 1,
                'transaction_id' => $res['id'],
            ]);
            $data = $this->paymentRequest::where(['id' => $request['payment_id']])->first();
            if (isset($data) && function_exists($data->success_hook)) {
                call_user_func($data->success_hook, $data);
            }
            return $this->payment_response($data,'success');
        }
        $payment_data = $this->paymentRequest::where(['id' => $request['payment_id']])->first();
        if (isset($payment_data) && function_exists($payment_data->failure_hook)) {
            call_user_func($payment_data->failure_hook, $payment_data);
        }
        return $this->payment_response($payment_data,'fail');
    }

    public function get_test_user(Request $request)
    {
        $response = Http::withHeaders([
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->config->access_token
        ])->post('https://api.mercadopago.com/users/test_user', [
            'site_id' => 'MLA'
        ]);
    }
}
