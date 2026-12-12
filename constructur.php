<?php

// the constructor is a function or methode that can create values for any object created .

class Fruit
{
    public $name;
    public $color;


    public function __construct($name, $color)
    {
        $this->name = $name;
        $this->color = $color;
    }

    public function get_details()
    {
        echo "Name : " . $this->name . ", Color : " . $this->color;
    }

}

$apple = new Fruit("apple", "red") ;
$apple->get_details() ;