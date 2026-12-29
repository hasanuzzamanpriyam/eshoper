<?php

namespace App\Http\Controllers\Payment_Methods;

use App\Model\PaymentRequest;
use App\Models\User;
use App\Traits\Processor;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaystackController extends Controller
{
    use Processor;

    private $config_values;
    private PaymentRequest $payment;
    private $user;

    public function __construct(PaymentRequest $payment, User $user)
    {
        $config = $this->payment_config('paystack', 'payment_config');
        $values = false;
        if (!is_null($config) && $config->mode == 'live') {
            $values = json_decode($config->live_values);
        } elseif (!is_null($config) && $config->mode == 'test') {
            $values = json_decode($config->test_values);
        }

        if ($values) {
            $this->config_values = $values;
        }

        $this->payment = $payment;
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

        $data = $this->payment::where(['id' => $request['payment_id']])->where(['is_paid' => 0])->first();
        if (!isset($data)) {
            return response()->json($this->response_formatter(GATEWAYS_DEFAULT_204), 200);
        }

        $payer = json_decode($data['payer_information']);

        $reference = 'PAY-' . strtoupper(Str::random(12));

        return view('payment.paystack', compact('data', 'payer', 'reference'));
    }

    public function redirectToGateway(Request $request)
    {
        $email = $request->input('email');
        $amount = $request->input('amount');
        $reference = $request->input('reference');
        $callbackUrl = route('paystack.callback');

        $response = Http::withHeaders([
            'Authorization: Bearer ' . $this->config_values->secret_key,
            'Content-Type: application/json'
        ])->post('https://api.paystack.co/transaction/initialize', [
            'email' => $email,
            'amount' => $amount,
            'reference' => $reference,
            'callback_url' => $callbackUrl,
        ]);

        $res = $response->json();

        if (isset($res['status']) && $res['status'] == true && isset($res['data']['authorization_url'])) {
            return redirect()->away($res['data']['authorization_url']);
        }

        return 'We can not process your payment';
    }

    public function handleGatewayCallback(Request $request)
    {
        $reference = $request->input('trxref');

        if (!$reference) {
            $payment_data = $this->payment::where(['id' => $request['payment_id']])->first();
            if (isset($payment_data) && function_exists($payment_data->failure_hook)) {
                call_user_func($payment_data->failure_hook, $payment_data);
            }
            return $this->payment_response($payment_data, 'fail');
        }

        $response = Http::withHeaders([
            'Authorization: Bearer ' . $this->config_values->secret_key,
        ])->get("https://api.paystack.co/transaction/verify/{$reference}");

        $res = $response->json();

        if (isset($res['status']) && $res['status'] == true && isset($res['data']['status']) && $res['data']['status'] == 'success') {
            $this->payment::where(['attribute_id' => $res['data']['reference']])->update([
                'payment_method' => 'paystack',
                'is_paid' => 1,
                'transaction_id' => $reference,
            ]);
            $data = $this->payment::where(['attribute_id' => $res['data']['reference']])->first();
            if (isset($data) && function_exists($data->success_hook)) {
                call_user_func($data->success_hook, $data);
            }
            return $this->payment_response($data, 'success');
        }

        $payment_data = $this->payment::where(['attribute_id' => $reference])->first();
        if (isset($payment_data) && function_exists($payment_data->failure_hook)) {
            call_user_func($payment_data->failure_hook, $payment_data);
        }
        return $this->payment_response($payment_data, 'fail');
    }
}
