<?php
//Connexion à la base de données

use Symfony\Component\Yaml\Yaml;

$configFile = __DIR__ . "/config.yml";
if (!file_exists($configFile)) {
    throw new Exception("Le fichier de configuration $configFile est introuvable");
}

$config = Yaml::parseFile($configFile)['db'];

define('DB_HOST', $config['host']);
define('DB_NAME', $config['name']);
define('DB_USER', $config['user']);
define('DB_PASS', $config['password']);

define('PREFIXE_TABLE', 'share_');

// Constante de la partie vue
define('WEBSITE_TITLE', 'Share');
define('WEBSITE_VERSION', '0');
define('WEBSITE_DESCRIPTION', 'Un réseau social où l\'on peut partager des recettes sous forme de vidéos. Mais aussi acheter, vendre, prêter et donner des ustensiles.');
define('WEBSITE_LANGUAGE', 'fr');
