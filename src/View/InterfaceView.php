<?php
interface InterfaceView{
    public function prepareAnimalPage(Animal $animal);

    public function prepareListPage(array $animals);

    public function prepareUnknownAnimalPage();
}
?>