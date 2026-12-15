<?php


// interface are similaire to abstract classes, The different between interface and abstract class
// // . Interface connot have properties. while abstract classes can 
// // . All interface methodes must be public 


interface Animal
{
    function makeSound();
}


class Cat implements Animal
{
    public function makeSound()
    {
        echo "Meow \n";
    }
}

class Dog implements Animal
{
    public function makeSound()
    {
        echo "Woff \n";
    }
}

$cat = new Cat();
$cat->makeSound();


$dog = new Dog();
$dog->makeSound();

