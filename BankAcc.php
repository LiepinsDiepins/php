<?php

class BankAccount{

    public $owner;
    private $balance;

    public function __construct($owner, $balance) {
        $this->owner = $owner;
    }

    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
        } else {
            echo "Cant deposit negative amount!<br>";
        }
    }

    public function withdraw($amount) {
        if($amount <= 0) {
            echo "Cant withdraw negative amount!<br>";
            return;
        }
        if ($amount > $this->balance) {
            echo "Account doesnt have enough balance!<br>";
            return;
        }

        $this->balance -= $amount;
    }


    public function printInfo(){
        echo "Account owner: " . $this->owner . "<br>";
        echo "Account remaining balance: " . $this->balance . " $";
    }
}