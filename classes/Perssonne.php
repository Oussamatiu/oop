<?php

abstract class Personne {
    private static $id = 0;
    private $nom;
    private $email;

    public function __construct($nom , $email)
    {
        self::$id++;
        $this->nom = $nom;
        $this->email = $email;
    }
    public function __get($name)
    {
        return $this->$name;
    }
    public function __set($name, $value)
    {
        $this->$name = $value;
    }
    
}