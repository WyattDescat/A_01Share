# A_01Share

## Config
Pour gérer la connexion à la base de données, il faut que **chacun·e** qui clone ce dépôt crée un fichier `config.yml` dans `config/`.
Un fichier `config_exemple.yml` est disponible pour être copié et modifier.

### config_exemple.yml
Le fichier doit contenir le code suivant :
```
db: 
  host: change_me
  name: change_me
  user: change_me
  password: change_me
```

## Libraries


Avec NPM, installez :
- Composer
- Bootstrap
- DataTables (Bootstrap 5)
> [!TIP]
> Installez automatiquement les libraries avec
> ```npm install```

Avec Composer, installez :
- twig/twig
- twig/intl-extra
- symfony/yaml
- james-heinrich/getid3
> [!TIP]
> Installer automatiquement les libraries avec
> ```composer install```