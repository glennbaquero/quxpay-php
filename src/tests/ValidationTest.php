<?php

namespace Quxtv\PayPlugin\Tests;

use PHPUnit\Framework\TestCase;
use Quxtv\PayPlugin\QUXPay;

use  Quxtv\PayPlugin\Exception\ValidationException;

class ValidationTest extends TestCase
{
    public $quxPay;
    public $amount;
    public $invoiceNumber;
    public $timeStamp;
    public $billerFirstName;
    public $billerLastName;
    public $billerCompany;
    public $billerAddress;
    public $billerCountry;
    public $billerState;
    public $billerZip;
    public $billerCity;
    public $billerPhone;
    public $billerEmail;
    public $shippingFirstName;
    public $shippingLastName;
    public $shippingCompany;
    public $shippingAddress;
    public $shippingCountry;
    public $shippingState;
    public $shippingZip;
    public $shippingCity;
    public $shippingPhone;
    public $shippingEmail;
    public $cancelUrl;
    public $successUrl;
    public $freight;
    public $tax;
    public $products = [];
    public $productsSubscription = [];
    public $lineItems = [];
    public $testMode;
    
    public function setUp():void
    {
        $this->quxPay = new QUXPay('appKey', 'secretKey');
        $this->lineItems = [
            [
                'id' => 1,
                'quantity' => 1,
                'product_price' => 5,
                'product_name' => 'Product 1',
                'subscription' => false,
            ],
            [
                'id' => 2,
                'quantity' => 1,
                'product_price' => 10,
                'product_name' => 'Product 2',
                'subscription' => false,
            ],
            [
                'id' => 3,
                'quantity' => 1,
                'product_price' => 20,
                'product_name' => 'Product Subscription 1',
                'subscription' => true,
            ],
        ];
        $this->amount = 37;
        $this->invoiceNumber = 1001;
        // $this->timeStamp = date();
        $this->billerFirstName = 'John';
        $this->billerLastName = 'Doe';
        $this->billerCompany = '';
        $this->billerAddress = 'Test Address';
        $this->billerCountry = 'US';
        $this->billerState = 'CA';
        $this->billerZip = '92562';
        $this->billerCity = 'Murrieta';
        $this->billerPhone = '91234565777';
        $this->billerEmail = 'johndoe@gmail.com';
        $this->shippingFirstName = 'Jane';
        $this->shippingLastName = 'Doe';
        $this->shippingCompany = '';
        $this->shippingAddress = 'Test Address';
        $this->shippingCountry = 'US';
        $this->shippingState = 'CA';
        $this->shippingZip = '92562';
        $this->shippingCity = 'Murrieta';
        $this->shippingPhone = '12345678999';
        $this->shippingEmail = 'janedoe@gmail.com';
        $this->cancelUrl = 'https://website.com/checkout-cancel';
        $this->successUrl = 'https://website.com/checkout-success';
        $this->freight = '20.10';
        $this->tax = '2';
        $this->products = [
            [
                'id' => 1,
                'quantity' => 1,
                'product_price' => 5,
                'product_name' => 'Product 1',
                'subscription' => false,
            ],
            [
                'id' => 2,
                'quantity' => 1,
                'product_price' => 10,
                'product_name' => 'Product 2',
                'subscription' => false,
            ],
        ];
        $this->productsSubscription = [
            [
                'id' => 3,
                'quantity' => 1,
                'product_price' => 20,
                'product_name' => 'Product Subscription 1',
                'subscription' => true,
            ],
        ];
        $this->testMode = true;
    }
    
    public function testValidation()
    {
        $qux = $this->quxPay->build();

       $this->assertIsArray($qux->getErrors());
    }
}