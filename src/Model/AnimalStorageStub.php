<?php 
require_once('Model/AnimalStorage.php');

class AnimalStorageStub implements AnimalStorage {

    protected $animalsTab ;

    public function __construct() {
        $this->animalsTab = [
            "medor" => new Animal('Médor', 'Chien', 7),
            "felix" => new Animal('Félix', 'Chat', 3),
            "denver" => new Animal('Denver', 'Dinosaure', 100),
        ];
    }

    public function read($id) {
        if(array_key_exists($id,$this->animalsTab)) {
            return $this->animalsTab[$id];
        }
        return null;
    }

    public function readAll() {
        return $this->animalsTab;
    }

    public function create(Animal $a) {
        throw new Excpetion("Erreur de Creation");
    }

    public function delete($id) {
        throw new Excpetion("Erreur de Suppression");
    }

    public function update($id,Animal $a) {
        throw new Excpetion("Erreur de Modification");
    }


}



?>