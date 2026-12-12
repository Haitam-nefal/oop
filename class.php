<?php


class Fruit
{
    public $name;
    public $color;



    public function set_details($name, $color)
    {
        $this->name = $name;
        $this->color = $color;
    }

    public function get_details()
    {
        echo "Name : " . $this->name . ",Color : " . $this->name . "\n";
    }

}

$firstFruit = new Fruit();
$firstFruit->set_details("Apple", "Red");
$firstFruit->get_details();


var_dump($firstFruit instanceof Fruit);
