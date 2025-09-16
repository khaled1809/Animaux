<?php

require_once('View/View.php');
require_once('Control/Controller.php');

class Router {
    public function main(AnimalStorage $animalStorage) {

        $feedback = '';
        if(key_exists('feedback',$_SESSION)) {
            $feedback = $_SESSION['feedback'];
            unset($_SESSION['feedback']);
        }
        
        $view = new View($this, $feedback);
        $control = new Controller($view , $animalStorage) ;
        
        if ((isset($_GET['action']))) {
            if(($_GET['action']==="liste")){
                $control->showList();
            } elseif(($_GET['action']==="nouveau")){
                $control->createNewAnimal();
            } elseif(($_GET['action']==="sauverNouveau")){
                $control->saveNewAnimal($_POST);
            } 
        } elseif(isset($_GET['id'])) {
            $control->showInformation($_GET['id']);
        } else {
            $control->showAccueilPage();
        }

        /*
        *Test de debug sur la variable animalStorage
            $view->prepareDebugPage($animalStorage);
        */ 

        $view->render(); 
        
    }

    public function getAccueilURL() {
        return 'site.php';
    }

    public function getAnimalURL($id) {
        return '?id=' . $id ;
    }
    
    public function getAnimalListURL() {
        return '?action=liste';
    }

    public function getAnimalCreationURL(){
        return '?action=nouveau';
    }

    public function getAnimalSaveURL(){
        return '?action=sauverNouveau';
    }

    public function POSTredirect($url, $feedback){
        $_SESSION['feedback'] = $feedback;
        header("Location: ".$url, true, 303);
        exit();
    }
}


?>
