<?php


// Accecc Modifieres (Visibility Keyword) : public | protected | private
// // public    : the property or the methode can access for every where, and this is the default
// // protected : the property and the methode can accessd within the class and by classes derived 
//                from that class
// // private   : the property and the methode can only be accessed within the same class where they 
//                are definded



// Public Keyword :
// the propertie and the methode can be accessed from inside the classe : 
class Fruit
{
    public $name;

    public function get_details()
    {
        echo "Name : " . $this->name;
    }
}

$apple = new Fruit();
$apple->name = "Apple";
// $apple->get_details() ;



// Private Keyword :
// the private keyword allows class properties and methode only to be accessed within the same class 
// whene they are defined
class FruitPrivate
{
    private $name;

    public function get_details()
    {
        echo "Name : " . $this->name . "\n";
    }
}

$secondeApple = new FruitPrivate();



// Protected Keyword :
// the protected access modifiers allows class properties and methodes to be accessed within the class 
// and by classes derived from that class (child classes)

class FruitProtected
{
    protected $name;

    public function setType($name)
    {
        $this->name = $name;
    }
}

class Apple extends FruitProtected
{
    public function get_type()
    {
        echo "Name : " . $this->name;
    }
}

$thirdApple = new Apple();
$thirdApple->setType("ok");
$thirdApple->get_type();