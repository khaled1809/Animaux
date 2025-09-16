<?php
require_once('Model/AnimalStorage.php');

class AnimalStorageMySQL implements AnimalStorage {
    protected $pdo ;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function read($id) {
       
        $rq = "SELECT * FROM animals WHERE id = :id";
        $stmt = $this->pdo->prepare($rq);
        $data = array(":id" => $id);
        $stmt->execute($data);
        $resultat = $stmt->fetch();
        if($resultat) {
            return new Animal($resultat['name'], $resultat['species'], $resultat['age'], $resultat['path']);
        }
        return null;
    }

    public function readAll() {
        $tab_res = array();
        $resultat = [];
        $tab_res = $this->pdo->query("SELECT * FROM animals")->fetchAll();
        foreach($tab_res as $res) {
            $resultat[$res['id']] = new Animal($res['name'], $res['species'], $res['age'], $res['path']);
        }
        return $resultat;
    }

    public function create(Animal $a) {
        try {
            $name = $a->getName();
            $species = $a->getSpecies();
            $age = $a->getAge();
            $path = $a->getPath();
    
            $requete = "INSERT INTO animals (name, species, age , path) VALUES (:name, :species, :age, :path)";
            $stmt = $this->pdo->prepare($requete);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':species', $species);
            $stmt->bindParam(':age', $age);
            $stmt->bindParam(':path', $path);

            if ($stmt->execute()) {
                return $this->pdo->lastInsertId(); 
            } else {
                return false; 
            }
        } catch (PDOException $e) {
            return 'ERREUR' . $e->getMessage();
        }
    }
    

    public function delete($id) {
        throw new Exception("not yet implemented");
    }

    public function update($id,Animal $a) {
        throw new Exception("not yet implemented");
    }

}


?>