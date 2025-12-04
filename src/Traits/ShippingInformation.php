<?php

namespace Quxtv\PayPlugin\Traits;

trait ShippingInformation
{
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

    public function setShippingFirstName($firstName)
    {
        // set first name of shipping information
        $this->shippingFirstName = $firstName;
    }
    
    public function setShippingLastname($lastName)
    {
        // set last name of shipping information
        $this->shippingLastName = $lastName;
    }

    public function setShippingCompany($company = '')
    {
        // set company of shipping information
        $this->shippingCompany = $company;
    }

    public function setShippingAddress($address)
    {
        // set address of shipping information
        $this->shippingAddress = $address;
    }

    public function setShippingCountry($country = 'US')
    {
        // set country of shipping information
        $this->shippingCountry = $country;
    }

    public function setShippingState($state)
    {
        // set state of shipping information
        $this->shippingState = $state;
    }

    public function setShippingCity($city)
    {
        // set city of shipping information
        $this->shippingCity = $city;
    }

    public function setShippingZip($zip)
    {
        // set zip of shipping information
        $this->shippingZip = $zip;
    }

    public function setShippingPhone($phone)
    {
        // set phone of shipping information
        $this->shippingPhone = $phone;
    }

    public function setShippingEmail($email)
    {
        // set email of shipping information
        $this->shippingEmail = $email;
    }

    public function getShippingFirstName()
    {
        return $this->shippingFirstName;
    }
    
    public function getShippingLastname()
    {
        return $this->shippingLastName;
    }

    public function getShippingCompany()
    {
        return $this->shippingCompany;
    }

    public function getShippingAddress()
    {
        return $this->shippingAddress;
    }

    public function getShippingCountry()
    {
        return $this->shippingCountry;
    }

    public function getShippingState()
    {
        return $this->shippingState;
    }

    public function getShippingCity()
    {
        return $this->shippingCity;
    }

    public function getShippingZip()
    {
        return $this->shippingZip;
    }

    public function getShippingPhone()
    {
        return $this->shippingPhone;
    }

    public function getShippingEmail()
    {
        return $this->shippingEmail;
    }
}