<?php

echo "Shein" . "<br>";

require_once "BankAcc.php";

$account = new BankAccount("Imants", 10);

$account->deposit(60);

$account->withdraw(3);

$account->printInfo();