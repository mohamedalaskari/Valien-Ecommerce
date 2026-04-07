<?php

namespace App\Http\Controllers\Paymob;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Paymob\PaymobService;
use Illuminate\Http\Request;

class PaymobController extends Controller
{
    public function __construct(
        private PaymobService $paymobService
    ) {}

    public function GetPaymobToken()
    {
        return $this->paymobService->GetPaymobToken();
    }

    public function processed(Request $request)
    {
        return response()->json();
    }

    public function response(Request $request)
    {
        return $this->paymobService->response($request);
    }

    public function payWithCash()
    {


        $response = $this->paymobService->payWithCash();

        return redirect()->away($response['iframe_redirection_url']);
    }

    public function responseMobile(Request $request)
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
                'provider'         => 'paymob wallet',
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
}
