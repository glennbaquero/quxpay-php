<?php

namespace Quxtv\PayPlugin;

use Quxtv\PayPlugin\Core\PaymentSDK;

class QUXPay extends PaymentSDK
{
    protected $appKey;
    protected $secretKey;

    /**
     * Constructor
     * $quxpay = new QuxPay(['appKey' => 'KEY HERE', 'secretKey' => 'KEY HERE'])
     *
     * @param string $appKey
     * @param string $secretKey
     * @throws \Exception
     */
    public function __construct($appKey, $secretKey)
    {
        $this->appKey = $appKey;
        $this->secretKey = $secretKey;
    }
}