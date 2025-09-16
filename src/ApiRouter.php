<?php
require_once('View/ApiView.php');
require_once('View/View.php');
require_once('Control/Controller.php');
class ApiRouter{
    public function main(AnimalStorage $animalStorage){
        if (isset($_GET['collection']) && isset($_GET['id']) && $_GET['collection'] === 'animaux') {
            $view = new ApiView($this);
            $control = new Controller($view , $animalStorage) ;
            $control->showInformation($_GET['id']);
        }
        elseif(isset($_GET['collection']) && $_GET['collection'] === 'animaux'){    
            $view = new ApiView($this);
            $control = new Controller($view , $animalStorage) ;
            $control->showList();
        } else {
            $view = new View($this);
            $control = new Controller($view, $animalStorage) ;
            $control->showAccueilPage();
        }
    }
    
}
?>