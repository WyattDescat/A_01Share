<?php

// Ajout de l'autoload de composer
require_once 'vendor/autoload.php';

// Ajout du fichier constantes qui permet de configurer le site
require_once 'config/constantes.php';

// Ajout du code pour initialiser twig
require_once 'config/twig.php';

// Ajout des controllers
require_once 'controllers/controller.class.php';
require_once 'controllers/controller_factory.class.php';
require_once 'controllers/controller_video.class.php';
require_once 'controllers/controller_marketPlace.class.php';
require_once 'controllers/controller_utilisateur.class.php';
require_once 'controllers/controller_conversation.class.php';


// Ajout des modeles 
require_once 'modeles/bd.class.php';

require_once 'modeles/validator.class.php';

require_once 'modeles/video.class.php';
require_once 'modeles/video.dao.php';

require_once 'modeles/video_categorie.class.php';
require_once 'modeles/video_categorie.dao.php';

require_once 'modeles/ustensile.class.php';
require_once 'modeles/ustensile.dao.php';

require_once 'modeles/ustensile_categorie.class.php';
require_once 'modeles/ustensile_categorie.dao.php';

require_once 'modeles/photo.class.php';
require_once 'modeles/photo.dao.php';

require_once 'modeles/conversation.class.php';
require_once 'modeles/conversation.dao.php';

require_once 'modeles/message.class.php';
require_once 'modeles/message.dao.php';

require_once 'modeles/acheter.class.php';
require_once 'modeles/acheter.dao.php';

require_once 'modeles/utilisateur.class.php';
require_once 'modeles/utilisateur.dao.php';
