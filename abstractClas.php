<?php


// ABSTRACT CLASS AND METHODE =>
// An abstract class is a class that containe at least one abstract methode, abstract methode is a methode that 
// is declared but not imblemented into the abstract class, the implementation must be done in the child class .


abstract class Car
{
    public $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    abstract public function message();
}


class Dacia extends Car
{
    function message()
    {
        echo "Name : $this->name" . "\n";
    }
}

$firstDacia = new Dacia("logan");
$firstDacia->message();


$secondeDacia = new Dacia("stepwear");
$secondeDacia->message();
