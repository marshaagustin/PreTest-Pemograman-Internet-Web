<?php

// CLASS PERSON

class Person {
    public $firstName;
    public $lastName;

    function sayHello($name) {
        return "Hello $name, nama saya $this->firstName $this->lastName <br>";
    }

    function sayGoodBye($name) {
        return "Good Bye $name, sampai jumpa! <br>";
    }
}

$eko = new Person();
$eko->firstName = "Eko";
$eko->lastName = "Eko";

$joko = new Person();
$joko->firstName = "Joko";
$joko->lastName = "Nugraha";

$budi = new Person();
$budi->firstName = "Budi";
$budi->lastName = "Nugraha";

echo "<h3>Contoh Class Person</h3>";
echo $eko->sayHello("Caca");
echo $joko->sayHello("Caca");
echo $budi->sayGoodBye("Caca");


// CLASS CAR

class Car {
    public $name;
    public $brand;

    function startEngine() {
        return "Mesin mobil $this->name dinyalakan <br>";
    }

    function stopEngine() {
        return "Mesin mobil $this->name dimatikan <br>";
    }
}

$avanza = new Car();
$avanza->name = "Avanza";
$avanza->brand = "Toyota";

$almaz = new Car();
$almaz->name = "Almaz";
$almaz->brand = "Wuling";

$mobilio = new Car();
$mobilio->name = "Mobilio";
$mobilio->brand = "Honda";

echo "<h3>Contoh Class Car</h3>";
echo $avanza->startEngine();
echo $almaz->startEngine();
echo $mobilio->stopEngine();

?>