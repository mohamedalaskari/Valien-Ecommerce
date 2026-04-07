<?php

namespace App\Services\Paymob;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymobService
{
    public $api_key;
    public $authUser;
    public function __construct()
    {
        $this->api_key = config('paymob.api_key');
    }

    public function getPaymobToken()
    {
        cache()->set('user_id', Auth::id(), 3600);
        $response = Http::post('https://accept.paymob.com/api/auth/tokens', [
            'api_key' => config('paymob.api_key'),
            'username' => 'valien',
            'password' => 'Islamayman@1'
        ]);

        return self::createOrder($response->json()['token'], 200);
    }

    public function createOrder($token, $amount)
    {
        $response = Http::post('https://accept.paymob.com/api/ecommerce/orders', [
            'auth_token' => $token,
            'amount_cents' => $amount * 100,
            'currency' => 'EGP',
            'merchant_order_ext_ref' => uniqid(),
        ]);
        return self::createPayment($token, $response->json()['id']);
    }

    public function createPayment($token, $orderId)
    {
        $user = Auth::user();
        session()->put('user_id', $user->id);
        $order = $user->orders()
            ->latest()
            ->firstOrFail();

        $nameParts = explode(' ', trim($user->name), 2);
        $firstName = $nameParts[0] ?? 'NA';
        $lastName  = $nameParts[1] ?? $nameParts[0] ?? 'NA';

        $address = $user->addresses()
            ->where('is_default', true)
            ->first();

        $response = Http::post(
            'https://accept.paymob.com/api/acceptance/payment_keys',
            [
                'auth_token'     => $token,
                'order_id'       => $orderId,
                'expiration'     => 3600,
                'amount_cents'   => (int) ($order->total * 100),
                'currency'       => 'EGP',
                'integration_id' => 5407553,

                'billing_data'   => [
                    'first_name'      => $firstName,
                    'last_name'       => $lastName,
                    'email'           => $user->email,
                    'phone_number'    => $user->phone ?? '01000000000',

                    'apartment'       => $address->apartment ?? 'NA',
                    'floor'           => $address->floor ?? 'NA',
                    'street'          => $address->street ?? 'NA',
                    'building'        => $address->building ?? 'NA',

                    'shipping_method' => 'PKG',
                    'postal_code'     => '00000',
                    'city'            => $address->city ?? 'Cairo',
                    'country'         => 'EG',
                    'state'           => $address->region ?? 'NA',
                ],
            ]
        );


        $token = $response->json()['token'];
        $url = "https://accept.paymob.com/api/acceptance/iframes/981857?payment_token={$token}";

        return redirect()->away($url);
    }

    public function response($request)
    {
        $userId = cache()->get('user_id');

        $order =  User::find($userId)->orders()
            ->latest()
            ->firstOrFail();
        $data = $request->all();


        if ($data['success']) {
            $transaction = Transaction::create([
                'order_payment_id' => $data['order'],
                'order_id'         => $order->id,
                'user_id'          => $userId,
                'transaction_id'   => $data['id'],
                'provider'         => 'paymob card',
                'amount'           => ($data['amount_cents'] ?? 0) / 100,
                'status'           => $data['success'] ? 'success' : 'failed',
            ]);
            if ($transaction) {
                $order->update([
                    'payment_status' => 'paid',
                    'order_status'   => 'confirmed',
                ]);
                return redirect()->route('orders.placed', $order)
                    ->with('success', 'Payment successful and order placed.');
            }
        }
    }


    public function makeWalletPayment($paymentToken, $walletNumber)
    {
        $response = Http::post("https://accept.paymob.com/api/acceptance/payments/pay", [
            "source" => [
                "identifier" => $walletNumber,
                "subtype" => "WALLET"
            ],
            "payment_token" => $paymentToken
        ]);

        return $response->json();
    }


    public function getPaymobTokenMobile()
    {
        $response = Http::post('https://accept.paymob.com/api/auth/tokens', [
            'api_key' => config('paymob.api_key'),
            'username' => 'valien',
            'password' => 'Islamayman@1'
        ]);

        return self::createOrderMobile($response['token'], 100);
    }

    public function createOrderMobile($token, $amount)
    {
        $response = Http::post('https://accept.paymob.com/api/ecommerce/orders', [
            'auth_token' => $token,
            'amount_cents' => $amount * 100,
            'currency' => 'EGP',
            'merchant_order_ext_ref' => uniqid(),
        ]);
        return $this->createPaymentMobile($token, $response->json()['id']);
    }
    public function createPaymentMobile($token, $orderId)
    {
        //mobile payment
        $user = Auth::user();

        cache()->put('user_id', $user->id);


        $order = $user->orders()
            ->latest()
            ->firstOrFail();

        $nameParts = explode(' ', trim($user->name), 2);
        $firstName = $nameParts[0] ?? 'NA';
        $lastName  = $nameParts[1] ?? $nameParts[0] ?? 'NA';

        $address = $user->addresses()
            ->where('is_default', true)
            ->first();

        // 1) Create Payment Key
        $response = Http::post('https://accept.paymob.com/api/acceptance/payment_keys', [
            'auth_token'    => $token,
            'order_id'      => $orderId,
            'expiration'     => 3600,
            'amount_cents'   => (int) ($order->total * 100),
            'currency'      => 'EGP',
            'integration_id' => 5411111,
            'billing_data'  => [
                'first_name'      => $firstName,
                'last_name'       => $lastName,
                'email'           => $user->email,
                'phone_number'    => '01010101010',

                'apartment'       => $address->apartment ?? 'NA',
                'floor'           => $address->floor ?? 'NA',
                'street'          => $address->street ?? 'NA',
                'building'        => $address->building ?? 'NA',

                'shipping_method' => 'PKG',
                'postal_code'     => '00000',
                'city'            => $address->city ?? 'Cairo',
                'country'         => 'EG',
                'state'           => $address->region ?? 'NA',
            ],
        ]);

        $paymentToken = $response->json()['token'];

        $payResponse = Http::post("https://accept.paymob.com/api/acceptance/payments/pay", [
            "source" => [
                "identifier" => '01010101010',
                "subtype"    => "WALLET"
            ],
            "payment_token" => $paymentToken
        ]);

        return $payResponse->json();
    }

    public function payWithCash()
    {
        return $this->getPaymobTokenMobile();
        //    return $orderId = $this->createOrder($authToken, 208);
        // $paymentKey = $this->createPayment($authToken, $orderId);
        // return $this->makeWalletPayment($paymentKey, "01000082402");
    }
}
