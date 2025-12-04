<?php

namespace Quxtv\PayPlugin\Traits;

trait OrderInformation
{
    public $amount;
    public $invoiceNumber;
    public $freight;
    public $tax;

    public function setAmount($amount)
    {
        // set total amount
        $this->amount = $amount;
    }

    public function setInvoiceNumber($invoiceNumber)
    {
        // set invoiceNumber
        $this->invoiceNumber = $invoiceNumber;
    }

    public function setFreight($freight = 0)
    {
        // set freight for the shipping fee
        $this->freight = $freight;
    }

    public function setTax($tax = 0)
    {
        $this->tax = $tax;
    }

    public function getAmount()
    {
        return $this->amount;
    }

    public function getInvoiceNumber()
    {
        return $this->invoiceNumber;
    }

    public function getFreight()
    {
        return $this->freight;
    }

    public function getTax()
    {
        return $this->tax;
    }
}