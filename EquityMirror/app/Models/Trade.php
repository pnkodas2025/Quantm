<?php

namespace App\Models;

class Trade
{
    private $id;
    private $symbol;
    private $quantity;
    private $executionTime;
    private $price;
    private $type; // buy or sell
    private $status; // open, closed, cancelled

    public function __construct($symbol, $quantity, $executionTime, $price, $type, $status = 'open')
    {
        $this->symbol = $symbol;
        $this->quantity = $quantity;
        $this->executionTime = $executionTime;
        $this->price = $price;
        $this->type = $type;
        $this->status = $status;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getSymbol()
    {
        return $this->symbol;
    }

    public function getQuantity()
    {
        return $this->quantity;
    }

    public function getExecutionTime()
    {
        return $this->executionTime;
    }

    public function getPrice()
    {
        return $this->price;
    }

    public function getType()
    {
        return $this->type;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function closeTrade()
    {
        $this->status = 'closed';
    }

    public function cancelTrade()
    {
        $this->status = 'cancelled';
    }
}