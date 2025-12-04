<?php

namespace Quxtv\PayPlugin\Tests;

use PHPUnit\Framework\TestCase;
use Quxtv\PayPlugin\QUXPay;

class QUXPayTest extends TestCase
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

    public function tearDown():void
    {
        $this->quxPay = null;
    }

    public function testGetAppKey()
    {
        $this->assertEquals($this->quxPay->getAppKey(), 'appKey');
    }

    public function testGetSecretKey()
    {
        $this->assertEquals($this->quxPay->getSecretKey(), 'secretKey');
    }
    
    public function testSetLineItems()
    {
        foreach($this->lineItems as $item) {
            $this->quxPay->setLineItems(id: $item['id'], quantity: $item['quantity'], productName: $item['product_name'], price: $item['price'], subscription: $item['subscription']);
        }

        $this->assertIsArray($this->quxPay->getLineItems());
    }
    
    public function testProducts()
    {
        foreach($this->products as $item) {
            $this->quxPay->setProducts($item);
        }

        $this->assertIsArray($this->quxPay->getProducts());
    }

    public function testProductsSubscription()
    {
        foreach($this->productsSubscription as $item) {
            $this->quxPay->setProductsWithSubscription($item);
        }

        $this->assertIsArray($this->quxPay->getProductsSubscription());
    }

    public function testBillerFirstName()
    {
        $this->quxPay->setBillerFirstName($this->billerFirstName);
        $this->assertEquals($this->quxPay->getBillerFirstName(), $this->billerFirstName);
    }

    public function testBillerLastName()
    {
        $this->quxPay->setBillerLastName($this->billerLastName);
        $this->assertEquals($this->quxPay->getBillerLastName(), $this->billerLastName);
    }

    public function testBillerCompany()
    {
        $this->quxPay->setBillerCompany($this->billerCompany);
        $this->assertEquals($this->quxPay->getBillerCompany(), $this->billerCompany);
    }

    public function testBillerAddress()
    {
        $this->quxPay->setBillerAddress($this->billerAddress);
        $this->assertEquals($this->quxPay->getBillerAddress(), $this->billerAddress);
    }

    public function testBillerCountry()
    {
        $this->quxPay->setBillerCountry($this->billerCountry);
        $this->assertEquals($this->quxPay->getBillerCountry(), $this->billerCountry);
    }

    public function testBillerState()
    {
        $this->quxPay->setBillerState($this->billerState);
        $this->assertEquals($this->quxPay->getBillerState(), $this->billerState);
    }

    public function testBillerZip()
    {
        $this->quxPay->setBillerZip($this->billerZip);
        $this->assertEquals($this->quxPay->getBillerZip(), $this->billerZip);
    }

    public function testBillerCity()
    {
        $this->quxPay->setBillerCity($this->billerCity);
        $this->assertEquals($this->quxPay->getBillerCity(), $this->billerCity);
    }

    public function testBillerPhone()
    {
        $this->quxPay->setBillerPhone($this->billerPhone);
        $this->assertEquals($this->quxPay->getBillerPhone(), $this->billerPhone);
    }

    public function testBillerEmail()
    {
        $this->quxPay->setBillerEmail($this->billerEmail);
        $this->assertEquals($this->quxPay->getBillerEmail(), $this->billerEmail);
    }


    public function testShippingFirstName()
    {
        $this->quxPay->setShippingFirstName($this->shippingFirstName);
        $this->assertEquals($this->quxPay->getShippingFirstName(), $this->shippingFirstName);
    }

    public function testShippingLastName()
    {
        $this->quxPay->setShippingLastName($this->shippingLastName);
        $this->assertEquals($this->quxPay->getShippingLastName(), $this->shippingLastName);
    }

    public function testShippingCompany()
    {
        $this->quxPay->setShippingCompany($this->shippingCompany);
        $this->assertEquals($this->quxPay->getShippingCompany(), $this->shippingCompany);
    }

    public function testShippingAddress()
    {
        $this->quxPay->setShippingAddress($this->shippingAddress);
        $this->assertEquals($this->quxPay->getShippingAddress(), $this->shippingAddress);
    }

    public function testShippingCountry()
    {
        $this->quxPay->setShippingCountry($this->shippingCountry);
        $this->assertEquals($this->quxPay->getShippingCountry(), $this->shippingCountry);
    }

    public function testShippingState()
    {
        $this->quxPay->setShippingState($this->shippingState);
        $this->assertEquals($this->quxPay->getShippingState(), $this->shippingState);
    }

    public function testShippingZip()
    {
        $this->quxPay->setShippingZip($this->shippingZip);
        $this->assertEquals($this->quxPay->getShippingZip(), $this->shippingZip);
    }

    public function testShippingCity()
    {
        $this->quxPay->setShippingCity($this->shippingCity);
        $this->assertEquals($this->quxPay->getShippingCity(), $this->shippingCity);
    }

    public function testShippingPhone()
    {
        $this->quxPay->setShippingPhone($this->shippingPhone);
        $this->assertEquals($this->quxPay->getShippingPhone(), $this->shippingPhone);
    }

    public function testShippingEmail()
    {
        $this->quxPay->setShippingEmail($this->shippingEmail);
        $this->assertEquals($this->quxPay->getShippingEmail(), $this->shippingEmail);
    }

    public function testAmount()
    {
        $this->quxPay->setAmount($this->amount);
        $this->assertEquals($this->quxPay->getAmount(), $this->amount);
    }

    public function testInvoiceNumber()
    {
        $this->quxPay->setInvoiceNumber($this->invoiceNumber);
        $this->assertEquals($this->quxPay->getInvoiceNumber(), $this->invoiceNumber);
    }

    public function testFreight()
    {
        $this->quxPay->setFreight($this->freight);
        $this->assertEquals($this->quxPay->getFreight(), $this->freight);
    }

    public function testTax()
    {
        $this->quxPay->setTax($this->tax);
        $this->assertEquals($this->quxPay->getTax(), $this->tax);
    }

    public function testCancelUrl()
    {
        $this->quxPay->setCancelUrl($this->cancelUrl);
        $this->assertEquals($this->quxPay->getCancelUrl(), $this->cancelUrl);
    }

    public function testSuccessUrl()
    {
        $this->quxPay->setSuccessUrl($this->successUrl);
        $this->assertEquals($this->quxPay->getSuccessUrl(), $this->successUrl);
    }

    public function testTestMode()
    {
        $this->quxPay->setTestMode($this->testMode);
        $this->assertEquals($this->quxPay->getTestMode(), $this->testMode);
    }
}