<?php

class AnimalBuilder {
    protected $data;
    protected $error;
    protected const NAME_REF = "NOM";
    protected const SPECIES_REF =  "ESPECE";
    protected const AGE_REF = "AGE";
    protected const PATH_REF = "PATH";
    protected $path;
    
    public function __construct($data) {
        $this->data =  $data;
        $this->error = null;
        $this->path = "";
    }

    public function createAnimal(){
        $name = htmlspecialchars($this->data[self::NAME_REF]);
        $age = htmlspecialchars($this->data[self::AGE_REF]);
        $species = htmlspecialchars($this->data[self::SPECIES_REF]);
        $animal = new Animal($name, $species , $age, $this->path);
        return $animal;
        
    }

    public function isValid() {
        $name = htmlspecialchars($this->data[self::NAME_REF]);
        $age = htmlspecialchars($this->data[self::AGE_REF]);
        $species = htmlspecialchars($this->data[self::SPECIES_REF]);
        if($this->isFile()){
            $this->path = htmlspecialchars("../img/".basename($_FILES['PATH']['name']));
        }
        if($name != "" && $age>0 && is_numeric($age) && $species != "" && $this->path != ""){
            return True;
        }
        else{
            if(!is_numeric($age) || $age<0){
                $this->error = "<p style ='color : red'>Veuillez entrer un entier positif pour l'âge! </p>";
            }
            if ($name === "") {
                $this->error .= "<p style ='color : red'>Veuillez entrer un nom!</p>";
            }
            if ($species === "") {
                $this->error .= "<p style ='color : red'>Veuillez entrer un espèce!</p>";
            }
            if ($this->path === "") {
                $this->error .= "<p style ='color : red'>Veuillez choisir une image valide !</p>";
            }
        }
        
    }

    public function isFile(){
        $types = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF];
        //$path = "";
        $tailleMax = 4 * 1024 * 1024;

        if (!empty(($_FILES['PATH']['tmp_name']))) {
            $typePic = exif_imagetype($_FILES['PATH']['tmp_name']);
            $tailleFichier = $_FILES['PATH']['size'];

            if ($tailleFichier > $tailleMax) {
                $this->error = "<p style='color: red'>Le fichier dépasse la taille maximale!</p>";
                return false;
            }

            if ($typePic && in_array($typePic, $types)) {

                $chemin = "../img/".basename($_FILES['PATH']['name']);
                if (move_uploaded_file($_FILES['PATH']['tmp_name'], $chemin)){
                    return True; 
                } else {
                    return False;
                }
            }
            else {
                return False;
            }
        } 
        return False;
    }  

    public function getNameRef() {
        return self::NAME_REF;
    }    

    public function getSpeciesRef() {
        return self::SPECIES_REF;
    }    

    public function getAgeRef() {
        return self::AGE_REF;
    }  
    
    public function getPathRef() {
        return self::PATH_REF;
    }  

    public function getData() {
        return $this->data;
    }    

    public function getError() {
        return $this->error;
    }    


}




?>