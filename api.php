<?php
/*
 * On indique que les chemins des fichiers qu'on inclut
 * seront relatifs au répertoire src.
 */
set_include_path("./src");

/* Inclusion des classes utilisées dans ce fichier */
require_once("ApiRouter.php");
require_once("Model/AnimalStorageStub.php");
require_once("PathInfoRouter.php");
require_once("Model/AnimalStorageSession.php");
require_once("View/View.php");
require_once('Model/AnimalStorageMySQL.php');
require_once('/users/djellal232/private/mysql_config.php');

//On demarre une nouvelle session
session_start();

/*
 * Cette page est simplement le point d'arrivée de l'internaute
 * sur notre site. On se contente de créer un routeur
 * et de lancer son main.
 */
 // Construction du Data Source Name (DSN)
 $dsn = DB_HOST . DB_NAME;
 // Création de la connexion PDO
 $pdo = new PDO($dsn, DB_USER, DB_PASS);

$router = new ApiRouter();
$animals = new AnimalStorageMySQL($pdo);
$router->main($animals);
?>