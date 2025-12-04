<?php

namespace Quxtv\PayPlugin\Traits;

trait BillerInformation
{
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
    
    public function setBillerFirstName($firstName)
    {
        // set first name of biller information
        $this->billerFirstName = $firstName;
    }
    
    public function setBillerLastname($lastName)
    {
        // set last name of biller information
        $this->billerLastName = $lastName;
    }

    public function setBillerCompany($company = '')
    {
        // set company of biller information
        $this->billerCompany = $company;
    }

    public function setBillerAddress($address)
    {
        // set address of biller information
        $this->billerAddress = $address;
    }

    public function setBillerCountry($country = 'US')
    {
        // set country of biller information
        $this->billerCountry = $country;
    }

    public function setBillerState($state)
    {
        // set state of biller information
        $this->billerState = $state;
    }

    public function setBillerCity($city)
    {
        // set city of biller information
        $this->billerCity = $city;
    }

    public function setBillerZip($zip)
    {
        // set zip of biller information
        $this->billerZip = $zip;
    }

    public function setBillerPhone($phone)
    {
        // set phone of biller information
        $this->billerPhone = $phone;
    }

    public function setBillerEmail($email)
    {
        // set email of biller information
        $this->billerEmail = $email;
    }

    public function getBillerFirstName()
    {
        return $this->billerFirstName;
    }
    
    public function getBillerLastname()
    {
        return $this->billerLastName;
    }

    public function getBillerCompany()
    {
        return $this->billerCompany;
    }

    public function getBillerAddress()
    {
        return $this->billerAddress;
    }

    public function getBillerCountry()
    {
        return $this->billerCountry;
    }

    public function getBillerState()
    {
        return $this->billerState;
    }

    public function getBillerCity()
    {
        return $this->billerCity;
    }

    public function getBillerZip()
    {
        return $this->billerZip;
    }

    public function getBillerPhone()
    {
        return $this->billerPhone;
    }

    public function getBillerEmail()
    {
        return $this->billerEmail;
    }
}