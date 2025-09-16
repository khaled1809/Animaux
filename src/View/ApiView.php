<?php
header("Access-Control-Allow-Origin: https://dev-22012628.users.info.unicaen.fr");
require_once('View/InterfaceView.php');
class ApiView implements InterfaceView{
    protected $api_router;

    public function __construct(ApiRouter $api_router){
        $this->api_router = $api_router;
    }

    public function prepareListPage(array $animals) {
        $resultat = [];
        foreach($animals as $id => $animal){
            $resultat[] = [
                'id' => $id,
                'nom' => $animal->getName(),
            ];
        }
        header('Content-type: application/json');
        echo (json_encode($resultat));
        exit();
    }

    public function prepareAnimalPage(Animal $animal){
        $resultat = [
            'nom' => $animal->getname(),
            'espece' => $animal->getSpecies(),
            'age' => $animal->getAge()

        ];
        
        header('Content-type: application/json');
        echo (json_encode($resultat));
        exit();
    }

    public function prepareUnknownAnimalPage() {
        header('Content-Type: application/json');
        http_response_code(404);
        echo json_encode(["error" => "Animal non trouvé"]);
        exit();
    }


}
?>
