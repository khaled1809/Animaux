<?php
require_once('View/InterfaceView.php');

class View implements InterfaceView{

    protected $title ;
    protected $content ;
    protected $router ;
    protected $menu;
    protected $feedback;

    public function __construct($router ,$feedback) {
        $this->router = $router;
        $this->feedback = $feedback;
    }

    public function render() {
        require('squelette.php');
    }

    protected function getMenu() {
        $this->menu = [
            "Accueil" => $this->router->getAccueilURL(),
            "Liste d'animaux" =>  $this->router->getAnimalListURL(),
            "Nouvel animal" =>  $this->router->getAnimalCreationURL()
        ];
        return $this->menu;
	}

    public function prepareDebugPage($variable) {
        $this->title = 'Debug';
        $this->content = '<pre>'.htmlspecialchars(var_export($variable, true)).'</pre>';
    }

    public function prepareAnimalCreationPage(AnimalBuilder $animalBuilder) {
        $this->title = 'Ajouter votre animal';
        $s = '<form  action="'.$this->router->getAnimalSaveURL().'" enctype="multipart/form-data" method="POST">'."\n";
        if($animalBuilder->getError() != null){
           $s .= $animalBuilder->getError();
        }
        $s .= self::getFormFields($animalBuilder);
        $s .= "<button>Créer</button>\n";
        $s .= "</form>\n";
        $this->content = $s;
    }

    public function prepareAccueilPage() {
        $this->title = 'Accueil' ;
        $this->content = 'Page d\'accueil ' ;
    }
    
    
    public function prepareUnknownAnimalPage() {
        $this->title = 'Erreur' ;
        $this->content = 'Page d\'erreur , id non connu';
    }

    public function prepareAnimalPage(Animal $animal) {
        $this->title = 'Page sur '. $animal->getName();
        $this->content = $animal->getName() . ' est un animal de l\'espèce ' . $animal->getSpecies(). ' agé de '. $animal->getAge().' ans<br>' ;
        $this->content .= "<img src = '" .$animal->getPath()."'>"; 
    }

    public function prepareListPage(array $animals) {
        $this->title = 'Liste d\'animaux ';
        $this->content = '<ul>';
        foreach ($animals as $id => $animal) {
            $url = $this->router->getAnimalURL($id);
            $this->content .= '<li><a href="' . htmlspecialchars($url). '">' . htmlspecialchars($animal->getName()) . '</a></li>';
        }

        $this->content .= '</ul>';
    }

    public function getFormFields(AnimalBuilder $animalBuilder) {
        $ref_name= $animalBuilder->getNameRef();
        $ref_species= $animalBuilder->getSpeciesRef();
        $ref_age= $animalBuilder->getAgeRef();
        $ref_path= $animalBuilder->getPathRef();

        if(!empty($animalBuilder->getData())) {
            $data = $animalBuilder->getData();
            $name = $data[$ref_name];
            $age = $data[$ref_age];
            $species = $data[$ref_species];
            //$path = $data[$ref_path];
        } else {
            $name = "";
            $age = "";
            $species = "";
            
        }
        
        $s = "";
		$s .= '<p><label>Nom de l\'animal: <input type="text" name="'.$ref_name.'" value="';
        $s .= $name;
		$s .= "\" />";
        $s .= '</label></p>'."\n";
        $s .= '<label>Age de l\'animal : <input type="text" name="'.$ref_age.'" value="';
        $s .= $age;
		$s .= "\" />";
        $s .= '</label></p>'."\n";
        $s .= '<label>Espéce de l\'animal  : <input type="text" name="'.$ref_species.'" value="';
        $s .= $species;
		$s .= "\" />";
        $s .= '</label></p>'."\n";
        $s .= '<label>Image de l\'animal  : <input type="file" name="'.$ref_path.'" value="';
		$s .= "\" />";
        $s .= '</label></p>'."\n";
		return $s;
    }

    public function prepareErrorPage() {
        $this->title = 'Erreur' ;
        $this->content = 'Page d\'erreur veuillez entrer des données valides' ;
    }

    public function displayAnimalCreationSuccess($id){
        $url = $this->router->getAnimalURL($id);
        $this->router->POSTredirect($url, 'Animal crée avec succès');
    }


}

?>