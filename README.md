# QUX Pay® PHP & Laravel SDK
This is the official repository for utilizing the QUX Pay® API with PHP & Laravel.

### Compatibility
- PHP version: 8.2+
- Laravel version: 10+

### Installation

- composer require quxtv/pay-plugin

# How to Obtain Your API Key and Secret

This guide will walk you through the steps to obtain your API key and secret for integrating our service with your website.

## Step 1: Sign Up or Log In

1. Visit our [website](https://quxpay.com/).
2. If you don’t have an account, click on the “Sign Up” button and fill out the registration form. If you already have an account, click on “Log In” and enter your credentials.

## Step 2: Navigate to the Biller API Section

1. Once logged in, go to **Biller API** icon.
2. In the dashboard, find and click on the “API” tab located in the sidebar menu.

## Step 3: Generate Your API Key and Secret

1. In the **Biller API** section, you need to accept our **Terms and Condition**.
2. after accepting our **Terms and Condition** you are able to generate your own key.
3. Click the “Generate New API Key & Passphrase” button.

## Step 4: Copy Your API Key and Secret

1. After generating your API key, system will display your new API key and secret.
2. Copy these credentials and store them in a secure place.

## Step 5: Configure Your Website

1. Paste the API key and secret into the corresponding fields.

## Step 6: Test the Integration

1. After saving the configuration, test the integration by making a simple request to ensure everything is set up correctly.
2. Refer to our documentation for details on making a requests.

## Support

If you encounter any issues or have questions, please reach out to our support team at [support@qux.tv](mailto:support@qux.tv).



### Usage

Import QuxPay plugin in your controller

- use Quxtv/PayPlugin/QuxPay;

```php
$quxPay = new QuxPay($appKey, $secretKey);

// Set Biller Information
$quxPay->setBillerFirstName('John');
$quxPay->setBillerLastName('Doe');
$quxPay->setBillerCompany(''); // optional
$quxPay->setBillerAddress('Test Address');
$quxPay->setBillerCountry('US'); // default US
$quxPay->setBillerState('CA');
$quxPay->setBillerCity('Murrieta');
$quxPay->setBillerZip('92562');
$quxPay->setBillerPhone('1234567890');
$quxPay->setBillerZip('92562');
$quxPay->setBillerEmail('johndoe@gmail.com');

// Set Shipping Information
$quxPay->setShippingFirstName('Jane');
$quxPay->setShippingLastName('Doe');
$quxPay->setShippingCompany(''); // optional
$quxPay->setShippingAddress('Test Address');
$quxPay->setShippingCountry('US'); // default US
$quxPay->setShippingState('CA');
$quxPay->setShippingCity('Murrieta');
$quxPay->setShippingZip('92562');
$quxPay->setShippingPhone('1234567890');
$quxPay->setShippingZip('92562');
$quxPay->setShippingEmail('janedoe@gmail.com');

// Set Order Information
$quxPay->setAmount(33.98);
$quxPay->setInvoiceNumber('OrderID');
$quxPay->setFreight(2); // default 0
$quxPay->setTax(1); // default 0

// Set Line Items
$quxPay->setLineItems(id: 1, quantity: 1, productName: 'Product Name 1', price: 10.99);
$quxPay->setLineItems(id: 2, quantity: 1, productName: 'Product Subscription Name 1', price: 19.99, subscription: true); // subscription default false


// Set Success and Cancel URL
$quxPay->setCancelUrl('https://website.com/checkout-cancel');
$quxPay->setSuccessUrl('https://website.com/checkout-success');
$quxPay->setTestMode(true); // default false
```

Now, if everything is setup call the **_build_** function to get response URL to QUX® Pay payment gateway

```php
$response = $quxPay->build();
```

## Handling Errors
After calling the **build()** method, you may encounter validation errors if required parameters are missing or invalid. However, please note that **build()** returns a redirect URL string, not an object. As a result, you cannot call getErrors() directly on the response.

```php
$response = $quxPay->build();
$response->getErrors();
```