<?php

class Overiding
{
    public    $name = "Ravi ";
    public function age()
    {
        echo "$this->name Teacher age is 40";
    }
}

class Student extends Overiding
{
    public $name = "Junaid";
    public function age()
    {
        echo "$this->name Student age is 21";
    }
}

$t1 = new Overiding();
$t1->age(); // yeh parent class ka method or properties h 
echo "<br/>";
$s1 = new Student(); // yeh parent class ki method or proprties thi humnde override kr di student k according
$s1->age();
