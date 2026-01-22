<?php
// Parent Class
class Vehicle {
    protected $brand;
    protected $model;
    protected $year;

    public function __construct($brand, $model, $year) {
        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
    }

    public function getDetails() {
        return "$this->brand $this->model ($this->year)";
    }
}

// Child Class 
class Car extends Vehicle {
    private $doors;

    public function __construct($brand, $model, $year, $doors) {
        parent::__construct($brand, $model, $year);
        $this->doors = $doors;
    }

    public function getDetails() {
        return parent::getDetails() . " - Doors: $this->doors";
    }
}

// Child Class
class Motorcycle extends Vehicle {
    private $type;

    public function __construct($brand, $model, $year, $type) {
        parent::__construct($brand, $model, $year);
        $this->type = $type;
    }

    public function getDetails() {
        return parent::getDetails() . " - Type: $this->type";
    }
}

// Example
$car = new Car("Toyota", "Camry", 2022, 4);
$bike = new Motorcycle("Yamaha", "MT-15", 2021, "Sports");

echo $car->getDetails() . "<br>";
echo $bike->getDetails();
