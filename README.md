# A_01Share

## Config
Pour gérer la connexion à la base de données en fonction de la plateforme (Citri/Ordinateur personnel), il faut que **chacun·e** qui clone ce dépôt crée un fichier `config_perso.php` dans `config/`.

### Citrix
Le fichier doit contenir le code suivant :
```
<?php
$ordiPerso = false;
```

### Ordinateur personnel
Le fichier doit contenir le code suivant :
```
<?php
$ordiPerso = true;

define('DB_HOST', 'localhost');
define('DB_NAME', 'nom_de_bd');   // à remplacer
define('DB_USER', 'user_de_bd');  // à remplacer
define('DB_PASS', 'mdp_de_user'); // à remplacer
```