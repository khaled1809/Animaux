#  Site des Animaux

Un site web en **HTML/CSS/PHP/MySQL** utilisant le modèle **MVC (Model - View - Controller)** permettant de gérer une base de données d’animaux.  
L’application offre une interface permettant :  
-  **d’ajouter** un nouvel animal,  
-  **d’afficher** la liste des animaux enregistrés,  
-  **de consulter** la fiche détaillée d’un animal (avec sa photo, son espèce, son âge, etc.).  

---

##  Structure du projet

####  .
##### ├── api.php  (Point d'accès à l'API (mode JSON))
##### ├── site.php  (Point d'entrée principal du site web)
##### ├── img/ (Les images des animaux)
##### ├── skin/
##### │ └── screen.css  (Feuille de style)
##### └── src/
##### ├── ApiRouter.php  (Router pour l'API)
##### ├── Control/
##### │ └── Controller.php  (Contrôleur principal)
##### ├── Model/
##### │ ├── Animal.php  (Classe représentant un animal)
##### │ ├── AnimalBuilder.php  (Classe de construction/validation d'un animal)
##### │ ├── AnimalStorage.php  (Interface de stockage des animaux)
##### │ ├── AnimalStorageMySQL.php  (Stockage dans une base MySQL)
##### │ ├── AnimalStorageSession.php  (Stockage en session)
##### │ └── AnimalStorageStub.php  (Stockage factice)
##### ├── PathInfoRouter.php  (Gestion des routes via PATH_INFO)
##### ├── Router.php  (Routeur principal de l’application)
##### └── View/
##### ├── ApiView.php  (Vue pour l'API)
##### ├── InterfaceView.php  (Vue pour l'interface web)
##### ├── squelette.php  (Gabarit HTML (layout principal))
##### └── View.php  (Classe de base pour les vues)


---

##  Installation et démarrage

1. **Cloner ou extraire** le projet dans le dossier de votre serveur local .
2. **Créer la base de données MySQL**  
- Ouvrir **phpMyAdmin** ou un client MySQL.  
- Créer une nouvelle base.  
- Créer une table `animal` avec des champs comme :  
  CREATE TABLE animal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    espece VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    photo VARCHAR(255) DEFAULT NULL
  );
3. **Configurer la connexion à la base** :Dans le fichier AnimalStorageMySQL.php, vérifier ou adapter les paramètres de connexion à MySQL.
4. **Démarrer le serveur local**
5. **Accéder au site** depuis un navigateur.    


##  Fonctionnalités

- Liste des animaux : affiche tous les animaux enregistrés avec leur nom et leur espèce.
- Détails d’un animal : page dédiée avec la photo, l’espèce et l’âge.
- Ajout d’un animal : formulaire pour ajouter un nouvel animal dans la base.
- Architecture MVC : séparation claire entre Modèle, Vue et Contrôleur.
- API : accès aux données au format JSON via api.php.


##  Ressources
- Les **images** des animaux se trouvent dans le dossier [`img/`](./img).  


##  Prérequis

-  Serveur local (XAMPP, WAMP, MAMP ou LAMP).  
-  Base de données MySQL.
-  PHP 7.4+ . 

---


## Notes techniques

- **Modèle (Model)** : gère les données (Animal et ses différents stockages).

- **Vue (View)** : s’occupe de l’affichage (HTML/CSS).

- **Contrôleur (Controller)** : traite les requêtes et fait le lien entre les données et l’interface utilisateur.

- **Router** : oriente les URLs vers les bonnes actions en fonction des requêtes.


##  Auteur : Khaled DJELLALI