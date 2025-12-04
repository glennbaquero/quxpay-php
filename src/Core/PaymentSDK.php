<?php

namespace Quxtv\PayPlugin\Core;

use Quxtv\PayPlugin\Traits\BillerInformation;
use Quxtv\PayPlugin\Traits\ShippingInformation;
use Quxtv\PayPlugin\Traits\LineItem;
use Quxtv\PayPlugin\Traits\OrderInformation;

use  Quxtv\PayPlugin\Exception\ValidationException;

class PaymentSDK
{
    use BillerInformation;
    use ShippingInformation;
    use LineItem;
    use OrderInformation;

    public $timeStamp;
    public $cancelUrl;
    public $successUrl;
    public $testMode;

    public function setCancelUrl($url)
    {
        // set cancel url if user cancel the payment in quxpay they will redirected to this $url
        $this->cancelUrl = $url;
    }

    public function setSuccessUrl($url)
    {
        // set success url if user successfully paid the items in quxpay they will redirected to this $url
        $this->successUrl = $url;
    }

    public function setTestMode($testMode = false)
    {
        // set test mode
        $this->testMode = $testMode;
    }

    public function getAppKey()
    {
        return $this->appKey;
    }

    public function getSecretKey()
    {
        return $this->secretKey;
    }

    public function getSuccessUrl()
    {
        return $this->successUrl;
    }
    
    public function getCancelUrl()
    {
        return $this->cancelUrl;
    }

    public function getTestMode()
    {
        return $this->testMode;
    }

    public function build()
    {
        try {
            $this->validateParams();
            $this->checkTotalAmount();

            $args = array(
                'x_amount'                 => $this->getAmount(),
                'x_invoice_num'            => $this->getInvoiceNumber(),
                'x_fp_timestamp'           => date('Y-m-d H:i:s'),
                'x_first_name'             => $this->getBillerFirstName(),
                'x_last_name'              => $this->getBillerLastName(),
                'x_company'                => $this->getBillerCompany(),
                'x_address'                => $this->getBillerAddress(),
                'x_country'                => $this->getBillerCountry(),
                'x_state'                  => $this->getBillerState(),
                'x_city'                   => $this->getBillerCity(),
                'x_zip'                    => $this->getBillerZip(),
                'x_phone'                  => $this->getBillerPhone(),
                'x_email'                  => $this->getBillerEmail(),
                'x_ship_to_first_name'     => $this->getShippingFirstName(),
                'x_ship_to_last_name'      => $this->getShippingLastName(),
                'x_ship_to_email'          => $this->getShippingEmail(),
                'x_ship_to_company'        => $this->getShippingCompany(),
                'x_ship_to_address'        => $this->getShippingAddress(),
                'x_ship_to_country'        => $this->getShippingCountry(),
                'x_ship_to_state'          => $this->getShippingState(),
                'x_ship_to_city'           => $this->getShippingCity(),
                'x_ship_to_zip'            => $this->getShippingZip(),
                'x_cancel_url'             => $this->getCancelUrl(),
                'success_url'              => $this->getSuccessUrl(),
                'x_freight'                => $this->getFreight(),
                'x_tax'                    => $this->getTax(),
                'secret_key'               => $this->getSecretKey(),
                'app_key'                  => $this->getAppKey(),
                'products'                 => $this->getProducts(),
                'product_subscription'     => $this->getProductsSubscription(),
                'sandbox'                  => $this->getTestMode(),
                'plugin'                   => 'php package'
            );
    
            $data = base64_encode(json_encode($args));
            $redirect = 'https://quxpay.com/login-or-register?t='.$data;

            return $redirect;
        } catch (ValidationException $e) {
            return $e;
        }
    }

    public function validateParams()
    {
        $errors = [];
        $validations = [
            [
                'value' => $this->getAmount(),
                'field' => 'amount',
                'validation' => 'required',
                'validationMessage' => 'Amount is required.'
            ],
            [
                'value' => $this->getInvoiceNumber(),
                'field' => 'invoice_num',
                'validation' => 'required',
                'validationMessage' => 'Invoice number is required.'
            ],
            [
                'value' => $this->getBillerFirstName(),
                'field' => 'first_name',
                'validation' => 'required',
                'validationMessage' => 'Biller firstname is required.'
            ],
            [
                'value' => $this->getBillerLastName(),
                'field' => 'last_name',
                'validation' => 'required',
                'validationMessage' => 'Biller lastname is required.'
            ],
            [
                'value' => $this->getBillerAddress(),
                'field' => 'address',
                'validation' => 'required',
                'validationMessage' => 'Biller address is required.'
            ],
            [
                'value' => $this->getBillerCountry(),
                'field' => 'country',
                'validation' => 'required',
                'validationMessage' => 'Biller country is required.'
            ],
            [
                'value' => $this->getBillerState(),
                'field' => 'state',
                'validation' => 'required',
                'validationMessage' => 'Biller state is required.'
            ],
            [
                'value' => $this->getBillerCity(),
                'field' => 'city',
                'validation' => 'required',
                'validationMessage' => 'Biller city is required.'
            ],
            [
                'value' => $this->getBillerZip(),
                'field' => 'zip',
                'validation' => 'required',
                'validationMessage' => 'Biller zip is required.'
            ],
            [
                'value' => $this->getBillerPhone(),
                'field' => 'phone',
                'validation' => 'required',
                'validationMessage' => 'Biller phone is required.'
            ],
            [
                'value' => $this->getBillerEmail(),
                'field' => 'email',
                'validation' => 'required',
                'validationMessage' => 'Biller email is required.'
            ],
            [
                'value' => $this->getShippingFirstName(),
                'field' => 'ship_to_first_name',
                'validation' => 'required',
                'validationMessage' => 'Shipping firstname is required.'
            ],
            [
                'value' => $this->getShippingLastName(),
                'field' => 'ship_to_last_name',
                'validation' => 'required',
                'validationMessage' => 'Shipping lastname is required.'
            ],
            [
                'value' => $this->getShippingAddress(),
                'field' => 'ship_to_address',
                'validation' => 'required',
                'validationMessage' => 'Shipping address is required.'
            ],
            [
                'value' => $this->getShippingCountry(),
                'field' => 'ship_to_country',
                'validation' => 'required',
                'validationMessage' => 'Shipping country is required.'
            ],
            [
                'value' => $this->getShippingState(),
                'field' => 'ship_to_state',
                'validation' => 'required',
                'validationMessage' => 'Shipping state is required.'
            ],
            [
                'value' => $this->getShippingCity(),
                'field' => 'ship_to_city',
                'validation' => 'required',
                'validationMessage' => 'Shipping city is required.'
            ],
            [
                'value' => $this->getShippingZip(),
                'field' => 'ship_to_zip',
                'validation' => 'required',
                'validationMessage' => 'Shipping zip is required.'
            ],
            [
                'value' => $this->getCancelUrl(),
                'field' => 'cancel_url',
                'validation' => 'required',
                'validationMessage' => 'Cancel url is required.'
            ],
            [
                'value' => $this->getSuccessUrl(),
                'field' => 'success_url',
                'validation' => 'required',
                'validationMessage' => 'Success url is required.'
            ],
            [
                'value' => $this->getSecretKey(),
                'field' => 'secret_key',
                'validation' => 'required',
                'validationMessage' => 'Secret key is required.'
            ],
            [
                'value' => $this->getAppKey(),
                'field' => 'app_key',
                'validation' => 'required',
                'validationMessage' => 'App key is required.'
            ],
            [
                'value' => $this->getProducts(),
                'field' => 'products',
                'validation' => 'required',
                'validationMessage' => 'Products is required.'
            ],
            [
                'value' => $this->getProductsSubscription(),
                'field' => 'product_subscription',
                'validation' => 'required',
                'validationMessage' => 'Products is required.'
            ],
            [
                'value' => $this->getBillerEmail(),
                'field' => 'biller_email',
                'validation' => FILTER_VALIDATE_EMAIL,
                'validationMessage' => 'Biller email is not a valid email.'
            ],
            [
                'value' => $this->getShippingEmail(),
                'field' => 'shipping_email',
                'validation' => FILTER_VALIDATE_EMAIL,
                'validationMessage' => 'Biller email is not a valid email.'
            ],
            [
                'value' => $this->getTestMode(),
                'field' => 'sandbox',
                'validation' => FILTER_VALIDATE_BOOLEAN,
                'validationMessage' => 'Set test mode to valid boolean.'
            ],
            [
                'value' => $this->getCancelUrl(),
                'field' => 'cancel_url',
                'validation' => FILTER_VALIDATE_URL,
                'validationMessage' => 'Cancel url is invalid URL.'
            ],
            [
                'value' => $this->getSuccessUrl(),
                'field' => 'success_url',
                'validation' => FILTER_VALIDATE_URL,
                'validationMessage' => 'Success url is invalid URL.'
            ],
            [
                'value' => $this->getCancelUrl(),
                'field' => 'cancel_url',
                'validation' => 'regex',
                'validationMessage' => 'Cancel url is invalid URL.'
            ],
            [
                'value' => $this->getSuccessUrl(),
                'field' => 'success_url',
                'validation' => 'regex',
                'validationMessage' => 'Success url is invalid URL.'
            ],
        ];

        foreach ($validations as $validation) {
            if (!$this->validate($validation['value'], $validation['validation'])) {
                $errors[$validation['field']] = $validation['validationMessage'];
            }
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    public function validate($value, $validation, $regex = '/^https:\/\//i')
    {
        if ($validation !== 'required' && $validation !== 'regex') {
            if(!filter_var($value, $validation)) {
                return false;
            }
        } elseif($validation === 'regex') {
            if (!filter_var($value, FILTER_VALIDATE_REGEXP, ['options' => ['regexp' => $regex ]])) {
                return false;
            }
        } else {
            if (empty($value)) {
                return false;
            }
        }

        return true;
    }

    public function checkTotalAmount()
    {
        $totalAmountInItems = $this->getFreight() + $this->getTax();

        if (!is_null($this->getProducts())) {
            foreach($this->getProducts() as $item) {
                $totalAmountInItems += $item['price'] * $item['quantity'];
            }
        }

        if (!is_null($this->getProductsSubscription())) {
            foreach($this->getProductsSubscription() as $item) {
                $totalAmountInItems += $item['price'] * $item['quantity'];
            }
        }

        if ($totalAmountInItems != $this->getAmount()) {
            throw new \Exception('Invalid total amount, total amount is not exact with the checkout line items!');
        }
    }
}