<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'receiver_type'  => 'required|in:self,other',
            'receiver_name'  => 'required_if:receiver_type,other|string|max:255',
            'receiver_phone' => 'required_if:receiver_type,other|string|max:20',
            'leave_at_door'  => 'nullable|boolean',
            'delivery_notes' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cod,card,wallet',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $user = $this->user();

            if ($this->receiver_type === 'self' && empty($user->phone)) {
                $validator->errors()->add('receiver_phone', 'You must add your phone number to receive this order.');
            }
        });
    }
}
