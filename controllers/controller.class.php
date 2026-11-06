<?php

class Controller{
    private ?PDO $pdo;
    private \TWIG\Loader\FilesystemLoader $loader;
    private \TWIG\Environment $twig;
    private ?array $get = null;
    private ?array $post = null;

    
}