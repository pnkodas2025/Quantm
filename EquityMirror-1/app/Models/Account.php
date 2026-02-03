<?php

namespace App\Models;

class Account
{
    private $accountId;
    private $userId;
    private $balance;
    private $tradeHistory;

    public function __construct($accountId, $userId, $balance = 0)
    {
        $this->accountId = $accountId;
        $this->userId = $userId;
        $this->balance = $balance;
        $this->tradeHistory = [];
    }

    public function getAccountId()
    {
        return $this->accountId;
    }

    public function getUserId()
    {
        return $this->userId;
    }

    public function getBalance()
    {
        return $this->balance;
    }

    public function setBalance($balance)
    {
        $this->balance = $balance;
    }

    public function getTradeHistory()
    {
        return $this->tradeHistory;
    }

    public function addTrade($trade)
    {
        $this->tradeHistory[] = $trade;
    }
}