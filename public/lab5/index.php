<?php
// Файл: index.php

require_once 'BankAccount.php';
require_once 'SavingsAccount.php';

echo "<h2>Тестування банківської системи</h2>";

try {
    //Створення стандартного банківського рахунку
    echo "<h3>1. Операції зі звичайним рахунком (BankAccount)</h3>";
    $myAccount = new BankAccount("USD", 500.0);
    echo "Створено рахунок. Валюта: {$myAccount->getCurrency()}, Баланс: {$myAccount->getBalance()} USD<br>";

    // Поповнення рахунку
    $myAccount->deposit(200.0);
    echo "Поповнено на 200 USD. Поточний баланс: {$myAccount->getBalance()} USD<br>";

    // Зняття коштів
    $myAccount->withdraw(150.0);
    echo "Знято 150 USD. Поточний баланс: {$myAccount->getBalance()} USD<br>";

    //Тестування накопичувального рахунку (SavingsAccount)
    echo "<h3>2. Операції з накопичувальним рахунком (SavingsAccount)</h3>";
    $savings = new SavingsAccount("EUR", 1000.0);
    echo "Створено накопичувальний рахунок. Баланс: {$savings->getBalance()} EUR<br>";
    echo "Поточна відсоткова ставка: " . (SavingsAccount::$interestRate * 100) . "%<br>";

    // Застосування відсотків
    $earned = $savings->applyInterest();
    echo "Нараховано відсотки: {$earned} EUR. Новий баланс: {$savings->getBalance()} EUR<br>";

    // розширена обробка винятків (Помилки)
    echo "<h3>3. Перевірка обробки винятків та помилок</h3>";

    // Спроба зняти занадто велику суму
    try {
        echo "Спроба зняти 5000 USD звичайного рахунку...<br>";
        $myAccount->withdraw(5000.0);
    } catch (Exception $e) {
        echo "<b style='color:red;'>Виняток перехоплено: " . $e->getMessage() . "</b><br>";
    }

    // Спроба внести негативну суму
    try {
        echo "Спроба поповнити рахунок на -50 USD...<br>";
        $myAccount->deposit(-50.0);
    } catch (Exception $e) {
        echo "<b style='color:red;'>Виняток перехоплено: " . $e->getMessage() . "</b><br>";
    }

    // Спроба зняти від'ємну суму (додатковий тест)
    try {
        echo "Спроба зняти -100 USD...<br>";
        $myAccount->withdraw(-100.0);
    } catch (Exception $e) {
        echo "<b style='color:red;'>Виняток перехоплено: " . $e->getMessage() . "</b><br>";
    }

    // Спроба встановити некоректну відсоткову ставку
    try {
        echo "Спроба встановити відсоткову ставку -0.1 (-10%)...<br>";
        SavingsAccount::setInterestRate(-0.1);
    } catch (Exception $e) {
        echo "<b style='color:red;'>Виняток перехоплено: " . $e->getMessage() . "</b><br>";
    }

} catch (Exception $e) {
    echo "<b style='color:red;'>Загальна помилка: " . $e->getMessage() . "</b>";
}