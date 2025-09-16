<?php 

interface AnimalStorage {

    public function read($id) ;
    public function readAll() ;

    /*
        Ajoute à la base l'animal donné en argument, et retourne l'identifiant de l'animal ainsi créé.
    */
    public function create(Animal $a) ; 
    /*
        Supprime de la base l'animal correspondant à l'identifiant donné en argument;
    */
    public function delete($id);
    /* 
        Met à jour dans la base l'animal d'identifiant donné, en le remplaçant par l'animal donné;
     */
    public function update($id, Animal $a) ; 

}

?>