<?php
//Connexion à la base de données

require_once 'config_perso.php';

if (!($ordiPerso)) {
    define('DB_HOST', 'lakartxela.iutbayonne.univ-pau.fr');
    define('DB_NAME', 'wdescat_pro');
    define('DB_USER', 'wdescat_pro');
    define('DB_PASS', 'wdescat_pro');
}

define('PREFIXE_TABLE', 'share_');

// Constante de la partie vue
define('WEBSITE_TITLE', 'Share');
define('WEBSITE_VERSION', '0');
define('WEBSITE_DESCRIPTION', 'Un réseau social où l\'on peut partager des recettes sous forme de vidéos. Mais aussi acheter, vendre, prêter et donner des ustensiles.');
define('WEBSITE_LANGUAGE', 'fr');
