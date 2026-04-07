<?php

namespace App\Services\Aramex;

use Illuminate\Support\Facades\Http;

class AramexService
{
    protected $username;
    protected $password;
    protected $accountNumber;
    protected $endpoint;

    public function __construct()
    {
        $this->username      = config('aramex.username');
        $this->password      = config('aramex.password');
        $this->accountNumber = config('aramex.account_number');
        $this->endpoint      = config('aramex.sandbox')
            ? 'https://ws.dev.aramex.net/shippingapi.v2/shipping/service_1_0.svc'
            : 'https://ws.aramex.net/shippingapi.v2/shipping/service_1_0.svc';
    }

    public function requestPin($pickupDetails, $shipmentDetails)
    {
        $soapRequest = view('aramex.soap.request_pin', [
            'username'       => $this->username,
            'password'       => $this->password,
            'accountNumber'  => $this->accountNumber,
            'pickupDetails'  => $pickupDetails,
            'shipmentDetails' => $shipmentDetails,
        ])->render();

        $response = Http::withHeaders([
            'Content-Type' => 'text/xml; charset=utf-8',
        ])->post($this->endpoint, $soapRequest);

        return $response->body();
    }
}
