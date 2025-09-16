<?php
require_once('Model/Animal.php');
require_once('Model/AnimalBuilder.php');
require_once('View/InterfaceView.php');

class Controller {

    protected $view ;
    protected $animalStorage ;

    public function __construct(InterfaceView $view , AnimalStorage $animalStorage) {
        $this->view = $view;
        $this->animalStorage = $animalStorage ;
    }

    public function showInformation($id) {
        $animal = $this->animalStorage->read($id) ;
        if($animal !== null) {
            $this->view->prepareAnimalPage($animal) ;
        } else {
            $this->view->prepareUnknownAnimalPage();
        }
    }

    public function showList() {
        $this->view->prepareListPage($this->animalStorage->readAll());
    }

    public function showAccueilPage() {
        $this->view->prepareAccueilPage() ;
    }

    public function createNewAnimal(){
        $animalBuilder = new AnimalBuilder(array());
        $this->view->prepareAnimalCreationPage($animalBuilder);
    }

    public function saveNewAnimal(array $data) {
        $animalBuilder = new AnimalBuilder($data); 
        if($animalBuilder->isValid()) {
            $animal = $animalBuilder->createAnimal();
            $id = $this->animalStorage->create($animal);
            $this->view->displayAnimalCreationSuccess($id);
        }
        else{
            $this->view->prepareAnimalCreationPage($animalBuilder);
        }     
    }
 
}

?>