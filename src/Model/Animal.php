<?php 
class Animal{
    protected $name;
    protected $species;
    protected $age;
    protected $path;

    public function __construct($name, $species, $age ,$path){
        $this->name = $name;
        $this->species = $species;
        $this->age = $age;
        $this->path = $path;
    }

    public function getName(){
        return $this->name;
    }

    public function getSpecies(){
        return $this->species;
    }
    public function getAge(){
        return $this->age;
    }

    public function getPath(){
        return $this->path;
    }
}



?>