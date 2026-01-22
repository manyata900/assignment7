<?php
abstract class Person {
    protected $name;
    protected $email;
    protected $phone;

    public function __construct($name, $email, $phone) {
        $this->name  = $name;
        $this->email = $email;
        $this->phone = $phone;
    }

    abstract public function getRole();
}