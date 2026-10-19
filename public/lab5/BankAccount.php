<?php
// Файл: BankAccount.php

require_once 'AccountInterface.php';
require_once 'Exceptions.php'; //власні винятки

class BankAccount implements AccountInterface {
    public const MIN_BALANCE = 0;

    protected float $balance;
    protected string $currency;

    public function __construct(string $currency = "USD", float $initialBalance = 0.0) {
        if ($initialBalance < self::MIN_BALANCE) {
            throw new InvalidAmountException("Початковий баланс не може бути меншим за мінімально допустимий.");
        }
        $this->currency = $currency;
        $this->balance = $initialBalance;
    }

    public function deposit($amount) {
        if (!is_numeric($amount) || $amount <= 0) {
            throw new InvalidAmountException("Сума для поповнення має бути числом більшим за нуль.");
        }
        $this->balance += (float)$amount;
        return $this->balance;
    }

    public function withdraw($amount) {
        if (!is_numeric($amount) || $amount <= 0) {
            throw new InvalidAmountException("Сума для зняття має бути числом більшим за нуль.");
        }

        if (($this->balance - $amount) < self::MIN_BALANCE) {
            throw new InsufficientFundsException("Недостатньо коштів на рахунку для виконання операції.");
        }

        $this->balance -= (float)$amount;
        return $this->balance;
    }

    public function getBalance() {
        return $this->balance;
    }

    public function getCurrency() {
        return $this->currency;
    }
}