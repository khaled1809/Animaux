<?php

require_once('View/View.php');
require_once('Control/Controller.php');

class PathInfoRouter {

    public function main(AnimalStorage $animalStorage) {

        $view = new View($this) ;
        $control = new Controller($view , $animalStorage) ;
        
        if (isset($_SERVER['PATH_INFO'])) {
            $path = trim($_SERVER['PATH_INFO'], '/');

            if ($path === 'liste') {
                $control->showList();
            } 

            elseif ($path) {
                $control->showInformation($path);
            } 

            else {
                $view->prepareAccueilPage();
            }
        } else {
            $view->prepareAccueilPage();
        }

        $view->render(); 
    }

    public function getAnimalURL($id) {
        return  urlencode($id) ;
    }

}


?>
