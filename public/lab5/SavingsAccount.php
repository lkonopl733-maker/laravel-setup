<?php
// Файл: SavingsAccount.php

require_once 'BankAccount.php';

class SavingsAccount extends BankAccount {
    public static float $interestRate = 0.05;

    public function applyInterest() {
        $interest = $this->balance * self::$interestRate;
        $this->balance += $interest;
        return $interest;
    }

    public static function setInterestRate(float $rate) {
        if ($rate < 0) {
            throw new Exception("Відсоткова ставка не може бути від'ємною.");
        }
        self::$interestRate = $rate;
    }
}