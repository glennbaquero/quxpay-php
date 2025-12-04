<?php

namespace Quxtv\PayPlugin\Traits;

trait LineItem
{
    public $products = [];
    public $productsSubscription = [];
    public $lineItems = [];

    public function setLineItems($id, $quantity, $productName, $price, $subscription = false)
    {
        // set line items

        $items = [
            'id' => $id,
            'quantity' => $quantity,
            'product_price' => $price,
            'product_name' => $productName,
            'subscription' => $subscription,
        ];

        $this->lineItems[] = $items;

        if ($subscription) {
            $this->setProductsWithSubscription($items);
        } else {
            $this->setProducts($items);
        }
    }

    public function setProducts($items)
    {
        // set products 
        $this->products[] = $items;
    }

    public function setProductsWithSubscription($items)
    {
        // set products checkout
        $this->productsSubscription[] = $items;
    }

    public function getLineItems()
    {
        return $this->lineItems;
    }

    public function getProducts()
    {
        return $this->products;
    }

    public function getProductsSubscription()
    {
        return $this->productsSubscription;
    }
}