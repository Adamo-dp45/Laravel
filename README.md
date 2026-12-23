### Laravel `laravel.com`

- php artisan serve : Permet de lancer le serveur, ou..
- composer run dev : !! un ensemble de commande comme le serveur de fil d'attente..

- **Command**
    > php artisan list : Pour lister toutes les commandes
    > php artisan help <commande> : !! afficher l'aide d'une commande
    > php artisan about : !! les informations sur le laravel installé
    > php artisan storage:link : Permet de créer le lien symbolique entre `public/storage` et `storage/app/public`, nécéssaire pour l'upload de fichiers
    > php artisan vendor:publish : !! d'importer des templates de package `ressources/views/vendor`
    > php artisan route:list : !! d'afficher toutes les routes de l'application
    > php artisan route:clear : !! vider le cache des routes, après avoir modifié des fichiers de config ou des services
    > php artisan route:cache : !! générer le cache des routes
    > php artisan cache:clear : !! vider le cache de l'application
    > php artisan view:clear : !! le cache des vues, après avoir modifié tes fichiers de routes `web.php - api.php`
    > php artisan config:clear : !! le cache de configuration, après avoir modifié des vues compilées
    > php artisan config:cache : !! générer le cache de configuration, après avoir modifié `.env` ou `config/`

- **Important !**
    > Pour changer le style de la paginnation on vas dans `app\Providers\AppServiceProvider` - `boot` - `Paginator::useBootstrapFive()`
    > Pour désactiver le prefix `data` dans la réponse de l'api ressource - `app\Providers\AppServiceProvider` - `boot` - `JsonResource::withoutWrapping()`
    > Pour désactiver le `csrf` token pour une route `bootstrap/app.php`
    > On n'a des helpers comme `Str` qui permet de manipuler une chaîne de caractère et autres
    > Dans `MAIL_MAILER` on peut utiliser `sendmail` de notre hebergeur
    - - 
    > Le système de `protected $casts` dans nos models permet automatiquement convertir une variable lors de sa récupération ou lors de sa définition, si on veut que le mot de passe encoder lorsqu'on le définie et qu'il soit éffacé lorsqu'on le récupère `User` - `password` - `HomeController`
    > Les routes `api` et `web` n'utilisent pas le même système d'authentification, dans la configuration `config/auth.php` - `guards` on voit que pour `web` il utilise les `session` et pour `api` il utilise les `token` par défaut qui est stocké dans la table `users` qui permet d'authentifier l'utilisateur
    > Par défaut quand on renvoi un tableau dans laravel il le convertit en `json` mais pas forçement pour les objets car il ne saura pas comment `serializer` les choses donc il faudra passer par les class de type `Ressource` et on peut utiliser le système de `formrequest` pour les api, s'il y'a une erreur il le `serialize` si on a une en tête json
    > On peut créer un fichier de configuration dans `config/` comme `glide.php` et pour le récupérer on utilise la fonction `config('glide.key')`

- **Extension eloquent-eager-limit** - Permet d'utiliser les fonctions de fénêtrage de notre système de base de données directement avec Eloquent
- **IDE Helper** - Les extensions pour bien travailler avec laravel
    > laravel ide helper - composer require --dev barryvdh/laravel-ide-helper - Permet d'avoir une meilleur autocomplétion, autoconfigurer. Nous donne accès à des commandes
        > Pour ne pas l'activer tous le temps - `AppServiceProvider` - `register`
        > php artisan ide-helper:models -M : Permet d'avoir de l'autocomplétion au niveau de nos models, `-M` va modifier nos models avec en plus la correspondance avec le fichier créer, génère toutes les documentations en lien avce les models
            > Est ce qu'on écrasé les fichiers ou avoir un fichier séparer [no] - Est ce qu'on veut écicre dans les models
                > Ecrire des annotations au niveau des models
        > php artisan ide-helper:generate : Permet de générer un document pour avoir une meilleure compréhension des facades
        > php artisan ide-helper:meta : Sert à phpstorm
    > laravel-debugbar - Barre de debug pour inspecter notre code, autoconfigurer
    > laravel idea pour Phpstorm - Payant - Autocomplétion ..

**Controller**
- php artisan make:controller BlogController : Permet de créer un controller, `-r` pour préremplir comme une ressource

**Validator**
- php artisan make:request BlogFilterRequest : Pour définir les règles de validations en dehors du controller ou utiliser la class `Validator` dans le controller

**Blade** - Moteur de templates
- Permet aussi de créer des composants blade
    > php artisan make:component Alert : Pour créer un composant blade `app/View/Components` - `ressources/views/components`, pour l'utiliser on met dans notre vue `<x-alert></x-alert>`
    > php artisan make:component Input --view : Un composant n'est pas néccéssairement lié a une class, on peut juste créer une vue *ex: on pourrait avoir un composant x-properties-recent qui va nous donner les proriétés récents*

**Seed - Factory** - Pour remplir la base de données avec des données de tests `database/seeders` - `database/factories`
- php artisan db:seed : Pour remplir la base de données en rajoutant, `--class=` permet d'indiquer le seeder qu'on veut utiliser, par défaut `DatabaseSeeder`
- php artisan make:seed UserTableSeeder : Pour créer un seeder `database/seeders`
- php artisan migrate:fresh --seed : Pour réfaire la migration de 0 et `--seed` va remplir la base de données
- php artisan make:factory PropertyFactory : Pour créer un factory et va servir à remplir les seeders
- Pour changer la locale de `faker` dans `config/app.php` Ou `APP_FAKER_LOCALE` on met `fr_FR`

**ORM Eloquent** - Pour intéragir avec la base de données
- La configuration `config/database.php` et `.env`
- php artisan make:migration CreatePostTable : Pour créer une migration pour notre base de données dans `database/migrations` et enuiste renseigné les champs de notre table, `--create=comments` crée une table comments
- php artisan make:model Post -m : Pour créer un model dans `app\Models\Post.php`, `-m` si on veut la créer en même temps que les migrations, `-f` crée une factory, `-c` crée un contrôleur, `-a` pour ajouter tous ce qu'il y'a autour comme le model,controller,ressource,form request..
- php artisan migrate : Pour migrer
    > php artisan migrate:rollback : Pour revenir en arrière
    > php artisan migrate:reset : Annuler la dernière série de migrations
    > php artisan migrate:refresh --seed : Pour rejouer les migrations et seeders
- Par défaut il utilise un système de `timestamp` pour créer les champs `createdAt` et `updatedAt` - Lorsqu'on fais une migrations et qu'elle échoue, tous ce qui a été fait précédement est persisté, donc si on veut refaire il faudra aller dans la base de données et éffacer la table concernée
- Pour utiliser `sqlite`, laravel a besoin des `extension=pdo_sqlite` et `extension=sqlite3` ensuite dans le `.env` lui indiquer le fichier sqlite dans `DB_DATABASE` situé dans `database/database.sqlite` sinon le créer
- Les relations dans `Eloquent`
    > Dans une migration `categories` - `Schema::table('posts')` - `$table->foreignIdfor(Category::class)` une categorie peut avoir plusieurs articles et un article peut avoir une seule categorie
    > Dans le model `Post` - function `category` - `belongsTo(Category::class)` l'article va avoir une catégorie
        > Pour le récupérer `$post->category`
    > Dans le model `Category` - function `posts` - `hasMany(Post::class)` La categorie va avoir plusiseurs articles
        > Pour le récupérer `$categorie->posts`

- **Eloquent - Accesseurs et Mutateurs** - Les `scope` permettent de réutiliser des éléments dans les `Querybuilder` et d'éviter le repétition `Property` - `scope..`, une fois que ce scope est crée on peut l'utiliser comme simple méthode au niveau du `Querybuilder`, les globales scopes vont s'appliquer globalement à notre requête
    > `ScopeDeleted` - Permet de ne pas supprimer directement un enregistrement mais de sauvegarder la date de suppression en base de données pour pouvoir garder les informations lorsqu'on voudra revenir la dessus - Trait `use SoftDeletes` dans un model pour l'utiliser, a besoin du champ `deleted_at` - `php artisan make:migration AddDeletedAtToProperties` - Ensuite on migre et après ça lors de la suppression `delete()` il ne sera pas supprimé dans la base de données mais il ne sera plus dans notre vue grâce au scope globale
        > Voir les enregistrement qui sont dans la poubelle, on utilise `->withTrashed()`
        > Supprimer directement un enregistrement, on utilise `forceDelete()`
        > Restaurer, on utilise `restore()`

- **Eager-limit** - Permet d'utiliser les fonctions de fenêtrage de notre système de base de données directement avec eloquent pour ajouter une limite au moment de récupérer les articles
    > composer require staudenmeir/eloquent-eager-limit:"^1.0"

**API Ressource** - Permet choisir ce qu'on expose du model
- php artisan make:resource PropertyResource : Pour créer une ressource d'api pour les biens `app/Http/Resources`
- php artisan make:resource PropertyCollection : Un second type de ressource qui permet de spécifier comment on vas envoyer une collection d'objet, si on mais le suffix `Collection` il va le créer sous forme de collection sinon `--collection`
    > Pour désactiver le préfix `data:[]` de l'api on peut le faire dans `AppServiceProvider - JsonResource::withoutWrapping()` si on ne le fais pas manuellement dans avec `$wrap` dans la resource, mais si on utilise une pagination il ne vas pas l'enlever
- L'authentification est `stateless` par défaut

**Service Provider** - Permet d'enregistrer un service et de faire correspondre à une class ou un nom une instance `Weather` - `AppServiceProvider - register` - `HomeController`
- On peut l'instancié partout ou on veut, même dans les composants grâce au système d'injection de dépendance
    > Les facades permettent un accès plus rapide à différente service
- Pour créer un `provider` on le fais dans `app/Providers` et on l'enregistre dans `bootstrap/providers.php`

**Auth User** - Dans `AuthController`

- **Laravel Breeze** - Un système d'authentification préconçu à utiliser en début de projet car il modifie le fichier `web.php`, les assets et créer `ressources/views/auth` - `ressources/views/components` - `app/Http/Controllers/Auth`
    > composer require laravel/breeze --dev
        > php artisan breeze:install blade : Pour le mettre en place, on peut utiliser celui de `vue`, `react` ou `inertia`
        > On aura les routes `/register` - `/login` - `/forgot-password` - `/reset-password`
    > Pour activer le vérification d'email, on implements `MustVerifyEmail` dans `User` et on utilise le middleware `verified` qui vérifie si l'utilisateur est vérifié

- **Jetstream** `jetstream.laravel.com` - !! mais rajoute plus de choses comme le 2FA
    > composer require laravel/jetstream

**Gates - Policies** - `Gates` permet de définir une permission et de definir la condition associée
- php artisan make:policy PropertyPolicy : Pour créer un plolicy, `--model=Property` pour aider le framework `app/Policies`
    > Une fois le policy crée elle est attaché à un model dans `AuthServiceProvider`, mais il est fais automatiquement dans laravel 12
    > Les permissions et policies sont forcement rattaché à un model mais dans le cas `viewAny` il n'a pas de model, donc pour l'utiliser `PropertyController` - `edit`
- Pour un système avancé utilisé `spatie/laravel-permission`
    > middlewares `auth`, `verified`, `throttle` limite brute force

**Middleware**
- php artisan make:middleware CheckAdmin : Pour créer un middleware `app/Http/Middleware`
    > On l'enregiste le middleware dans `bootstrap/app.php`
        > `append` - `prepend` pour ajouter à la pile globale
        > `alias` pour créer des alias route middleware
        > `priority` pour forcer un ordre d'exécution précis
        > `web` - `api` - `appendToGroup` pour ajouter dans des groupes spécifiques
- Pour l'utiliser au niveau des routes on utilise la méthode `->middleware()`
    > `->middleware('auth')` pour rediriger l'utilisateur s'il n'est pas connecté
    >  `guest` pour rediriger l'utilisateur s'il est connecté

**Mailer** - Permet d'envoyer des emails
- php artisan make:mail PropertyContactMail : Pour créer un service d'envoi d'email `app/Mail` - `PropertyController` - `contact`
    > On peut envoyer un mail au format `text` et `html`, aussi laravel nous permet d'envoyer des mail au format html en utilisant du `markdown`- `php .. --markdown=emails.property.contact` `=..` dossier dans lequel sera le fichier markdown
- `mailhog` realease - Un serveur local pour reçevoir des emails

**Notification** - Permet d'envoyer une notification lorsque certaines opérations vont être éffectuée sur le site et peut être envoyer sur plusieurs canaux
- php artisan make:notification ContactRequestNotification : Permet de créer une notification `app/Notifications` - `PropertyController` - `contact`
    > Pour l'envoyer dans le fil d'attente `async` on implements `Queueable`
    > Pour utiliser le canal `database`, il nous faut des tables spéciales
        > php artisan notifications:table - php artisan migrate

**Evènement**
- php artisan make:event ContactRequestEvent : Permet de créer un émetteur d'évènement `app/Events`
- php artisan make:listener ContactListener --event=ContactRequestEvent : Permet d'écouter un évènement et de rajouter un traitement `app/Listeners`
    > Pour cabler l'évènement `EventServiceProvider` mais automatique depuis laravel 12
- Les évènements sont lancé de manière `sync`, donc pour y remédier on peut implémenter `ShouldQueue` qui permet de le mettre en fil d'attente ce qui va permettre de ne pas remplir l'exécution de notre page
    > Configuration de fil d'attente - `QUEUE_CONNECTION=sync`

- **Subscriber** - Permet de s'abonner à plusieurs évènements, il n'y a pas de commande, donc on a créer dans `app/Listeners/ContactEventSubscriber` et on l'enregiste dans `AppServiceProvider - boot`

**Fil d'attente - `async`** - Permet d'exécuter les opérations lourdes en tâche de fond
- php artisan queue:table : Pour créer les tables pour la fil d'attente ensuite `php artisan migrate`
- Configuration `app/queue.php`
    > `default` : Le type de connexion qu'on vas utiliser, aussi `QUEUE_CONNECTION`
    > Pour que les éléments soit prise en compte il faut les tables dans la base de données
- Pour l'utiliser on peut le faire avec le système de `notification` - `listener` - `mailable`, il faut implémenter `ShouldQueue` qui va permettre de spécifier que notre élément sera traité en fil d'attente
    > Quand on vas soumettre notre demande de contact il seront dans la table `jobs`, pour les traités
        > php artisan queue:work -v : Permet de lancer le serveur de fil d'attente, `-v` pour plus d'infos
            > `--tries=3` Dans le cas ou ça renvoi une erreur on peut lui spécifier le faire le traitement un nombre de fois, alors il déclarera la commande comme failed
        > php artisan queue:listen : Permet de lancer le serveur et le rafraîchir en cas de mofication du code par rapport au work

    > En cas d'échec notre tâche sera déplacer dans la table `failed_jobs`
        > php artisan queue:failed : Montre les tâches qui ont échoués avec un id
        > php artisan queue:retry 1 : Réexécuter la tâche, ensuite `php artisan queue:work` il va redétecter la tâche et la traitée, `1` id de la tâche ou `all` pour tous
        > php artisan queue:forget 1 : Va oublier la tâche 1 qui a échoué
        > php artisan queue:flush : Supprime toutes les tâches qui ont échouées

- Pour mettre en production, voir la doc `supervisor` - On peut utiliser d'autre système comme `Redis` - `Amazon SQS`, mais par defaut on utilise `database`

- Si on veut traité une tâche arbitrère de manière `async` avec ce système de fil d'attente, on vas utiliser les jobs
    - php artisan make:job DemoJob : Créer un job, permet de traiter une tâche séparement `app/Jobs`
        > Pour lancer cette tâche on peut le depuis le controller ici j'ai utiliser `PropertyController - show`
        > On peut lui donner un delai, dans le cas des délai, on s'imagine si on met un délai important et qu'on veut exécuter une tâche plusieurs jours dans le futur, ce qui pourrait ce passé est que le bien soit supprimé entre temps ce qui va poser une erreur, donc pour y remédier on peut rajouter au niveau de notre job une propriété sépcial qui va indiquer que notre tâche doit être automatiquement supprimée si le model est supprimé `public $deleteWhenMissingModels` - voir la doc

- Si on a des tâche qu'on veut exécuter en tâche de fond, ça peut être peut éfficace de serializer le model, si le model grandi on vas avoir beaucoup de choses à sauvegarder dans la base de données, ça peut être pertinant de sauvegarder que l'id du bien
- Si dans notre controller un job qui est envoyé, on peut s'imaginer que dans le controller on n'est en train de faire plusieurs opérations au sein d'une même transation sql, le problème est que notre job vas être dans la tâche et cette va peut être exécuter avant que cette transation soit confirmer, du coup on pourrait travailler avec des données qui ne sont pas correct, pour y remédier, dans `queue.php` - `connections` - `database` - `after_commit=true`, dans ce cas les tâche seront envoyé que lorsque les transations sql seront finis, par contre ça ralenti un peu le traitement des tâche
- On peut utiliser plusieurs fil d'attente dans le cas ou on n'a une priorité ou plusieurs serveurs de fil d'attente
    > php artisan queue:work --queue=image : Permet d'utiliser une queu différente
        > --queue=image,default : Pour en traité plusieurs sous ordre de prioriété

- L'inconvenient est que ce processus reste en tâche de fond, donc si on n'a des choses qui reste en mémoire et qu'on oublie de détruire, cela pourraît saturé notre fil d'attente ou planter notre système, le second problème est que si elle est lancé elle utilse l'état de notre code, donc si on a un nouvel état il utilisera toujours l'état de l'ancien, donc il faudra redémarer la fil
- php artisan queue:restart : Permet de couper toutes les fil d'attente actuelle et redémarre

**CORS** - Le partage de ressources entre origines
- php artisan config:publish cors : Va permettre à laravel répondre automatiquement aux requêtes http `cors` avec le middleware `HandleCors` inclus par défaut dans la pile de middlewares globale
- Configuration `config/cors.php`

**Internationalisation | Traduction**
- `__('key.post')` dans la vue et on crée `lang/` à la racine, le nom du fichier de traduction doit être la première partie de notre cléf, pour la configuration `config/app.php` - `locale`
- php artisan lang:publish : Permet de publier les différents fichiers de traductions
    > Pour les mettre en français on peut le faire manuellement mais on peut aussi utiliser la librairie `laravel-lang.com` utilise l'extention `bcmath` mais on peut ignorer les préréquis en local
        > composer require laravel-lang/common --dev --ignore-platform-reqs
            > php artisan lang:add fr : Permet de rajouter une langue
            > php artisan lang:update : Permet de mettre à jour les langues
- Pour traduire le nom des champs lors de la validation `lang/validation.php` - `attributes` => `firstname` => `Nom`, on peut le faire via l'url `/{locale}`, voir la doc

**.env** - L'environnement
- La bonne pratique est de versionné `.env.example` et en production `cp .env.example .env` ensuite remplir
- php artisan down : Permet de mettre l'application hors ligne pendant le déploiement
- php artisan up : Pour remettre l'application en ligne

- Le mode `local`
    > APP_ENV=local, APP_DEBUG=true, APP_URL=h..localhost:8000
    > php artisan config:clear
    > php artisan cache:clear
    > php artisan route:clear
    > php artisan view:clear : Permet de néttoyer le cache
    > php artisan config:cache : Permet de recharger la configuration, on peut aussi l'éviter si on veut que laravel relise automatiquement le .env à chaque changement

- Le mode `production`
    > APP_ENV=production, APP_DEBUG=false, APP_URL=https.., activer `opcache`
    > php artisan config:clear
    > php artisan cache:clear
    > php artisan route:clear
    > php artisan view:clear
    > php artisan config:cache
    > php artisan route:cache
    > php artisan view:cache : Permet de mettre en cache la configuration, les routes et les vues pour accélérer laravel
    > php artisan key:generate : Permet de générer le `.env` automatiquement lorsqu'on deploy pour la première fois
    > php artisan cache:clear : Permet de nettoyer le cache
    > composer install --optimize-autoloader --no-dev
    > php artisan optimize : Pour optimiser l’application, va compiler et mettre en cache la configuration, les routes et les vues pour de meilleures performances

**Tests**
- ./vendor/bin/phpunit | php artisan test : Pour lancer les tests, `tests/` pour un seule test
    > Configuration `phpunit.xml` et `.env` DB_CONNECTION,DB_DATABASE
        > Dans le cas des tests avec `mysql` mieux vaut le faire avec une base de données mémoire
- php artisan make:test PostTest : Permet de créer un fichier de test, dans le cas de `sqlite` on peut utiliser le trait `RefreshDatabase`
    > tests/
        > Feature : Test fonctionnel
        > Unit : Test unitaire
- Le trait `DatabaseTransactions` permet d'éffectuer chaque test dans une transaction, à la fin de chaque fonction la transaction va être éffacée, les données ne seront pas persisté en base de données, le trait `DatabaseMigrations` permet de préparer la base de données pour nos tests

**Command**
- php artisan make:command BackupDatabase
- php artisan db:backup : Pour l'utiliser
- 0 2 * * * cd /chemin/projet && php artisan db:backup : Pour automaiser avec un cron


## Starter Kit

**Inertia** `inertiajs.com` - Un protocole qui permet de créer des `SPA` sans avoir besoin d'une api, utile pour du dashbord car il fait du rendu côté client `CSR` et la particularité est que dans le code source de notre page on aurra une `div` avec un attribut `data-page` qui contient le composant qu'on souhaite chargé ensuite les propriétés envoyés à ce composant, c'est le backend envoie des informations au frontend
- composer require inertiajs/inertia-laravel : Pour installer `inertia` côté backend, doc
    > Par défaut, l’adaptateur d'inertia considère qu'on a un template de base qui s’appelle `app.blade.php`, pour modifier on a la méthode `Inertia::setRootView()`
    > Pour configurer le template de base qui sera chargé lors de la première visite sur notre application on doit inclure les directives `@inertia` qui sert à créer un élément <div> avec l'identifiant `app` et pour le modifier on peut le faire dans son constructeur `..ia('id')` et `@inertiaHead`
- On doit ensuite configurer le `middleware` inertia qui permet de détecter le type de page et en fonction de quoi rend la div ou autre et on pourra créer des pages `inertia` et les affichés via des réponses
    > php artisan inertia:middleware : Va publier un `HandleInertiaRequests`
        > Une fois publié on l'ajoute au groupe `web` de middlewares dans `bootstrap/app.php`
- Pour utiliser `inertia` côté client, dans notre `js` on charge `inertia` ainsi que composant qui correspond côté frontend avec `inertiajs` suivi de l'adapteur qu'on utilise - `main.jsx`
    > npm i @inertiajs/react : Pour `react`
    > npm i @inertiajs/vue3 : Pour `vue`
- L'utilisation dans `HomeController` - `inertia`,`demo`, une autre dans `BlogController` - `inertia`,`inertiashow`,`contact`
- Pour le rendu côté serveur `SSR`, doc

**Small starter kit** - Un bloc de code déjà fais qui permet d'aller plus vite
- `trashed` permet d'avoir un système de corbielle


## Products

**Laravel Passport** - Un outil qui permet de mettre en place un système d'authentification `OAuth2.0` pour permettre aux utilisateurs de pouvoir créer et utiliser l'api de notre application
- php artisan install:api --passport
    > Après l'installation on ajoute des traits et interface à notre model `User`, dans `config/auth.php` on ajoute le driver `passport` qui indique à notre application d'utiliser le `TokenGuard` de passport lors de l'authentification des requêtes api entrantes - doc
    > Par défaut va crée une route `/user` qui permet de récupérer les informations utilisateurs dans `api.php` et pour y accéder il faut se connecté en utilisant la partie `auth:api`
    > Va crée les tables suivantes
        > `oauth_access_tokens` pour stocker les tokens d'accès
        > `oauth_auth_codes` pour stocker les codes d'authentifications
        > `oauth_clients` les clients qui vont être crées, quand on utilisera notre api il faudra d'abord crée un client ensuite utilisé ce client pour récupérer les tokens d'accès des utilisateurs
        > `oauth_device_codes` ??
        > `oauth_refresh_tokens` permet de réobtenir des tokens d'accès
    > Va générer des clés privées et publiques pour pouvoir générer les tokens `jwt` dans `storage/oauth-`, ces fichiers ne sont pas versionnés pour ne pas que tous le monde est accès à nos clés donc il faudra sur le serveur de production lancé la commande `php artisan passport:keys` pour générer les clés
        > `oauth-private.key` va servir à générer les tokens
        > `oauth-public.key` permet de vérifier leur validitée, donc si on utilise plusieurs serveurs c'est cette clé qu'on doit partager
    > Va générer un token `personal_access` dans la table `oauth_clients` qui permet de se connecté directement à l'api sans passé par la partie authorisation, on peut avoir aussi le `password_grant` qui permet d'avoir un `refresh` et un `acces_token` en utilisant le login et le mot de passe ce qui utile dans une application mobile
    > Va crée toutes les routes qui vont permettre de gérer l'autorisation `php artisan route:list`
        > `oauth/authorize`* permettent aux utilisateurs de lancé l'autorisation
        > `oauth/token` pour avoir un access et un refresh token
        > `oauth/token/refresh` pour rerécupérer les tokens
        > `oauth/device/authorize`* une api qui permet de gérer les clients, permet aux utilisateurs de pouvoir créer de nouveaux clients et des tokens personnel, on peut utiliser ces url pour générer notre interface pour permettre aux utilisateurs de créer des tokens
    > Depuis laravel 7 passport ne génère plus automatiquement les vues d’authentification pour l'api
- Le fonctionnement est que par défaut `passport` émet des jetons d'accès à longue durée de vie qui expirent au bout d'un an, pour configurer `AppServiceProvider` - `boot`
- Les colonnes `expires_at` des tables `oauth..` sont en lecture seule et servent uniquement à l'affichage, lors de l'émission de jetons `passport` stocke les informations d'expiration dans les jetons signés et chiffrés pour invalider un jeton, il faut le révoquer
- Pour utiliser `OAuth2.0` via des codes d'autorisation on doit indiquer à passport comment afficher la vue d'autorisation `AppServiceProvider` - `boot`, passport va définir la route `/oauth/authorize` qui renvoie cette vue, notre modèle `auth.oauth.authorize` doit inclure un formulaire effectuant une requête `POST` vers la route `passport.authorizations.approve` pour approuver l'autorisation, et un formulaire effectuant une requête `DELETE` vers `passport.authorizations.deny` pour refuser l'autorisation
- Pour pouvoir utiliser notre api il faut d'abord crée un client pour ça on a besoin d'une interaction avec l'api, les développeurs devront créer leur application auprès de la nôtre en créant un `client` ce qui consiste à fournir le nom de leur application et une `uri` vers laquelle notre application pourra rediriger les utilisateurs une fois leur demande d'autorisation approuvée `HomeController` - `passport`
    > On peut créer un client en ligne de commande `php artisan passport:client` pour tester, va nous fournir un `Client_id` et un `Client_secret`
        > Pour autoriser plusieurs `uri` de redirection pour notre client, on peut les spécifier sous forme de liste séparée par des `,`
    > Vu que les utilisateurs ne pourront pas utiliser la ligne de commande, on peut utiliser la méthode `createAuthorizationCodeGrantClient` du `ClientRepository` pour enregistrer un client pour un utilisateur donné
- Une fois le client créé, les développeurs peuvent utiliser son `Client_id` et `Client_secret` pour demander un code d'autorisation et un jeton d'accès à notre application, l'application consommatrice doit d'abord effectuer une requête de redirection vers la route `GET: /oauth/authorize` de notre application en lui envoyant des paramètres et on sera redirigé vers notre application pour autoriser l'accès à notre compte `HomeController` - `redirect`
    > `client_id` l'id du client
    > `redirect_uri` l'url de redirection
    > `response_type` à `code` pour avoir un code d'authorisation
    > `prompt` peut être utilisé pour spécifier le comportement d'authentification de l'application passport lors de la réception de demande d'autorisation
        > `none` passport va renvoyer une erreur d'authentification si l'utilisateur n'est pas déjà authentifié auprès de l'application passport
        > `consent` !! affichera l'écran d'approbation d'autorisation, même si toutes les autorisations ont déjà été accordées à l'application utilisatrice
        > `login` !! va inviter l'utilisateur à se reconnecter même s'il dispose déjà d'une session
        > Si n'est pas défini l'utilisateur sera invité à s'authentifier uniquement s'il n'a pas préalablement autorisé l'accès à l'application consommatrice pour les étendues demandées
- Ensuite on sera redirigé vers l'url de redirection et on vas avoir un code d'accès qui permettra d'obtenir un `token_refresh` et un `access_token`
- Pour essayer ce code d'accès on vas communiquer directement avec l'api `POST: /oauth/token` avec des paramètres dans différents format ici `json`, en retour on obient un `access_token` qui permettra de faire les prochaines appels à l'api, on peut voir le contenu du token `jwt.io` et un `refresh_token`, pour faire un appel on n'a un endpoint `/api/user` dans `insomnia` et on lui envoi un `Bearer token` pour avoir les informations de l'utilisateur qui a actuellement accepter mon application
    > `grant_type` à `authorization_code` pour obtenir un code d'authorisation
    > `client_id`
    > `client_secret`
    > `redirect_uri`
    > `code` le code obtenu dans la partie `authorize` lors de la redirection
- On peut utiliser le système de `password` avec `POST: /oauth/token` mais ce client ne peut créer que depuis une ligne de commade ou à partir de la base de données
    > `grant_type` à `password` pour obtenir un code d'authorisation
    > `client_id`
    > `client_secret`
    > `username`
    > `password`
- On a aussi le `Personal Accès Tokens` qui permet à un utilisateur de récupérer les informations de son compte sans passé par le processus d'autorisation
- On peut utiliser les `scopes` qui sont des niveau permission que les utilisateurs peuvent accepter `AppServiceProvider` - `boot` - `->tokensCan()`, on a aussi crée des routes `api.php`, doc
- Si on ne veut pas que n'importe qui puisse créer des clients pour utiliser notre api mais que moi qui peut créer des clients pour avoir le contrôle sur qui accède à mon api, on peut supprimer les routes `/oauth/clients`

**Laravel Echo** - Permet d'émettre des évènements en temps réel aux utilisateurs avec `echo` et un serveur de `websocket`
- Par défaut, laravel inclus 3 pilotes de diffusion côté serveur dont `reverb` - `ably` - `pusher` qui est un service qui gère tous, on lui envoi des messages et il se charge de les distribués ainsi qu’un `log` pour le développement et le débogage local, un `null` qui permet de désactiver la diffusion pendant les tests, au par avant on pouvait utiliser `redis` qui va faire la colle entre notre serveur websocket et notre application laravel
- php artisan install:broadcasting : Pour activer la diffusion
    > Va nous demander quel service de diffusion d'événements on veut utiliser et crée le fichier de configuration `config/broadcasting.php` ainsi que `routes/channels.php` dans lequel on peut enregistrer les routes d'autorisation de diffusion et les fonctions de rappel de notre application

- Websocket côte serveur
    > La 2ème étape est d'avoir un serveur de websocket pour écouter `pusher` ou `reverb` ou `ably` et républier sur les canaux, au par avant on utilisait la libraire `laravel-echo-server` qui permet de mettre en place un serveur de websocket compatible avec laravel mais aujourd'hui on n'a `reverb`..
        > On n'a créer un évènement `PostCreatedEvent` qui a un trait `InteractsWithSockets` et une méthode `broadcastOn()` qui lorsqu'on va choisir d'émettre notre évènement on vas pouvoir envoyer sur des `canaux`, lorsque l'utilisateur va ouvrir notre page web on vas pouvoir l'abonné à un ensemble de canaux et quand un évènement va être publié dans un ces canal automatiquement il reçevra une alerte, pour indiquer à laravel que si cet évènement est émis il doit être brodcasté au serveur de websocket il faut qu'il implémente `ShouldBroadcast`, on l'a utilisé dans `HomeController` - `echo`
            > Dans le cas du `log` après avoir émis l'évènement il sera dans le fichier `storage/logs/laravel.log` à l'intérieur on aura un message *Broadcasting [App\Events\PostCreatedEvent] on channels [chan-demo] with payload* l'évènement à été brodcasté sur le canal avec le payload, c'est le comportement par défaut or nous veut l'émettre et qu'il soit reçu par l'utilisateur pour ça on doit changer le `driver` en utilisant `pusher` ou `reverb` ou `ably` au par avant `redis` qui est un système de base de données en mémoire avec la possibilité de gérer un système de publication et de subscription dans `.env` - `BROADCAST_CONNECTION`
                > redis-cli monitor : Pour observer ce qui se passe dans redis
            > !! `reverb` configuration dans doc
                > php artisan install:broadcasting --reverb : Pour commencer à utiliser la diffusion d'événements de laravel avec reverb et va modifié le fichier `.env` avec les variables `REVERB..`
                > php artisan reverb:start : Pour démarrer le serveur reverb, par défaut va démarré à l'adresse `0.0.0.0:8080` pour le rendre accessible depuis toutes les interfaces réseau, `--hostet` - `--port` pour spécifier un hôte ou un port ou le faire avec les variables d'env `REVERB_HOST` et `REVERB_PORT`
                    > php artisan reverb:start --host=127.0.0.1 --port=9000
            > !! `pusher` configuration dans doc
                > php artisan install:broadcasting --pusher : On met `BROADCAST_CONNECTION=pusher` et le fichier `.env` pour les variables `PUSHER..`

- Websocket côté client
    > La dernière étape est qu'il faut que le client en js s'abonne à notre serveur de websocket, on a la libraire `laravel-echo` qui permet de communiquer avec le serveur de websocket `app.js`
        > npm install --save-dev laravel-echo pusher-js : Pour configurer manuellement Laravel Echo pour le frontend de votre application, commencez par installer le pusher-jspackage car Reverb utilise le protocole Pusher pour les abonnements, les canaux et les messages WebSocket :

- Pour qu'un évènement soit reçu que par une seule personne on peut utiliser les `private channels`
- On peut utiliser ce système de `channel` pour faire un système de présence
- On peut utiliser le système de `notification` de laravel avec notre système de websocket, dans la méthode `via` de la notification on met `broadcast`, doc

**Laravel Horizon** - Permet de mettre en place un tableau de bord pour la gestion des fil d'attente en utilisant `redis`
- La variable `QUEUE_CONNECTION` permet d'indiquer la connexion pour la gestion des fil d'attente, on a crée un job `ProcessImage` pour le traitement ensuite dans `HomeController` - `image`
- Pour utiliser `redis` on doit installer le package `predis/predis` ou l'extension `phpredis` ensuite dans `QUEUE_CO..=redis`
    > redis-cli monitor : Pour observer ce qui se passe dans redis
- Pour utiliser `Horizon` plutôt qu'un `queue:work`
    > composer require laravel/horizon
        > php artisan horizon:install : Va publier les fichiers `config/horizon.php` et `HorizonServiceProvider`
    > Configuration `config/horizon.php`
        > `use` la connexion à utilisé
        > `prefix` préfixe pour tous ce qui est lié à horizon, le changer si on a plusieurs sites
        > `waits` le temps qui détermine à quel moment une tâche est considéré comme lente
        > `trim` le temps pour concerver les données avant de les éffacés
            > `failed` le temps de conservation des jobs échoués
        > `environments` l'environement
            > `production` pour la production
            > `local` pour le local
        > `defaults`
            > `queue` le type de fil d'attente, par défaut on envoi tous sur default
            > `balance` permet de traitré les fil d'attente en balancant les process utile si on gère plusieurs fil d'attente
    > On aura accès a une route `/horizon` et d'autres routes
        > Dans la partie `Monitoring` on peut voir et analysé les tags
        > !! `Metrics` on peut voir les métrics conçernant les différents fil d'attente ou jobs
        > !! `Recent Jobs` pour voir les jobs récents
        > !! `Failed Jobs` pour voir les jobs qui ont échoués
    > Pour lancer les tâches
        > php artisan horizon : Va lancé un processus qui va tourné en tâche de fond qui va traité la fil d'attente
    > Pour sécurisé le tableau de bord `HorizonServiceProvider` - `gate`
- Si on modifie notre `job` il faut redémarrer `horizon`, pour gérer le lancement du serveur en production on a `supervisor`
- Ne fonctionne pas sur `Windows` car il ne gère pas les extensions php `ext-pcntl` et `ext-posix` les signaux `unix`, ces extensions sont inclus dans `php-cli` et ne fonctionne qu'en ligne de commande
    > Sol 1 : On utilise `wsl` de `Windows` et à besoin de quelque extensions
        > sudo apt install php8.3-cli redis-server
            > sudo apt install php8.3-xml php8.3-dom php8.3-bcmath php8.3-curl php8.3-zip php8.3-mbstring php8.3-mysql unzip : `p7zip-full` plutôt que `unzip` pour de grosses archives et une compatibilité maximale
    > Sol 2 : !! `docker`

**Homestead** - Un environnement de developpement pour application php crée par laravel
- Pour l'installer on a besoin de **Vagrant** et un outil pour faire fonctionner une machine virtuel **VirtualBox**
    > vagrant --version : Pour voir la version de vagrant installé
- On crée la machine virtuel en utilisant la configuration de homestead
    > Télécharger `homestead` avec git à partir de la documentation ou le faire directement en le plaçant dans notre dossier utilisateur
        > On verra à l'intérieur du dossier on a un fichier `init.sh` qui permet d'initialiser la configuration, un fichier `Vagrantfile` qui permet d'initialiser notre machine virtuel
            > On se rend dans le dossier `homestead/` on tape `./init.bat` dans le terminal et cela va copier des fichiers dans le dossier `homestead/`, à l'intérieur on a `Homestead.yaml` qui va contenir des config, après avoir configuré notre machine on vas pouvoir la lancé, avant ça il faut générer notre cléf `ssh` pour ça on peut aussi utilisé `Git bash` et on se rend dans le dossier `homestead/` avec le terminal, on génère une cléf `rsa` - `ssh-keygen -t rsa`
    > On peut initialiser la machine en tapant `vagrant up` dans `homestead/`, va récupérer la box que l'on a crée précédement, créer et monte les cartes réseaux normalement ...
        > vagrant destroy : Pour détruire la machine virtuel
        > vagrant halt : Pour arrêter homestead
    > La machine sera lancer et si on regarde dans virtualBox on la verra, on peut acceder au serveur dépuis notre machine en tapant l'ip qu'on a configurer dans `Homestead.yaml`, par défaut si le dossier est vide on verra un message `no input file`
    > On peut se connecter à `ssh` sur notre machine virtuel, il y'a un raccourci `vagrant ssh` depuis le dossier `homestead/` et on aura accès à notre dossier `/home/vagrant/code` sur notre machine qui est syncornisé avec notre dossier `Web\local.dev`, on pourra ensuite créer nos sites
    > Pour que quand on tape `local.dev` dans l'url ça pointe vers le dossier `/home/vagrant/code/local.dev/public` de notre machine virtuel, il faut modifier le fichier `C:\Windows\System32\drivers\etc\hosts` de notre machine et ajouter `192.168.56.56 local.dev`
- On peut ajouter d'autres sites, mais après l'ajout il faut recharger dans `homestead/` on tape `vagrant reload --provision` va éteindre la machine et la reconfiguré
    > Par défaut `apt` refuse qu'un dépôt externe change son `Label` *champ de description dans le fichier `InRelease`* pour éviter une possible attaque, donc pour forcer l’acceptation du nouveau label en tapant dans la VM
        > sudo apt-get update --allow-releaseinfo-change
    > Les types de sites `apache`, `apache-proxy`, `apigility`, `expressive`, `laravel`, `proxy(pour nginx)`, `silverstripe`, `statamic`, `symfony2`, `symfony4`, `zf`
    > On peut spécifier la versions php des sites `php: "8.2"`, dans la VM on peut utiliser l'une des versions via la cli `php7.2 artisan list`
- Le login et mot de passe de la machine virtuel homestead est `vagrant`
- Par défaut il mappe certains ports, donc si on essai d'acceder à `127.0.0.1:2222` il essayera d'acceder à ma machine virtuel via ssh, `127.0.0.1:8000` il accède au serveur et prend la première configuration qui se trouve au niveau des sites .., pour ne pas avoir a être dans le dossier `homestead/` avec le terminal, on peut créer un raccourci avec une fonction qu'on doit mettre dans fichier `.bash_profile` de notre dossier personel, Doc ensuite si on tape le nom de la fonction dans notre terminal on accedera au dossier `homestead/`
    > function homestead() { (cd ~/homestead && vagrant $*) }
- Dans le cas de **Symfony** dans la partie `sites` de `Homestead.yaml` on doit lui rajouter un `type: symfony` pour qu'il adapte la configuration

**Laravel Sail** - Une alternative moderne de `Homestead` mais utilise `Docker`


## Packages

**Laravel Data** `spatie.be` : Un package qui permet de créer des objets php complexe à partir de différente type de données
- composer require spatie/laravel-data
    > php artisan vendor:publish --tag=laravel-assets --ansi --force : Publier le fichier de configuration
    > php artisan make:data PostData : Pour construire un objet permettant de représenter les données `app\Data`
- Problématique : Dans laravel on peut reçevoir les données et en envoyé au travers d'une api, pour les données qu'on vas reçevoir laravel propose un objet `FormRequest` qui permet de valider les entrées grâce à une série de règle de validation et on pourra ensuite générer un tableau grâce à la méthode `validated`, cette aproche àa 2 incovenients, les données ne sont pas converti et l'autre est d'avoir un model mentale de ceux à quoi vas ressemblé les données

**Livewire** `livewire.laravel.com` - Permet de créer des composants dynamiques en utilisant du php
- composer require livewire/livewire
    > php artisan make:livewire UserTable : Pour créer un composant `app/Livewire`

**Laravel Nova** : Permet de créer un dashbord dynamique
- Une alternative `Filament` filamentphp.com

**Intervention Image Laravel** - Le package officiel d'intervention pour laravel
- composer require intervention/image-laravel
- On peut définir une configuration globale pour intervention ce qui va centralisé ces paramètres et d'éviter de les redéfinir individuellement à chaque appel du gestionnaire d'images dans notre application
    > php artisan vendor:publish --provider="Intervention\Image\Laravel\ServiceProvider" : Pour copier le fichier de configuration, va publier le fichier `config/image.php`

## Modules

**Glide** `glide.thephpleague.com` - Redimenssionnement d'image
- composer require league/glide
- composer require haunv/glide-laravel : Adapter pour l'implémentation de glide 3 et laravel 12
    > composer require league/glide-laravel : Le package officiel mais est en dev actuellement
- Pour la sécurité on ajoute une signature `.env - GLIDE_KEY=`, on peut générer une clé avec openssl, recommandé sur la documentation
- Les alternatives `Media spatie` - `Imagix` - `Cloudinary` qui sont des `CDN` pour héberger les images

**Formulaire** - Pour générer un formulaire
- composer require kris/laravel-form-builder : Un `Formbuilder` pour laravel
    > php artisan make:form PostForm : On aura cette commande qui permet de créer un formulaire, `--fields=name:text, lyrics:textarea` pour spécifier les champs qu'on veut rajouter - `Post - new`
    > Templates - On peut indiquer le layout à utiliser lors du formbuilder ou publier les différentes templates
        > php artisan vendor:publish : Et on publie celui de kris
            > Génère un fichier de configuration `laravel-form-builder` et va aussi publier les vues dans `resources/views/vendor`
- On n'avait `Laravel collective` avant qui servait juste à générer un formulaire



















**JWT `jwt.io`** Json Web Token : pour les shemas voir les images `public/readme`, un standard qui permet d'expliquer comment va fonctionner un token
- le principe.. le jwt token contient 3 chaîne de caractère séparé par des . la 1ère représente une en-tête `Header` n'est que du json encodée en base64 avec une partie signature `alg` et `typ` type de token utilisé (JWT) à l'intérieur, la 2ème le payload(le contenu du token) avec une claim `sub`(ou iss, aud, etc... qui ont tous une signification, pour plus d'infos chercher 'standard jwt' et en 3ème la signature(dépend de l'algo utilisé, pourrait être un secret ou clé privée et public),
- sur l'image, le problème avec le système de token est qu'il centralise tout au tour du serveur d'auth (laravel), donc beaucoup de pression sur ce serveur et la base de données, c'est là que jwt intervient (dans le token jwt on peut mettre une date d'expiration), l'avantage est que le serveur de websocket à seulement à connaître la clé privée et il peut tout seule sans avoir besoin de contacter le serveur d'auth(laravel) va pouvoir vérifié si la signature est valide, si la date d'expiration est bonne.. permet d'aléger la pression qui est mis sur le serveur d'auth.. il y'a des inconvenients, le 1er est que çe n'est pas possible d'invalider facilement un token jwt ex: un utilisateur se connecte puis obtient le token jwt et là il supprime son compte mais le token est encore valide donc s'il essaie de se connecté au serveur de websokcet ça va passer même si drrière l'utilisateur à été suprimé alors que dans le cas d'un token classique si un utilisateur a été supprimé on peut supprimer tous les tokens qui lui sont associés et du coup lorsque le serveur de websocket va contacter notre partie auth, il lui dira que l'utilisateur n'existe plus
- Vu que c'est standardisé il y'a beaucoup de librairie, dans notre cas notre serveur d'auth sera Laravel et notre partie Websocket avec Nodejs.. et au niveau des librairies on différentes cases qui nous explique ce qu'il supporte(les types d'algorithme qui sont supporté et les !! de claims !!, etc...)

- Dans doc `Libraries` et on choisi une pour notre langage de programmation
    > composer require firebase/php-jwt : Pour la partie php, permet de générer un token jwt
    > npm install jsonwebtoken : !! la partie node, permettra de vérifier le token
    > npm i --save-dev nodemon
    > npm i dotenv : !! utiliser un fichier `.env`
- npx nodemon ./websocket/server.js : !! démarrer notre serveur le websocket
- npm i --save socket.io : Pour utiliser le serveur de websocket coté serveur
- npm i --save socket.io-client : !! côté client

- Le `jwt` est surtout utilisé dans une application pour gérer l'authentification et l'autorisation de manière sécurisée et sans état `stateless`
    > Après connection le serveur génère un jwt qui est renvoyé au client qui le stocke dans le localStorage ou dans un cookie HTTPOnly, pour chaque requête le client envoie ce jwt dans l'en-tête `Authorization: Bearer`, Le serveur vérifie la signature du token pour savoir si la requête est autorisée, sans avoir à stocker de session en base ou en mémoire ce qui permet de créer des communications bidirectionnelles en temps réel entre un client et un serveur

Tp:
- On.. en place un système qui permet de vérifier la présence des utilisateurs sur le site et si un utilisateur venait à quitter l'application il est auto retirer de la liste pour tous les autres utilisateurs connecté, via le `jwt` et `websocket` qu'on peut utiliser pour créer des `Chat en ligne` - `Jeux multijoueur` - `Notification en direct`
    > on a utilisé laravel pour l'application web et pour le système de présence socket.io et nodejs

    - websocket : !! le partage d'information en temps réel d'un navigateur à un autre et aussi d'une app php à une app node mais fonctionne sur un vps ou un serveur dédié
    - websocket voir js









**Badge** - Pour utiliser mon système de badge on crée une migration qui étant de `BadgeMigration`, on ajoute le trait `Badgable` à `User`, on enregistre mon `BadgeSubscriber` et on envoi une notification à l'utilisateur qui débloque un badge

**Messagerie interne** - Un système de messagerie interne `ConversationsController`
- Pour une conversation à 2 on n'a besoin de la table `Users` et `Messages`, mais à plusieurs on n'aura d'autres tables `Conversations` et `Conversations_users`
    > Pour éviter que l'utilisateur puisse s'écrire à lui même on n'a `UserPolicy` et pour l'utiliser on n'a mis le `->middleware` sur la route `show` de conversations
    > Pour envoyer une notification quand on reçoit un message on n'a `MessageRecieved`


## Front
- npm install : Pour installer les dépendances
- Dans `vite.config.js` nos points d'entrées sont définie, pour charger dans la vue `@vite['', '']`
- npm run dev : Pour lancer le serveur de developpement
- npm run build : Pour bundlé les assets

- **Sass**
    > npm install -D sass-embedded

- **Vue**
    > npm install vue@latest vue-router@latest @vitejs/plugin-vue : Ensuite on ajoute le plugin dans `vite.config.js`

- **React**
    > npm install react react-dom && npm install -D @vitejs/plugin-react : Ensuite on ajoute le plugin dans `vite.config.js` et la directive `@viteReactRefresh` dans le `base.blade.php` avant de charger les resources

- **HTMX** - Permet de faire des requêtes ajax piloté via des attributs html
    > On s'est crée un `HTMXMiddleware` pour ajouter des attributs à la requêtes
    > Nous donne aussi accès aux transitions css, aux `websockets`, aux événements envoyés par le serveur directement dans le html grâce aux attributs et on peut combiner avec `alpine` pour faire des intéractions côté client et `htmx` pour des appels côté serveur

- - 
- **Request**
    > ->all() : Permet de récupérer tous les inputs POST, GET.. sous forme de tableau
    > ->input(string $key = null, $default = null) : !! récupérer une valeur d’input spécifique, avec option valeur par défaut
    > ->only(array|string $keys) : !! récupérer uniquement les clés spécifiées
    > ->except(array|string $keys) : !! récupérer tous les inputs sauf les clés spécifiées
    > ->has(string|array $key) : Pour vérifier si une ou plusieurs clés existent dans les inputs, non nulles
    > ->filled(string|array $key) : !! si une ou plusieurs clés sont présentes et non vides
    > ->query(string $key = null, $default = null) : !! accéder aux paramètres GET
    > ->post(string $key = null, $default = null) : !! accéder aux paramètres POST
    > ->file(string $key = null, $default = null) : Permet de récupérer un fichier uploadé par son nom
    > ->hasFile(string $key) : Pour vérifier si un fichier a été uploadé
    > ->method() : Permet de retourner la méthode HTTP comme GET, POST..
    > ->isMethod(string $method) : Pour vérifier si la requête utilise une méthode HTTP spécifique
    > ->url() : Permet de retourner l'url complète sans query string
    > ->fullUrl() : !! de retourner l'url complète avec query string
    > ->path() : !! de retourner le chemin de la requête sans domaine ni query string
    > ->ip() : !! de retourner l’adresse ip du client
    > ->ajax() : !! de retourner true si la requête est une requête ajax
    > ->secure() : !! de retourner true si la requête est HTTPS
    > ->bearerToken() : Pour récupérer le token d’authentification `Bearer`
    > ->header(string $key = null, $default = null) : !! la valeur d’un header HTTP
    > ->hasHeader(string $key) : !! vérifier la présence d’un header
    > ->session() : Permet de retourner l’instance de session
    > ->cookie(string $key = null, $default = null) : !! récupérer une valeur de cookie
    > ->validate(array $rules, array $messages = [], array $customAttributes = []) : !! valider la requête selon les règles données
    > ->validateWithBag(string $errorBag, array $rules, array $messages = [], array $customAttributes = []) : Permet de valider avec un bag d’erreurs personnalisé
    > ->hasCookie(string $key) : Pour vérifier la présence d’un cookie
    > ->segment(int $index, $default = null) : !! récupérer un segment de l'url, ex: 1er segment après domaine
    > ->segments() : !! tous les segments de l'url sous forme de tableau
    > ->merge(array $input) : !! fusionner les inputs avec un tableau donné, utile pour modifier la requête
    > ->replace(array $input) : Permet de remplacer totalement les inputs
    > ->capture() : !! de capturer la requête HTTP actuelle

- **Response**
    > ->setContent($content) : Pour définir le contenu de la réponse
    > ->getContent() : !! récupérer le contenu
    > ->setStatusCode($code) : !! définir le code HTTP
    > ->getStatusCode() : !! récupérer le code HTTP
    > ->headers->set() : !! ajouter ou modifier un header HTTP
    > ->headers->get() : !! récupérer un header
    > ->send() : !! envoyer la réponse complète
    > ->sendHeaders() : !! envoyer les headers
    > ->sendContent() : !! envoyer le contenu uniquement
    > ->download($file, $name = null, array $headers = [], $disposition = 'attachment') : !! forcer le téléchargement d’un fichier
    > ->json($data) : !! envoyer une reponse json
- - 










**Laravel Sanctum** - Un système d'authentification léger pour les `SPA`, les applications mobiles et les api basées sur des jetons, permet à un utilisateur de générer plusieurs jetons d'api pour son compte et on peut attribuer des autorisations spécifique aux jetons pour indiquer les actions qui sont autorisés comme sur `github`
- php artisan install:api : Ensuite notre model `User` doit avoir le trait `HasApiTokens` de sanctom pour pouvoir émettre des jetons pour les utilisateurs
    > Va crée la table `personal_access_tokens` par défaut
- Authentification par jeton api
    > On peut émettre des jetons d'accès personnels pour authentifier les requêtes api adressées à notre application lors de l'envoi de requêtes utilisant des jetons d'api, le jeton doit être inclus dans l'en-tête `Authorization Bearer ..`
    > Pour émettre un jeton, on peut utiliser la méthode `createToken`,les jetons d'api sont hachés à l'aide de l'algorithme `SHA-256` avant d'être stockés dans la base de données, mais on peut accéder à la valeur en clair du jeton via la propriété `plainTextToken` de notre jeton et on doit afficher cette valeur à l'utilisateur après la création du jeton 
    > Pour accéder à tous les jetons de l'utilisateur on n'a la propriété `$user->tokens`
    > Pour protéger les routes on doit mettre le `->middleware('auth:sanctum')` sur nos route, permet de garentir que les requêtes entrantes sont authentifiées par état, par cookie ou encore qu'elles contiennent un en-tête de jeton api valide si la requête provient d'un tiers
- Authentification `SPA`

- Authentification des applications mobiles











Option recommandée : utiliser PHP 8.4. C’est sûrement la version utilisée par le reste de l’équipe ou en production. Installe PHP 8.4, ou utilise un outil comme Laravel Herd qui permet de changer de version facilement






Vous vous demandez peut-être pourquoi nous vous suggérons d'authentifier les routes dans le routes/web.phpfichier de votre application à l'aide de la sanctumgarde. Sachez que Sanctum tentera d'abord d'authentifier les requêtes entrantes à l'aide du cookie d'authentification de session standard de Laravel. Si ce cookie est absent, Sanctum tentera d'authentifier la requête à l'aide d'un jeton présent dans l' Authorizationen-tête de la requête. De plus, l'authentification de toutes les requêtes à l'aide de Sanctum garantit que nous pouvons toujours appeler la tokenCanméthode sur l'instance utilisateur actuellement authentifiée.

use Illuminate\Http\Request;
 
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Révocation des jetons
Vous pouvez « révoquer » les jetons en les supprimant de votre base de données en utilisant la tokensrelation fournie par le Laravel\Sanctum\HasApiTokenstrait :

// Revoke all tokens...
$user->tokens()->delete();
 
// Revoke the token that was used to authenticate the current request...
$request->user()->currentAccessToken()->delete();
 
// Revoke a specific token...
$user->tokens()->where('id', $tokenId)->delete();


Expiration du jeton
Par défaut, les jetons Sanctum n'expirent jamais et ne peuvent être invalidés que par révocation . Toutefois, si vous souhaitez configurer une durée de validité pour les jetons d'API de votre application, vous pouvez le faire via l' expirationoption de configuration définie dans le fichier de configuration de votre application sanctum. Cette option définit le nombre de minutes avant qu'un jeton émis ne soit considéré comme expiré.

'expiration' => 525600,

Si vous souhaitez spécifier la date d'expiration de chaque jeton indépendamment, vous pouvez le faire en fournissant la date d'expiration comme troisième argument de la createTokenméthode :

return $user->createToken(
    'token-name', ['*'], now()->plus(weeks: 1)
)->plainTextToken;

Si vous avez configuré une durée de vie pour les jetons de votre application, vous pouvez également planifier une tâche pour supprimer les jetons expirés. Heureusement, Sanctum inclut une sanctum:prune-expiredcommande Artisan permettant de réaliser cette opération. Par exemple, vous pouvez configurer une tâche planifiée pour supprimer tous les enregistrements de la base de données des jetons expirés depuis au moins 24 heures.

use Illuminate\Support\Facades\Schedule;
 
Schedule::command('sanctum:prune-expired --hours=24')->daily();






Configuration
Remplacement des modèles par défaut
Bien que cela ne soit généralement pas nécessaire, vous pouvez étendre le PersonalAccessTokenmodèle utilisé en interne par Sanctum :

use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;
 
class PersonalAccessToken extends SanctumPersonalAccessToken
{
    // ...
}

Vous pouvez ensuite indiquer à Sanctum d'utiliser votre modèle personnalisé via la usePersonalAccessTokenModelméthode fournie par Sanctum. Généralement, vous devez appeler cette méthode dans la boot méthode `on` du fichier de votre applicationAppServiceProvider :

use App\Models\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\Sanctum;
 
/**
 * Bootstrap any application services.
 */
public function boot(): void
{
    Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);
}





Dans les requêtes API :
Authorization: Bearer xxxxxx
middleware('auth:sanctum')























**Api custom**
- php artisan make:migration add_api_token_to_users_table --table=users : Pour ajouter une colonne `api_token` dans la table `users`
- On a crée un middleware `ApiCustomMiddleware` pour protéger les routes api

















Merci pour le code 👍
Ton middleware est presque correct, l’erreur vient en général de la manière dont tu “authentifies” l’utilisateur dans Laravel après l’avoir récupéré.


---

Le vrai problème

Dans ton middleware, tu récupères bien l’utilisateur, mais tu ne le connectes jamais au système d’auth Laravel.

👉 Laravel ne sait pas que cet utilisateur est “authentifié”, donc :

Auth::user() retourne null

Les policies, guards, auth() etc. échouent

Ça provoque des erreurs plus loin dans la requête



---

La bonne façon d’authentifier l’utilisateur

Après avoir trouvé l’utilisateur, tu dois l’injecter dans le guard.

✅ Solution recommandée (sans session)

use Illuminate\Support\Facades\Auth;

$user = User::where('api_token', $token)->first();

if (!$user) {
    return response()->json([
        'message' => 'Token invalide'
    ], 401);
}

// Authentifier l'utilisateur pour cette requête
Auth::setUser($user);

return $next($request);

👉 Auth::setUser() est fait exactement pour ce cas (API stateless).


---

Important : supprime le dd($user)

Ton dd($user) arrête complètement l’exécution, donc le middleware ne continue jamais.

// dd($user); ❌ À enlever


---

Vérification que ça marche

Dans ton contrôleur, teste :

public function test(Request $request)
{
    return response()->json([
        'user' => Auth::user(),
        'id' => auth()->id(),
    ]);
}

Si tout est bon → l’utilisateur est bien reconnu 🎉


---

Attention (sécurité ⚠️)

Utiliser une colonne api_token en clair est déconseillé en production.

Amélioration minimale :

Stocker un token hashé


use Illuminate\Support\Str;

$token = Str::random(60);

$user->api_token = hash('sha256', $token);
$user->save();

Puis comparer avec :

$user = User::where('api_token', hash('sha256', $token))->first();


---

Alternative moderne (Laravel 12)

Si tu peux, Laravel Sanctum est beaucoup plus sûr et simple :

Gestion des tokens

Révocation

Expiration

Middleware prêt à l’emploi


Je peux te montrer :

✔️ La version Sanctum

✔️ Une version 100% custom propre

✔️ Comment créer un guard api_custom


👉 Dis-moi ce que tu préfères.









Excellente question 👍
👉 Oui, Laravel Sanctum est PARFAITEMENT adapté à ton cas Laravel (backend) + React (frontend).
C’est LE cas d’usage principal de Sanctum.

Il y a 2 modes avec Sanctum, et un seul est le bon pour React 👇


---

🔥 Le bon mode pour Laravel + React

✅ Authentification SPA (cookies + CSRF) ← recommandé

👉 PAS de Bearer token dans le header 👉 Authentification via cookies sécurisés 👉 Même expérience qu’une app web classique


---

Architecture

React (SPA)
   ↓ (cookies + CSRF)
Laravel API (Sanctum)

React fait les requêtes HTTP

Laravel gère la session

Sanctum sécurise avec CSRF

Auth::user() fonctionne partout



---

🛠️ Mise en place complète (Laravel 12 + React)

1️⃣ Installer Sanctum (Laravel)

composer require laravel/sanctum
php artisan sanctum:install
php artisan migrate


---

2️⃣ Middleware API (important)

Dans bootstrap/app.php (Laravel 12) :

->withMiddleware(function ($middleware) {
    $middleware->statefulApi();
})

👉 Obligatoire pour les SPA


---

3️⃣ Configurer les domaines autorisés

.env

SANCTUM_STATEFUL_DOMAINS=localhost:3000,127.0.0.1:3000
SESSION_DOMAIN=localhost

⚠️ adapte si React est ailleurs (ex: app.monsite.com)


---

4️⃣ CORS (très important)

config/cors.php :

'supports_credentials' => true,


---

5️⃣ Route CSRF (obligatoire avant login)

React doit appeler une fois :

GET /sanctum/csrf-cookie


---

6️⃣ Login côté Laravel

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (!Auth::attempt($credentials)) {
        return response()->json(['message' => 'Identifiants invalides'], 401);
    }

    $request->session()->regenerate();

    return response()->json([
        'user' => Auth::user()
    ]);
}


---

7️⃣ Routes protégées

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


---

⚛️ Côté React (Axios)

Configuration Axios

import axios from 'axios';

axios.defaults.withCredentials = true;
axios.defaults.baseURL = 'http://localhost:8000';


---

Flow de connexion React

// 1. CSRF
await axios.get('/sanctum/csrf-cookie');

// 2. Login
await axios.post('/login', {
  email,
  password
});

// 3. User authentifié 🎉
const user = await axios.get('/api/user');


---

🔐 Logout

public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return response()->json(['message' => 'Déconnecté']);
}


---

❌ Ce qu’il ne faut PAS faire

❌ Stocker un token en localStorage

❌ Utiliser Authorization: Bearer pour une SPA

❌ Recréer un middleware custom



---

🧠 Quand utiliser les Bearer tokens ?

Cas Solution

SPA React Sanctum cookies ✅
Mobile App Sanctum tokens
API publique Passport



---

🎯 Résumé

✔ Laravel + React → Sanctum SPA ✔ Cookies HttpOnly + CSRF ✔ Sécurisé ✔ Auth::user() fonctionne partout


---

Si tu veux, je peux te fournir :

🔹 un exemple complet Laravel 12

🔹 un AuthContext React

🔹 un hook useAuth

🔹 ou un schéma de prod (HTTPS + sous-domaines)


👉 Dis-moi 👍








Parfait 👍
On va faire un exemple 100 % concret côté React, sans Axios, uniquement avec fetch, compatible Laravel 12 + Sanctum (SPA).

Je vais te montrer :

1. 🔐 Le flow d’authentification


2. ⚛️ Un AuthProvider React


3. 🧩 Login / Logout


4. 🔒 Appel d’API protégée




---

🔁 Flow complet (important à comprendre)

1. React → GET /sanctum/csrf-cookie
2. React → POST /login
3. Laravel crée la session + cookie
4. React → GET /api/user
5. Authentifié 🎉

⚠️ Les cookies doivent être envoyés avec credentials: "include"


---

🌍 Configuration de base

React tourne sur :

http://localhost:3000

Laravel sur :

http://localhost:8000


---

⚛️ 1️⃣ Helper fetch (recommandé)

// src/lib/api.js
const API_URL = 'http://localhost:8000';

export async function apiFetch(url, options = {}) {
  return fetch(API_URL + url, {
    credentials: 'include', // ⭐ OBLIGATOIRE
    headers: {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
      ...(options.headers || {}),
    },
    ...options,
  });
}


---

🧠 2️⃣ AuthContext (cœur du système)

// src/context/AuthContext.jsx
import { createContext, useContext, useEffect, useState } from 'react';
import { apiFetch } from '../lib/api';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);

  // Vérifie si déjà connecté
  useEffect(() => {
    async function loadUser() {
      try {
        const res = await apiFetch('/api/user');
        if (res.ok) {
          const data = await res.json();
          setUser(data);
        }
      } finally {
        setLoading(false);
      }
    }
    loadUser();
  }, []);

  async function login(email, password) {
    // 1️⃣ CSRF
    await apiFetch('/sanctum/csrf-cookie');

    // 2️⃣ Login
    const res = await apiFetch('/login', {
      method: 'POST',
      body: JSON.stringify({ email, password }),
    });

    if (!res.ok) {
      throw new Error('Login échoué');
    }

    // 3️⃣ Charger user
    const userRes = await apiFetch('/api/user');
    const userData = await userRes.json();
    setUser(userData);
  }

  async function logout() {
    await apiFetch('/logout', { method: 'POST' });
    setUser(null);
  }

  return (
    <AuthContext.Provider value={{ user, login, logout, loading }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  return useContext(AuthContext);
}


---

🧩 3️⃣ Login Component

// src/pages/Login.jsx
import { useState } from 'react';
import { useAuth } from '../context/AuthContext';

export default function Login() {
  const { login } = useAuth();
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState(null);

  async function handleSubmit(e) {
    e.preventDefault();
    try {
      await login(email, password);
    } catch {
      setError('Identifiants incorrects');
    }
  }

  return (
    <form onSubmit={handleSubmit}>
      <input
        placeholder="Email"
        value={email}
        onChange={e => setEmail(e.target.value)}
      />

      <input
        type="password"
        placeholder="Mot de passe"
        value={password}
        onChange={e => setPassword(e.target.value)}
      />

      <button>Connexion</button>

      {error && <p>{error}</p>}
    </form>
  );
}


---

🔒 4️⃣ Route protégée React

// src/components/ProtectedRoute.jsx
import { Navigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';

export default function ProtectedRoute({ children }) {
  const { user, loading } = useAuth();

  if (loading) return <p>Chargement...</p>;

  return user ? children : <Navigate to="/login" />;
}


---

📄 5️⃣ Utilisation avec React Router

// src/App.jsx
import { BrowserRouter, Routes, Route } from 'react-router-dom';
import { AuthProvider } from './context/AuthContext';
import Login from './pages/Login';
import Dashboard from './pages/Dashboard';
import ProtectedRoute from './components/ProtectedRoute';

export default function App() {
  return (
    <BrowserRouter>
      <AuthProvider>
        <Routes>
          <Route path="/login" element={<Login />} />

          <Route
            path="/dashboard"
            element={
              <ProtectedRoute>
                <Dashboard />
              </ProtectedRoute>
            }
          />
        </Routes>
      </AuthProvider>
    </BrowserRouter>
  );
}


---

🔎 6️⃣ Exemple appel API protégée

const res = await apiFetch('/api/posts');
const posts = await res.json();

👉 Aucun token, aucun header Authorization, Sanctum gère tout 🎯


---

⚠️ Checklist côté Laravel (rappel)

SANCTUM_STATEFUL_DOMAINS

SESSION_DOMAIN

supports_credentials = true

auth:sanctum sur les routes API



---

🧠 Résumé final

✔ React + fetch
✔ Cookies HttpOnly
✔ CSRF sécurisé
✔ Pas de localStorage
✔ Best practice Laravel 12


---

Si tu veux, je peux aussi te donner :

🔹 une version TypeScript

🔹 un refresh automatique du user

🔹 une structure de projet complète

🔹 un setup production (HTTPS + sous-domaines)


👉 Dis-moi 🔥








Très bonne question 👍
C’est LE point clé pour comprendre Sanctum.
Je t’explique calmement, étape par étape, sans jargon inutile.


---

🧠 Pourquoi /sanctum/csrf-cookie ?

👉 Parce que ton frontend (React) n’est PAS sur le même domaine que Laravel.

Donc :

React n’a pas accès au cookie CSRF

Laravel refuse les requêtes POST/PUT/DELETE

Résultat → 419 Page Expired


Sanctum résout exactement ce problème.


---

🔐 Rappel : comment Laravel protège les formulaires ?

En web classique (Blade) :

Laravel génère un token CSRF

Il est injecté dans le formulaire

Envoyé automatiquement


👉 Avec React, ce mécanisme n’existe plus


---

🔑 Ce que fait /sanctum/csrf-cookie

Quand tu appelles :

GET /sanctum/csrf-cookie

Laravel fait 2 choses :

1️⃣ Il crée un cookie :

XSRF-TOKEN=eyJpdiI6...

2️⃣ Il l’envoie au navigateur

Ce cookie :

✔ est lisible par JavaScript

✔ correspond à la session

✔ sera automatiquement renvoyé



---

📦 Ce cookie est utilisé comment ?

Quand tu fais ensuite :

fetch('/login', {
  method: 'POST',
  credentials: 'include'
});

Le navigateur :

envoie automatiquement le cookie XSRF-TOKEN

ajoute le header :


X-XSRF-TOKEN: eyJpdiI6...

👉 Laravel valide le token → requête acceptée


---

❌ Sans /sanctum/csrf-cookie

POST /login
→ 419 Page Expired
→ CSRF token mismatch

Parce que :

le cookie n’existe pas

Laravel bloque (normalement)



---

🧪 Exemple très concret

Étape 1 : React

await fetch('http://localhost:8000/sanctum/csrf-cookie', {
  credentials: 'include'
});

Étape 2 : Login

await fetch('http://localhost:8000/login', {
  method: 'POST',
  credentials: 'include',
  body: JSON.stringify({ email, password }),
  headers: { 'Content-Type': 'application/json' }
});


---

🧩 Pourquoi l’URL contient sanctum ?

Parce que :

Sanctum ajoute cette route

Elle est prévue uniquement pour les SPA

Elle ne crée aucun utilisateur

Elle prépare juste la sécurité


C’est une route technique, pas métier.


---

⚠️ Idée reçue importante

> “Le CSRF c’est pour les formulaires HTML seulement”



❌ Faux
✔ CSRF protège toute requête stateful avec cookies


---

🧠 En une phrase

> /sanctum/csrf-cookie sert à donner au navigateur la clé de sécurité nécessaire pour que Laravel accepte les requêtes POST venant de React.`




---

Si tu veux, je peux :

🔹 te faire un schéma visuel

🔹 expliquer la différence CSRF vs Bearer token

🔹 t’expliquer pourquoi les cookies sont plus sûrs

🔹 te montrer ce qui se passe dans les headers


👉 Dis-moi 👍














Authentification SPA
Sanctum permet également d'authentifier facilement les applications monopages (SPA) qui doivent communiquer avec une API Laravel. Ces SPA peuvent se trouver dans le même dépôt que votre application Laravel ou dans un dépôt entièrement distinct.

Pour cette fonctionnalité, Sanctum n'utilise aucun jeton. Il utilise plutôt le service d'authentification par session basé sur les cookies intégré à Laravel. Cette approche offre la protection contre les attaques CSRF, l'authentification par session et protège contre les fuites d'identifiants via XSS.

Pour l'authentification, votre application monopage (SPA) et votre API doivent partager le même domaine de premier niveau. Elles peuvent toutefois se trouver sur des sous-domaines différents. De plus, vous devez vous assurer d'envoyer l' Accept: application/jsonen-tête <en-tête> et soit l'en-tête <en-tête>, soit l' en-tête  Referer<en-tête> Originavec votre requête.

Configuration
Configuration de vos domaines internes
Vous devez d'abord configurer les domaines à partir desquels votre application monopage (SPA) effectuera des requêtes. Pour ce faire, utilisez l' statefuloption correspondante dans votre sanctumfichier de configuration. Ce paramètre détermine quels domaines maintiendront une authentification « avec état » via les cookies de session Laravel lors des requêtes à votre API.

Pour vous aider à configurer vos domaines d'état propriétaires, Sanctum fournit deux fonctions d'assistance à inclure dans la configuration. La première Sanctum::currentApplicationUrlWithPort()renvoie l'URL de l'application courante à partir de la APP_URLvariable d'environnement et Sanctum::currentRequestHost()injecte un espace réservé dans la liste des domaines d'état. Lors de l'exécution, cet espace réservé sera remplacé par l'hôte de la requête courante afin que toutes les requêtes avec le même domaine soient considérées comme des domaines d'état.

Si vous accédez à votre application via une URL qui inclut un port ( 127.0.0.1:8000), vous devez vous assurer d'inclure le numéro de port avec le domaine.

Intergiciel Sanctum
Ensuite, vous devez indiquer à Laravel que les requêtes entrantes de votre application monopage (SPA) peuvent s'authentifier à l'aide des cookies de session de Laravel, tout en autorisant les requêtes provenant de tiers ou d'applications mobiles à s'authentifier à l'aide de jetons d'API. Cela peut être facilement réalisé en appelant la statefulApiméthode middleware dans le fichier de votre applicationbootstrap/app.php :

->withMiddleware(function (Middleware $middleware): void {
    $middleware->statefulApi();
})
CORS et les cookies
Si vous rencontrez des difficultés pour vous authentifier auprès de votre application depuis une SPA exécutée sur un sous-domaine distinct, vous avez probablement mal configuré vos paramètres CORS (Cross-Origin Resource Sharing) ou vos paramètres de cookies de session.

Le config/cors.phpfichier de configuration n'est pas publié par défaut. Si vous souhaitez personnaliser les options CORS de Laravel, vous devez publier le corsfichier de configuration complet à l'aide de la config:publishcommande Artisan :

php artisan config:publish cors
Ensuite, vous devez vous assurer que la configuration CORS de votre application renvoie l' Access-Control-Allow-Credentialsen-tête avec la valeur true True. Cela peut être réalisé en définissant l' option correspondante dans le fichier de configuration supports_credentialsde votre application sur true .config/cors.phptrue

De plus, vous devez activer les options withCredentialsand withXSRFTokensur l'instance globale de votre application axios. Généralement, cela se fait dans votre resources/js/bootstrap.jsfichier config.json. Si vous n'utilisez pas Axios pour effectuer des requêtes HTTP depuis votre interface utilisateur, vous devez effectuer la configuration équivalente sur votre propre client HTTP :

axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;
Enfin, vous devez vous assurer que la configuration du domaine des cookies de session de votre application prend en charge tous les sous-domaines de votre domaine racine. Pour ce faire, vous pouvez préfixer le domaine par un point .dans le fichier de configuration de votre applicationconfig/session.php :

'domain' => '.domain.com',
Authentification
Protection CSRF
Pour authentifier votre SPA, la page « login » de votre SPA doit d’abord envoyer une requête au /sanctum/csrf-cookiepoint de terminaison pour initialiser la protection CSRF de l’application :

axios.get('/sanctum/csrf-cookie').then(response => {
    // Login...
});
Lors de cette requête, Laravel crée un XSRF-TOKENcookie contenant le jeton CSRF actuel. Ce jeton doit ensuite être décodé en URL et transmis dans l' X-XSRF-TOKENen-tête des requêtes suivantes. Certaines bibliothèques clientes HTTP, comme Axios et Angular HttpClient, effectuent cette opération automatiquement. Si votre bibliothèque HTTP JavaScript ne définit pas cette valeur, vous devrez configurer manuellement l' X-XSRF-TOKENen-tête pour qu'il corresponde à la valeur décodée du XSRF-TOKENcookie créé par cette route.

Connexion
Une fois la protection CSRF initialisée, vous devez effectuer une POSTrequête vers la route correspondante de votre application Laravel /login. Cette /loginroute peut être implémentée manuellement ou à l'aide d'un package d'authentification sans interface graphique comme Laravel Fortify .

Si la requête de connexion aboutit, vous serez authentifié et les requêtes suivantes adressées aux routes de votre application seront automatiquement authentifiées via le cookie de session émis par l'application Laravel pour votre client. De plus, comme votre application a déjà effectué une requête vers la /sanctum/csrf-cookieroute, les requêtes suivantes bénéficieront automatiquement d'une protection CSRF, à condition que votre client HTTP JavaScript transmette la valeur du XSRF-TOKENcookie dans l' X-XSRF-TOKENen-tête.

Bien entendu, si la session de votre utilisateur expire faute d'activité, les requêtes suivantes adressées à l'application Laravel peuvent recevoir une réponse d'erreur HTTP 401 ou 419. Dans ce cas, vous devez rediriger l'utilisateur vers la page de connexion de votre application monopage (SPA).

Vous pouvez créer votre propre /loginpoint de terminaison ; toutefois, vous devez vous assurer qu’il authentifie l’utilisateur à l’aide des services d’authentification standard basés sur les sessions fournis par Laravel . Généralement, cela implique l’utilisation du webgarde d’authentification.

Protection des routes
Pour protéger les routes et exiger l'authentification de toutes les requêtes entrantes, vous devez ajouter un sanctummécanisme d'authentification à vos routes API dans votre routes/api.phpfichier de configuration. Ce mécanisme garantit que les requêtes entrantes sont authentifiées soit comme des requêtes authentifiées avec état provenant de votre application monopage (SPA), soit qu'elles contiennent un en-tête de jeton API valide si la requête provient d'un tiers.

use Illuminate\Http\Request;
 
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Autorisation des chaînes de diffusion privées
Si votre application monopage (SPA) doit s'authentifier auprès de canaux de diffusion privés/de présence , vous devez supprimer l' channelsentrée withRoutingcorrespondante dans la méthode du fichier de votre application bootstrap/app.php. À la place, vous devez appeler la withBroadcastingméthode afin de spécifier le middleware approprié pour les routes de diffusion de votre application :

return Application::configure(basePath: dirname(DIR))
    ->withRouting(
        web: DIR.'/../routes/web.php',
        // ...
    )
    ->withBroadcasting(
        DIR.'/../routes/channels.php',
        ['prefix' => 'api', 'middleware' => ['api', 'auth:sanctum']],
    )
Ensuite, pour que les requêtes d'autorisation de Pusher aboutissent, vous devrez fournir une instance personnalisée de Pusher authorizerlors de l'initialisation de Laravel Echo . Cela permettra à votre application de configurer Pusher pour utiliser l' axiosinstance correctement configurée pour les requêtes interdomaines .

window.Echo = new Echo({
    broadcaster: "pusher",
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    encrypted: true,
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    authorizer: (channel, options) => {
        return {
            authorize: (socketId, callback) => {
                axios.post('/api/broadcasting/auth', {
                    socket_id: socketId,
                    channel_name: channel.name
                })
                .then(response => {
                    callback(false, response.data);
                })
                .catch(error => {
                    callback(true, error);
                });
            }
        };
    },
})
Authentification des applications mobiles
Vous pouvez également utiliser des jetons Sanctum pour authentifier les requêtes de votre application mobile auprès de votre API. Le processus d'authentification des requêtes d'application mobile est similaire à celui des requêtes d'API tierces ; toutefois, la méthode d'émission des jetons d'API présente quelques différences.

Émission de jetons API
Pour commencer, créez une route qui accepte l'adresse e-mail/le nom d'utilisateur, le mot de passe et le nom de l'appareil de l'utilisateur, puis échange ces informations contre un nouveau jeton Sanctum. Le « nom de l'appareil » fourni à ce point de terminaison est à titre informatif et peut prendre n'importe quelle valeur. En général, il est préférable d'utiliser un nom que l'utilisateur reconnaîtrait, comme « iPhone 12 de Nuno ».

En règle générale, vous effectuerez une requête au point de terminaison du jeton depuis l'écran de connexion de votre application mobile. Ce point de terminaison renverra le jeton API en clair, qui pourra ensuite être stocké sur l'appareil mobile et utilisé pour effectuer d'autres requêtes API.

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
 
Route::post('/sanctum/token', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'device_name' => 'required',
    ]);
 
    $user = User::where('email', $request->email)->first();
 
    if (! $user || ! Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.'],
        ]);
    }
 
    return $user->createToken($request->device_name)->plainTextToken;
});
Lorsque l'application mobile utilise le jeton pour effectuer une requête API vers votre application, elle doit transmettre le jeton dans l' Authorizationen-tête en tant que Bearerjeton.

Lors de l'émission de jetons pour une application mobile, vous êtes également libre de spécifier les capacités des jetons .

Protection des routes
Comme indiqué précédemment, vous pouvez protéger les routes afin que toutes les requêtes entrantes doivent être authentifiées en attachant le sanctumgarde d'authentification aux routes :

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Révocation des jetons
Pour permettre aux utilisateurs de révoquer les jetons d'API émis pour les appareils mobiles, vous pouvez les lister par nom, accompagnés d'un bouton « Révoquer », dans la section « Paramètres du compte » de l'interface utilisateur de votre application web. Lorsque l'utilisateur clique sur le bouton « Révoquer », vous pouvez supprimer le jeton de la base de données.



N'oubliez pas que vous pouvez accéder aux jetons d'API d'un utilisateur via la tokensrelation fournie par le Laravel\Sanctum\HasApiTokenstrait :

// Revoke all tokens...
$user->tokens()->delete();
 
// Revoke a specific token...
$user->tokens()->where('id', $tokenId)->delete();










**Fortify** - Un starter kit officiel pour l'authentification
- composer require laravel/fortify
    > php artisan fortify:install : Pour publier les ressources de `fortify` dans `app/Actions`, aussi `FortifyServiceProvider` pour la configuration et des migrations
- Va enregistrer automatiquement les routes d'authentification en fonction des fonctionnalités activées dans `config/fortify.php` fichier de configuration
    > Les routes `php artisan route:list`
        > La route `GET|POST /login` pour la connexion
        > !! `POST /logout` pour la déconnexion
        > !! `GET|POST /register` pour l'inscription
        > !! `GET|POST /forgot-password` pour la demande de réinitialisation du mot de passe
        > !! `GET|POST /reset-password/{token}` pour la réinitialisation du mot de passe
        > !! `GET /email/verify` et `GET /email/verify/{id}/{hash}` pour la vérification de l'adresse e-mail
        > !! `POST /email/verification-notification` pour renvoyer l'e-mail de vérification
        > !! `GET|POST /user/confirm-password` pour la confirmation de mot de passe
        > !! `GET|POST /two-factor-challenge` pour la vérification de code 2FA
- Pour contrôler les fonctionnalités fortify activées, on vas dans `config/fortify.php` - `features`
    > Lorsqu'on utilise les kits de démarrage `react` ou `vue` on doit supprimer toute référence aux routes de la fonctionnalité désactivée dans notre code frontend car ces kits.. utilisent `Wayfinder` pour un routage sécurisé, qui génère les définitions de route lors de la compilation donc si une route n'existe plus l'application ne pourra pas être compilée
- La limitation de débit `rate-limiter` pour empêcher les attaques par force brute et les tentatives de connexion répétées, on peut le personnaliser dans `FortifyServiceProvider`, doc..

















PostCSS est **déjà intégré nativement dans Laravel** (via **Vite** depuis Laravel 9+). Voici une **utilisation complète et pratique**, du setup de base jusqu’aux plugins avancés.

---

# 1️⃣ PostCSS dans Laravel : principe

Laravel utilise :

* **Vite** pour le build
* **PostCSS** pour transformer le CSS
* **postcss.config.js** pour les plugins

👉 Tu écris du CSS moderne → PostCSS le transforme → navigateur compatible.

---

# 2️⃣ Installation (si projet Laravel récent)

Dans un projet Laravel récent, PostCSS est **déjà installé**.

Vérifie :

```bash
npm list postcss
```

Si absent :

```bash
npm install postcss postcss-loader --save-dev
```

---

# 3️⃣ Structure par défaut

```
resources/
├── css/
│   └── app.css
├── js/
│   └── app.js
postcss.config.js
vite.config.js
```

---

# 4️⃣ Configuration de base (postcss.config.js)

Laravel fournit généralement ceci :

```js
export default {
    plugins: {
        tailwindcss: {},
        autoprefixer: {},
    },
}
```

Si tu **n’utilises pas Tailwind**, enlève-le :

```js
export default {
    plugins: {
        autoprefixer: {},
    },
}
```

---

# 5️⃣ Utiliser PostCSS dans app.css

### Exemple simple

```css
:root {
    --primary: #2563eb;
}

.button {
    display: flex;
    user-select: none;
}
```

Après build, PostCSS :

* ajoute les préfixes navigateur
* optimise le CSS

---

# 6️⃣ Autoprefixer (indispensable)

### Installation

```bash
npm install autoprefixer --save-dev
```

### Configuration navigateur (package.json)

```json
"browserslist": [
  ">0.2%",
  "not dead",
  "not op_mini all"
]
```

👉 Génère automatiquement :

```css
-webkit-user-select: none;
-moz-user-select: none;
user-select: none;
```

---

# 7️⃣ Plugins PostCSS utiles

## 🔹 postcss-import (import CSS)

### Installation

```bash
npm install postcss-import --save-dev
```

### Configuration

```js
export default {
    plugins: {
        'postcss-import': {},
        autoprefixer: {},
    }
}
```

### Utilisation

```css
@import "base.css";
@import "components/buttons.css";
```

---

## 🔹 postcss-nesting (CSS imbriqué)

### Installation

```bash
npm install postcss-nesting --save-dev
```

### Configuration

```js
export default {
    plugins: {
        'postcss-nesting': {},
        autoprefixer: {},
    }
}
```

### Exemple

```css
.card {
    padding: 1rem;

    & h2 {
        font-size: 1.5rem;
    }
}
```

---

## 🔹 postcss-preset-env (CSS moderne)

### Installation

```bash
npm install postcss-preset-env --save-dev
```

### Configuration recommandée

```js
export default {
    plugins: {
        'postcss-preset-env': {
            stage: 1,
            features: {
                'nesting-rules': true
            }
        },
        autoprefixer: {},
    }
}
```

👉 Permet :

* variables CSS avancées
* nesting
* media queries modernes

---

# 8️⃣ Lier le CSS à Laravel (Blade)

### Dans `resources/js/app.js`

```js
import '../css/app.css';
```

### Dans le layout Blade

```blade
@vite(['resources/js/app.js'])
```

---

# 9️⃣ Lancer le build

### Développement

```bash
npm run dev
```

### Production

```bash
npm run build
```

---

# 🔟 Exemple COMPLET postcss.config.js

```js
export default {
    plugins: {
        'postcss-import': {},
        'postcss-preset-env': {
            stage: 1,
        },
        autoprefixer: {},
    }
}
```

---

# 1️⃣1️⃣ Debug PostCSS

### Voir le CSS généré

```
public/build/assets/app-*.css
```

### Erreur courante

> `Unknown word`

➡ Vérifie que ton fichier est bien `.css` (pas `.scss`)

---

# 1️⃣2️⃣ PostCSS vs Sass dans Laravel

| PostCSS            | Sass                 |
| ------------------ | -------------------- |
| CSS natif          | Syntaxe propriétaire |
| Plugins modulaires | Monolithique         |
| Plus léger         | Plus lourd           |
| Moderne            | Mature               |

👉 **PostCSS recommandé** si :

* pas besoin de mixins complexes
* compatible Tailwind

---

# 🎯 Conclusion

✔ PostCSS est **prêt à l’emploi dans Laravel**
✔ Compatible Tailwind, Bootstrap, CSS pur
✔ Extensible via plugins
✔ Intégré avec Vite

---

Si tu veux, je peux :

* te faire un **setup PostCSS sans Tailwind**
* te montrer **PostCSS + Bootstrap**
* comparer **PostCSS vs Sass vs Tailwind**
* te donner une **structure pro CSS pour Laravel**

Dis-moi 👍













C’est normal 👍
Laravel Fortify n’est pas un système d’interface. Il n’inclut aucune vue.
Donc si tu es dans une appli Laravel API / backend only avec React en front, accéder à /login dans le navigateur provoque une erreur du type :

> View [auth.login] not found
ou
Route [login] returns a view that does not exist




---

✅ Comprendre le problème

Fortify fournit la logique d’authentification (login, register, reset password…)

Aucune page HTML

Il est prévu pour être utilisé avec :

React / Vue / Mobile app

via requêtes HTTP (JSON)



Donc : ❌ /login dans le navigateur
✅ POST /login depuis ton frontend React


---

✅ Solution 1 — Utilisation API (RECOMMANDÉE)

1️⃣ Vérifie config/fortify.php

'views' => false,

👉 Très important pour une app sans Blade


---

2️⃣ Routes Fortify disponibles (API)

Fortify expose automatiquement :

Action Méthode URL

Login POST /login
Register POST /register
Logout POST /logout
Reset password POST /forgot-password


⚠️ PAS de GET /login


---

3️⃣ Exemple Login depuis React

axios.post('/login', {
  email: 'user@test.com',
  password: 'password'
}, {
  withCredentials: true
})


---

4️⃣ Auth avec Sanctum (indispensable avec React)

Dans config/fortify.php :

'guard' => 'web',

Dans config/sanctum.php :

'stateful' => [
    'localhost',
    '127.0.0.1',
    'localhost:3000',
],


---

5️⃣ Middleware API protégée

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


---

❌ Ce qu’il ne faut PAS faire

❌ Aller sur http://localhost/login
❌ S’attendre à une page HTML
❌ Activer views = true


---

✅ Solution 2 — Si tu veux VRAIMENT une page /login

Alors Fortify n’est pas suffisant
Il faut Laravel Breeze ou Jetstream

Package UI

Fortify ❌ Non
Breeze ✅ Simple
Jetstream ✅ Avancé



---

🔥 Résumé clair

✔ Fortify = Backend auth uniquement

✔ React gère les formulaires

✔ Auth via POST /login

❌ Pas de pages HTML



---

Si tu veux, je peux te montrer :

🔐 Auth React + Fortify + Sanctum

🔄 Refresh session

📱 Auth mobile

🔑 JWT alternative


Dis-moi 👍











Breeze.

Laravel Jetstream
Laravel Breeze offre une solution simple et minimaliste pour créer une application Laravel, tandis que Jetstream enrichit ces fonctionnalités avec des options plus robustes et des technologies front-end supplémentaires. Pour les débutants en Laravel, nous recommandons de se familiariser avec Laravel Breeze avant de passer à Laravel Jetstream.

Jetstream propose une structure d'application élégante pour Laravel, incluant la connexion, l'inscription, la vérification d'adresse e-mail, l'authentification à deux facteurs, la gestion des sessions, la prise en charge des API via Laravel Sanctum et la gestion d'équipe (optionnelle). Conçu avec Tailwind CSS , Jetstream vous permet de choisir entre une structure frontend basée sur Livewire ou Inertia .

La documentation complète pour l'installation de Laravel Jetstream se trouve dans la documentation officielle de Jetstream .



Laravel Breeze
Laravel Breeze est une implémentation minimale et simple de toutes les fonctionnalités d'authentification de Laravel , notamment la connexion, l'inscription, la réinitialisation du mot de passe, la vérification de l'adresse e-mail et la confirmation du mot de passe. De plus, Breeze inclut une page de profil simplifiée permettant à l'utilisateur de modifier son nom, son adresse e-mail et son mot de passe.

La couche de présentation par défaut de Laravel Breeze est composée de modèles Blade simples stylisés avec Tailwind CSS . De plus, Breeze propose des options de génération de code basées sur Livewire ou Inertia , avec la possibilité d'utiliser Vue ou React pour la génération de code basée sur Inertia.


Bootcamp Laravel
Si vous débutez avec Laravel, n'hésitez pas à vous inscrire au Bootcamp Laravel . Ce bootcamp vous guidera pas à pas dans la création de votre première application Laravel avec Breeze. C'est une excellente façon de découvrir tout ce que Laravel et Breeze ont à offrir.

Installation
Vous devez d'abord créer une nouvelle application Laravel . Si vous utilisez l' installateur Laravel , l'installation de Laravel Breeze vous sera proposée. Sinon, suivez les instructions d'installation manuelle ci-dessous.

Si vous avez déjà créé une nouvelle application Laravel sans kit de démarrage, vous pouvez installer manuellement Laravel Breeze à l'aide de Composer :

composer require laravel/breeze --dev
Une fois le package Laravel Breeze installé par Composer, exécutez la breeze:installcommande Artisan. Cette commande déploie les vues d'authentification, les routes, les contrôleurs et les autres ressources dans votre application. Laravel Breeze déploie l'intégralité de son code dans votre application, vous offrant ainsi un contrôle et une visibilité complets sur ses fonctionnalités et son implémentation.

La breeze:installcommande vous demandera de choisir votre stack frontend et votre framework de test préférés :

php artisan breeze:install
 
php artisan migrate
npm install
npm run dev


Brise et Lame
La pile par défaut de Breeze est la pile Blade, qui utilise des modèles Blade simples pour le rendu de l'interface utilisateur de votre application. Vous pouvez installer la pile Blade en exécutant la breeze:installcommande sans argument supplémentaire et en sélectionnant la pile Blade pour l'interface utilisateur. Une fois la structure de base de Breeze installée, vous devez également compiler les ressources de l'interface utilisateur de votre application.

php artisan breeze:install
 
php artisan migrate
npm install
npm run dev
/loginEnsuite, vous pouvez accéder aux URL de votre application /registerdans votre navigateur web. Toutes les routes de Breeze sont définies dans le routes/auth.phpfichier.

Pour en savoir plus sur la compilation du CSS et du JavaScript de votre application, consultez la documentation Vite de Laravel .

Breeze et Livewire
Laravel Breeze propose également Livewire , un outil puissant pour créer des interfaces utilisateur front-end dynamiques et réactives en utilisant uniquement PHP.

Livewire est parfaitement adapté aux équipes qui utilisent principalement des modèles Blade et qui recherchent une alternative plus simple aux frameworks SPA basés sur JavaScript comme Vue et React.

Pour utiliser la pile Livewire, vous pouvez sélectionner la pile frontale Livewire lors de l'exécution de la breeze:installcommande Artisan. Une fois l'échafaudage Breeze installé, vous devez exécuter les migrations de votre base de données :

php artisan breeze:install
 
php artisan migrate


Breeze et React / Vue
Laravel Breeze propose également une génération de code React et Vue via une implémentation frontend Inertia . Inertia permet de créer des applications React et Vue monopages modernes utilisant le routage et les contrôleurs côté serveur classiques.



Inertia vous permet de profiter de la puissance front-end de React et Vue, combinée à l'incroyable productivité back-end de Laravel et à la compilation ultra-rapide de Vite . Pour utiliser une configuration Inertia, vous pouvez sélectionner les architectures front-end Vue ou React lors de l'exécution de la breeze:installcommande Artisan.

Lors du choix de la pile logicielle Vue ou React pour le frontend, l'installateur de Breeze vous demandera également si vous souhaitez utiliser le rendu côté serveur (SSR) Inertia ou TypeScript. Une fois la structure de base de Breeze installée, vous devrez également compiler les ressources frontend de votre application.

php artisan breeze:install
 
php artisan migrate
npm install
npm run dev
/loginEnsuite, vous pouvez accéder aux URL de votre application /registerdans votre navigateur web. Toutes les routes de Breeze sont définies dans le routes/auth.phpfichier.


Breeze et Next.js / API
Laravel Breeze peut également générer une API d'authentification prête à authentifier les applications JavaScript modernes, telles que celles utilisant Next.js , Nuxt et autres. Pour commencer, sélectionnez la pile API souhaitée lors de l'exécution de la breeze:installcommande Artisan :

php artisan breeze:install
 
php artisan migrate
Lors de l'installation, Breeze ajoutera une FRONTEND_URLvariable d'environnement au fichier de votre application .env. Cette URL doit correspondre à l'URL de votre application JavaScript. Cela se produit généralement http://localhost:3000lors du développement local. De plus, vous devez vous assurer que votre variable d'environnement APP_URLest définie sur <URL_par_défaut> http://localhost:8000, qui est l'URL par défaut utilisée par la servecommande Artisan.

Implémentation de référence Next.js
Enfin, vous pouvez associer ce backend au frontend de votre choix. Une implémentation de référence Next.js du frontend Breeze est disponible sur GitHub . Ce frontend, maintenu par Laravel, propose la même interface utilisateur que les architectures Blade et Inertia traditionnelles fournies par Breeze.










Laravel-permission
- `laracasts.com` propose des milliers de tutoriels vidéo sur des sujets variés en anglais










Voici le guide complet pour Laravel, qui fonctionne différemment de Symfony.

---

## Différence clé avec Symfony

Laravel sort une version majeure tous les six mois (février et août), tandis que les versions mineures peuvent sortir chaque semaine et ne doivent jamais contenir de breaking changes. Contrairement à Symfony, **chaque version majeure peut avoir des breaking changes**, donc chaque upgrade mérite attention.

---

## Mise à jour mineure (ex: 12.3 → 12.8)

C'est transparent — Composer le gère automatiquement si ta contrainte est `^12.0` :

```bash
composer update laravel/framework --with-all-dependencies
php artisan optimize:clear
```

Rien d'autre n'est nécessaire pour les mineures.

---

## Mise à jour majeure (ex: 11 → 12, ou 12 → 13)

### 1. Vérifier les prérequis PHP

Laravel 13 requiert PHP 8.3 minimum. Vérifie ta version avant toute modification pour éviter des erreurs Composer confuses.

```bash
php -v
```

### 2. Consulter le guide officiel

Chaque version a sa page dédiée sur `laravel.com/docs/X.x/upgrade` qui liste **tous les breaking changes classés par impact** (High / Medium / Low). **C'est la première chose à lire.**

### 3. Mettre à jour `composer.json`

```json
"require": {
    "php": "^8.3",
    "laravel/framework": "^13.0",
    "laravel/tinker": "^2.10",
    "phpunit/phpunit": "^12.0"
}
```

### 4. Lancer la mise à jour

Le flag `--with-all-dependencies` est important — sans lui, les dépendances transitives peuvent rester sur d'anciennes versions et provoquer des conflits difficiles à déboguer.

```bash
composer update laravel/framework --with-all-dependencies
```

### 5. Vider tous les caches

```bash
php artisan optimize:clear
php artisan package:discover
php artisan migrate
```

### 6. Vérifier les packages tiers

```bash
composer why-not laravel/framework ^13.0
```

Pour la plupart des gros packages (Filament, Livewire, Inertia, Spatie) le support arrive le jour même ou peu après. Les petits packages peuvent avoir besoin d'un peu plus de temps.

---

## Upgrade en plusieurs sauts (ex: 10 → 12)

Passe une version à la fois. Une fois l'environnement stable sur Laravel 11, procède vers Laravel 12 en suivant les mêmes étapes — en recommençant proprement :

```bash
rm composer.lock
rm -rf vendor
composer require laravel/framework:^12.0 --update-with-all-dependencies
```

---

## Outil recommandé : Laravel Shift

Laravel Shift est mentionné directement dans la documentation officielle comme outil pour automatiser les upgrades. C'est un service payant (quelques dollars par upgrade) qui applique automatiquement les changements de code nécessaires — très utile pour les gros projets.

---

## Résumé comparatif Symfony vs Laravel

| | Symfony | Laravel |
|---|---|---|
| Cycle | 6 mois (minor) / 2 ans (LTS) | 6 mois (major) |
| Breaking changes | Seulement en majeur | À chaque majeur |
| Outil d'upgrade | `composer recipes:update` | Laravel Shift |
| Stratégie | Passer par la dernière LTS | Monter version par version |
| Dépréciations | Warnings en advance | Fichier UPGRADE-X.md |












Laravel Boost sert à améliorer le développement assisté par IA dans les projets Laravel.
C’est un package officiel de Laravel qui aide des outils comme Cursor, Claude Code, Copilot ou PhpStorm AI à mieux comprendre ton application Laravel. ([Laravel][1])

Concrètement, Laravel Boost permet à l’IA de :

* comprendre la structure de ton projet Laravel,
* connaître les conventions Laravel modernes,
* lire les routes, modèles, migrations et configs,
* accéder à la documentation Laravel adaptée à ta version,
* inspecter la base de données,
* lire les logs et erreurs,
* générer du code plus propre et plus cohérent avec Laravel. ([Laravel][2])

Par exemple, avec Boost, une IA peut :

* générer un CRUD conforme aux bonnes pratiques Laravel,
* créer des tests Pest/PHPUnit correctement,
* utiliser les conventions Eloquent modernes,
* éviter des méthodes obsolètes ou “hallucinées”. ([Laravel][1])

Installation typique :

```bash
composer require laravel/boost --dev
php artisan boost:install
```

Puis tu le connectes à ton assistant IA (Cursor, Claude Code, etc.). ([Laravel][2])

Dans ton cas — vu que tu développes une application de transport avec Laravel et API Platform/Symfony côté backend — Laravel Boost peut être très utile si tu utilises un agent IA pour :

* générer des ressources,
* créer des processors/services,
* écrire des tests,
* gérer Eloquent,
* ou maintenir une architecture cohérente.

La communauté Laravel trouve surtout que Boost :

* réduit les hallucinations des IA,
* améliore la qualité du code généré,
* et aide les IA à coder “à la manière Laravel”. ([reddit.com][3])

[1]: https://blog.laravel.com/announcing-laravel-boost?utm_source=chatgpt.com "Announcing Laravel Boost - Laravel"
[2]: https://laravel.com/docs/12.x/boost?utm_source=chatgpt.com "Laravel Boost | Laravel 12.x - The clean stack for Artisans and agents"
[3]: https://www.reddit.com/r/laravel/comments/1myb0d2?utm_source=chatgpt.com "Boosting Laravel Boost"















J'ai :

```
PS C:\Users\adamo\Documents\Web\Laravel> composer install --ignore-platform-req=ext-pcntl --ignore-platform-req=ext-posix
Installing dependencies from lock file (including require-dev)
Verifying lock file contents can be installed on current platform.
Your lock file does not contain a compatible set of packages. Please run composer update.

  Problem 1
    - cocur/slugify is locked to version v4.6.0 and an update of this package was not requested.
    - cocur/slugify v4.6.0 requires php ~8.0.0 || ~8.1.0 || ~8.2.0 || ~8.3.0 || ~8.4.0 -> your php version (8.5.8) does not satisfy that requirement.
  Problem 2
    - league/oauth2-server is locked to version 9.2.0 and an update of this package was not requested.
    - league/oauth2-server 9.2.0 requires php ~8.1.0 || ~8.2.0 || ~8.3.0 || ~8.4.0 -> your php version (8.5.8) does not satisfy that requirement.
  Problem 3
    - nette/schema is locked to version v1.3.2 and an update of this package was not requested.
    - nette/schema v1.3.2 requires php 8.1 - 8.4 -> your php version (8.5.8) does not satisfy that requirement.
  Problem 4
    - nette/utils is locked to version v4.0.7 and an update of this package was not requested.
    - nette/utils v4.0.7 requires php 8.0 - 8.4 -> your php version (8.5.8) does not satisfy that requirement.
  Problem 5
    - phpdocumentor/reflection is locked to version 6.3.0 and an update of this package was not requested.
    - phpdocumentor/reflection 6.3.0 requires php 8.1.*|8.2.*|8.3.*|8.4.* -> your php version (8.5.8) does not satisfy that requirement.
  Problem 6
    - sabberworm/php-css-parser is locked to version v8.9.0 and an update of this package was not requested.
    - sabberworm/php-css-parser v8.9.0 requires php ^5.6.20 || ^7.0.0 || ~8.0.0 || ~8.1.0 || ~8.2.0 || ~8.3.0 || ~8.4.0 -> your php version (8.5.8) does not satisfy that requirement.
  Problem 7
    - dompdf/php-svg-lib is locked to version 1.0.0 and an update of this package was not requested.
    - dompdf/php-svg-lib 1.0.0 requires sabberworm/php-css-parser ^8.4 -> satisfiable by sabberworm/php-css-parser[v8.9.0].
    - sabberworm/php-css-parser v8.9.0 requires php ^5.6.20 || ^7.0.0 || ~8.0.0 || ~8.1.0 || ~8.2.0 || ~8.3.0 || ~8.4.0 -> your php version (8.5.8) does not satisfy that requirement.
```



Les deux extensions ne posent plus problème. Il ne reste que l'incompatibilité avec **PHP 8.5.8**, et aucune option de `composer install` ne la règle proprement : ton PHP actuel est toujours en 8.5, et le lock contient des paquets qui refusent cette version. Il faut changer de version de PHP.

## Installer PHP 8.4 sous Windows

Ton PHP actuel est dans `C:\Users\adamo\Documents\Php`. Voici comment le remplacer par une 8.4 :

1. Télécharge la dernière **PHP 8.4, version x64 Non Thread Safe (NTS), en zip** sur https://windows.php.net/download/
2. Extrais-la dans un nouveau dossier, par exemple `C:\Users\adamo\Documents\Php84`
3. Dans ce dossier, copie `php.ini-development` en `php.ini`, puis active les extensions dont Laravel a besoin en retirant le `;` devant ces lignes : `extension=curl`, `extension=fileinfo`, `extension=mbstring`, `extension=openssl`, `extension=pdo_mysql` (ou `pdo_sqlite`), `extension=zip`, ainsi que les autres que ton ancien `php.ini` activait (`gd`, `intl`…). Le plus simple est de comparer avec ton ancien fichier.
4. Dans les variables d'environnement Windows (`Path`), remplace `C:\Users\adamo\Documents\Php` par le nouveau dossier.
5. **Ferme et rouvre ton terminal**, puis vérifie la version :

```bash
php -v
```

Tu dois voir `PHP 8.4.x`. Relance ensuite :

```bash
composer install --ignore-platform-req=ext-pcntl --ignore-platform-req=ext-posix
```

Si tu dois jongler souvent entre plusieurs versions de PHP, **Laravel Herd** (gratuit sous Windows) le fait en un clic et évite toutes ces manipulations.

## Solution rapide (mais risquée)

Si tu veux juste avancer tout de suite sans changer de PHP :

```bash
composer install --ignore-platform-req=ext-pcntl --ignore-platform-req=ext-posix --ignore-platform-req=php
```

L'installation passera. Mais ces paquets n'ont pas été validés pour PHP 8.5, donc tu pourrais rencontrer des avertissements de dépréciation, voire des bugs. Ça peut dépanner, mais PHP 8.4 reste la vraie solution.








Ton erreur a deux causes distinctes.

## 1. Ta version de PHP est trop récente (problèmes 1, 3 à 8)

Tu utilises **PHP 8.5.8**, mais le `composer.lock` fige des versions de paquets qui déclarent explicitement ne supporter que PHP **jusqu'à 8.4** (par exemple `cocur/slugify v4.6.0` exige `~8.0.0 || ... || ~8.4.0`). Composer refuse donc d'installer ces versions verrouillées sur ton PHP.

C'est courant : le projet a été développé (et le lock généré) sous PHP 8.4 ou antérieur, et ces paquets n'avaient pas encore été validés pour 8.5.

## 2. L'extension `pcntl` est manquante (problème 2)

`laravel/horizon` exige `ext-pcntl`, une extension de gestion de processus **propre aux systèmes Unix : elle n'existe pas sous Windows**. L'activer dans ton `php.ini` est donc impossible.

## Solutions

**Option recommandée : utiliser PHP 8.4.** C'est sûrement la version utilisée par le reste de l'équipe ou en production. Installe PHP 8.4, ou utilise un outil comme Laravel Herd qui permet de changer de version facilement. Ensuite, ignore `pcntl` puisque Windows ne peut pas l'avoir :

```bash
composer install --ignore-platform-req=ext-pcntl
```

Horizon ne pourra simplement pas tourner sous Windows natif, ce qui est sans conséquence si tu n'en as pas besoin en local.

**Alternative : mettre à jour les dépendances.** Les versions récentes de ces paquets supportent peut-être PHP 8.5 :

```bash
composer update --ignore-platform-req=ext-pcntl
```

Attention, cela modifie le `composer.lock`. Si tu travailles en équipe, ce n'est pas à faire à la légère, car tout le monde héritera de ces nouvelles versions. De plus, il n'est pas garanti que tous les paquets aient déjà une version compatible avec 8.5.

**Option la plus robuste : WSL2 ou Docker (Laravel Sail).** Tu travailles alors dans un environnement Linux avec la bonne version de PHP. `pcntl` est disponible et Horizon fonctionne normalement.

Évite en revanche `--ignore-platform-reqs` (au pluriel) pour forcer l'installation sous PHP 8.5. Ça passera, mais tu risques des erreurs ou des avertissements de dépréciation à l'exécution.










Pourquoi j'ai l'erreur :

```
PS C:\Users\adamo\Documents\Web\Laravel> npm install
npm error code EALLOWGIT
npm error Fetching packages of type "git" have been disabled
npm error Refusing to fetch "jsonwebtoken@git+ssh://git@github.com/auth0/node-jsonwebtoken.git#bc28861f1fa981ed9c009e29c044a19760a0b128"
npm error A complete log of this run can be found in: C:\Users\adamo\AppData\Local\npm-cache\_logs\2026-11-05T17_01_43_439Z-debug-0.log
```


Ce n'est pas lié à PHP cette fois. Ton projet dépend de `jsonwebtoken` via une **URL Git** (un commit précis du dépôt GitHub d'auth0) au lieu d'une version publiée sur le registre npm. Or ta version de npm refuse désormais de télécharger des dépendances depuis Git. Ce comportement a été introduit pour des raisons de sécurité : une dépendance Git peut exécuter du code arbitraire à l'installation et échappe aux vérifications du registre.

## Solution recommandée : utiliser la version du registre

Commence par trouver d'où vient cette dépendance en cherchant `node-jsonwebtoken.git` dans `package.json` et `package-lock.json`.

Si elle se trouve directement dans ton **`package.json`**, remplace l'URL Git par une version publiée :

```json
"jsonwebtoken": "^9.0.2"
```

Si elle n'apparaît que dans le **`package-lock.json`**, c'est une dépendance indirecte. Ajoute alors un `overrides` dans `package.json` pour forcer la version du registre :

```json
"overrides": {
    "jsonwebtoken": "^9.0.2"
}
```

Dans les deux cas, relance ensuite `npm install`. Le lock sera régénéré avec la bonne source, et c'est ce changement qu'il faudra commiter.

Vérifie au passage pourquoi le projet pointait sur un commit précis : quelqu'un avait peut-être besoin d'un correctif pas encore publié à l'époque. Dans ce cas, teste que tout fonctionne toujours avec la version du registre.

## Solution rapide : réautoriser Git

Tu peux aussi réactiver les dépendances Git pour cette installation :

```bash
npm install --allow-git=all
```

Les valeurs acceptées peuvent varier selon ta version de npm ; `npm help config` te donnera la liste exacte.

Attention, l'URL est en `git+ssh://`. Il te faudra donc une **clé SSH configurée sur ton compte GitHub**, sinon l'installation échouera avec une erreur d'authentification. C'est une raison de plus de préférer la version du registre.


















**Mcp** `modelcontextprotocol.io` : 
- La 1ère étape pour que notre serveur devient un serveur `mcp`, il faut repondre à une requête de type POST, `Documentation` - `Architecture` :
```
{
  "jsonrpc": "2.0",
  "id": 1,
  "method": "server/discover",
  "params": {
    "_meta": {
      "io.modelcontextprotocol/protocolVersion": "2026-07-28",
      "io.modelcontextprotocol/clientInfo": {
        "name": "example-client",
        "version": "1.0.0"
      },
      "io.modelcontextprotocol/clientCapabilities": {
        "elicitation": {}
      }
    }
  }
}
```
Là c'est du `jsonrpc` qui est un protocole ou on a toujours une méthode et des paramètres c'est ce qui permet d'appeler des fonctions à distance, et notre objectif est de fournir la reponse suivante :
```
{
  "jsonrpc": "2.0",
  "id": 1,
  "result": {
    "resultType": "complete",
    "supportedVersions": ["2026-07-28"],
    "capabilities": {
      "tools": {
        "listChanged": true
      },
      "resources": {}
    },
    "_meta": {
      "io.modelcontextprotocol/serverInfo": {
        "name": "example-server",
        "version": "1.0.0"
      }
    },
    "ttlMs": 3600000,
    "cacheScope": "public"
  }
}
```
- Pour tester un `mcp` on n'a pas forcement de besoin d'une `ia` vu qu'on peut utiliser un `debugger` ou inspecteur qu'on peut utiliser, dans `Documentation` - `Developer tools` - `Inspector`
    > # Lancez l'interface utilisateur web et connectez-vous à un serveur stdio local.
    npx @modelcontextprotocol/inspector node path/to/server/index.js
    # Ou effectuez un déploiement sans cible et ajoutez des serveurs depuis l’interface utilisateur.
    npx @modelcontextprotocol/inspector :: ce qu'on a fais
- Va démarrer un serveur et nous fournir une url, sur l'interface on vas choisir le type de transport(nous `Streamable HTTP`), puis on l'édite et dans `URL` on met notre endpoint `http://127.0.0.1:8000/mcp` et on appuie sur connecté, si on a une erreur concernant une clé d'authentification il faut que dans la partie `Configuration` - `Proxy Session Token` de l'interface on met le token d'authentification affiché en console lorsqu'on a fais la commande `npx @model..` ex: `bd64a371e70f9117fb42b45663ec3f186e8d630d3792f8d122c0fa0003777232` mais par défaut il est automatiquement mis dans l'url donc on a rien à faire à ce niveau
- Une fois connecté on verra les onglets des choses qu'on a préciser que notre mcp va supporté [`resources` - `tools`] via `result` - `capabilities`, on a plusieurs outils que notre mcp peut produire
    > La partie `resources` permet de lister des documents qui pourront être lu par l'ia
        > La 1ère étape est d'avoir une sorte de point d'entrée qui permet de lister les ressources, plus d'informations dans `Specification` - `Resources`, on verra les capacités qu'on doit avoir pour supporter le système de ressource puis un exemple de requête.. `"method": "resources/list"` le type de requête, `"params": { "cursor": "optional-cursor-value"}` qui sert surtout à la pagination
            ``` Request
            {
                "jsonrpc": "2.0",
                "id": 1,
                "method": "resources/list",
                "params": {
                    "cursor": "optional-cursor-value"
                }
            }
            ``` Response
            ```
            {
                "jsonrpc": "2.0",
                "id": 1,
                "result": {
                    "resultType": "complete",
                    "resources": [
                        {
                            "uri": "file:///project/src/main.rs",
                            "name": "main.rs",
                            "title": "Rust Software Application Main File",
                            "description": "Primary application entry point",
                            "mimeType": "text/x-rust",
                            "icons": [
                                {
                                    "src": "https://example.com/rust-file-icon.png",
                                    "mimeType": "image/png",
                                    "sizes": ["48x48"]
                                }
                            ]
                        }
                    ],
                    "nextCursor": "next-page-cursor",
                    "ttlMs": 300000,
                    "cacheScope": "public"
                }
            }
            ``` etc... voir doc, puis `MCPController`
        > Pour tester, dans l'interface on clique sur `Lister les ressources` il verra nos ressources ex `stations.md` et lorsqu'on va cliqué il va essayer de lire la ressource via une requête `resources/read` en lui passant en paramètre l'uri du fichier qu'il veut lire
        > ...
    > !! `tools` !! à l'ia d'intéroger notre système en lui passant des paramètres pour faire des opérations
        > Pour l'activer le support `MCPController` - `initialize` - `capabilities`, plus d'informations dans la doc `Specification` - `Tools`, on.. `MCPController` - `'tools/list'`, après ça l'ia va savoir comment elle doit appeler l'outil et si on se rend sur l'inspecteur(mcp debug) puis on clique sur notre outil on verra qu'il a utilisé les `inputSchema` pour générer les éléments qui vont permettre de faire la requête et il faudra être capable de repondre à la demande qui sera faite via la méthode `Specification` - `Tools` - `tools/call` en indiquant le nom de l'outil et les arguments qu'on va lui passé, dans `MCPController` - `findPath` puis sur l'interface quand on fait la requête il nous donne le résultat
        > Pour tester dans le cadre de `vscode` on crée un fichier `.vscode/mcp.json` puis on ajoute notre serveur mcp, puis dans la fenêtre de l'agent copilote on ajoute au niveau du contexte notre outil et lui demander quelque chose du genre(Donne moi les stations entre Perols et Gare) et l'agent saura qu'il doit utilisé mon outil `path_find` puis va lui passer les paramètres, pour `Gemini` il faut `.gemini/settings.json`.. le format pour déclarer les serveurs mcp dépend d'une ia à un autre
        > Ici on a fait les opérations en terme de lecture mais on peut en faire en terme d'écriture, l'a à travers un outil pourrait écrire des informations
    > !! `prompts` !! de générer des prompts, des sortes de templates de prompts qu'on peut avoir :: permet d'aider les utilisateurs à faire un prompt simple
        > Va fonctionner de la même manière, on.. une 1ère requête qui va listé les prompts ensuite une 2nd qui va permettre d'en récupérer 1 en particulier `Specification` - `Prompts`, `capabilities`.. pour supporter, `prompts/list` pour lister les prompts (si on se rend sur l'interface mcp debug on pourra les listés).. enfin il va falloir repondre à une requête `prompts/get` qui permet de récupérer un prompt en particulier
        > Pour tester dans `vsocde`, dans la fenêtre de l'agent on verra les prompts dans `requêtes`

- Voici les 3 fonctionnalités principales qu'on va avoir dans un mcp à l'heure actuelle, les outils qui vont permettre à l'ia d'appeller et de recevoir des informations, les ressources !! à l'ia de consulter des documents et les prompts pour aider les utilisateurs.. On a aussi une partie notification ou notre serveur peut envoyer des notifications au client pour l'informer de certaines choses comme par ex du faite que la liste à changer et de nouveaux outils sont disponible. Il y'a aussi une partie qui est expérimental `Specification` - `Elicitation` qui permet à un autre serveur d'intérompre le modèle d'ia et de poser des questions, ça permet de faire un petit aller retour et d'obtenir des informations sur l'utilisateur pour ensuite continuer
- L'avantage du mcp est qu'il permet à une ia d'obtenir des informations précises pour ensuite pouvoir les reformatés et les données à l'utilisateur, ce n'est pas des données qu'il invente mais il les recupère directement depuis notre serveur
- On l'a fait manuellement mais il y'a des packages toute faite :
    > Laravel Mcp `composer require laravel/mcp` : Là ou on se contente juste de déclarer les outils, ressources et c'est lui qui va se charger de repondre correctement aux différentes requêtes qui va être faite par les clients
    > symfony/mcp-bundle Pour symfony
- Concernant le principe du mcp, il faut quand même faire attention vu qu'il faut faire confiance aux serveurs mcp qu'on veut utiliser, le problème est que dans les reponses qui peuvent être donnée on peut imaginer que des mauvais acteurs se mette à injectés des prompts dangereux ! Par contre on peut s'imaginer sur notre site web avoir des agents qui vont branché à certaines api et pouvoir faire des opérations spécifiques





Pourquoi la partie resources/templates/list à l'erreur suivante sur mcp debugger ! :

Request failed without a response
Unexpected content type: text/html; charset=UTF-8




C'est exactement le problème du `switch` sans cas `default` dont on parlait. Ton controller ne gère pas la méthode `resources/templates/list`, donc `entry()` ne renvoie rien. Laravel transforme ce `null` en une réponse `200` avec un corps vide et le `Content-Type` par défaut, `text/html; charset=UTF-8`. L'inspecteur attend du JSON, d'où l'erreur « Unexpected content type ».

Tu as deux façons de corriger, et l'idéal est de faire les deux.

D'abord, gérer explicitement la méthode. Si tu n'as pas de modèles de ressources (des URI paramétrées comme `trameway://stations/{nom}`), il suffit de renvoyer une liste vide :

```php
case 'resources/templates/list':
    return [
        'jsonrpc' => '2.0',
        'id'      => $request->input('id'),
        'result'  => [
            'resourceTemplates' => [],
        ],
    ];
```

Ensuite, ajouter le `default` pour que toute méthode inconnue renvoie une vraie erreur JSON-RPC au lieu d'une réponse vide. Tu ne retomberas plus sur ce type d'erreur à chaque nouvelle méthode appelée par le client :

```php
default:
    if ($request->input('id') === null) {
        return response('', 202); // notification : pas de réponse attendue
    }
    return [
        'jsonrpc' => '2.0',
        'id'      => $request->input('id'),
        'error'   => [
            'code'    => -32601,
            'message' => "Method not found: $method",
        ],
    ];
```

Deux petites choses repérées en passant dans ton code. Dans la description du paramètre `end`, `"Station d'\arrivée"` contient un antislash en trop : `\a` n'est pas une séquence d'échappement valide en PHP, donc l'antislash apparaîtra tel quel dans le texte. Écris simplement `"Station d'arrivée"`. Et dans `resourcesRead`, `"- {$post}"` convertit le modèle entier en JSON. Si tes posts ont un champ comme `name` ou `title`, `"- {$post->name}"` donnera un markdown bien plus lisible pour l'IA.





Un bon emplacement dans Laravel est le dossier `storage/app`, par exemple :

```
storage/app/mcp/stations.md
```

Ensuite, il te faut un handler pour `resources/read`. Ajoute ce cas dans ton `switch` :

```php
case 'resources/read':
    return $this->resourcesRead($request);
```

Et la méthode correspondante :

```php
private function resourcesRead(Request $request)
{
    $id  = $request->input('id');
    $uri = $request->input('params.uri');

    // Association URI -> fichier réel
    $resources = [
        'file:///stations.md' => storage_path('app/mcp/stations.md'),
    ];

    if (!isset($resources[$uri]) || !file_exists($resources[$uri])) {
        return [
            'jsonrpc' => '2.0',
            'id'      => $id,
            'error'   => [
                'code'    => -32002,
                'message' => "Resource not found: $uri",
            ],
        ];
    }

    return [
        'jsonrpc' => '2.0',
        'id'      => $id,
        'result'  => [
            'contents' => [
                [
                    'uri'      => $uri,
                    'mimeType' => 'text/markdown',
                    'text'     => file_get_contents($resources[$uri]),
                ],
            ],
        ],
    ];
}
```

La table de correspondance `$resources` est importante pour la sécurité : ne construis jamais le chemin directement à partir de l'URI reçue (du genre `storage_path('app/mcp/' . $uri)`), sinon un client pourrait demander `../../.env` et lire des fichiers sensibles.

Petit conseil au passage : le schéma `file://` laisse penser qu'il s'agit d'un vrai fichier sur la machine du client. Comme c'est une ressource propre à ton serveur, tu peux utiliser un schéma personnalisé, plus parlant, comme `trameway://stations`. Il faudra juste mettre la même URI dans `resourcesList` et dans la table de `resourcesRead`. D'ailleurs, rien ne t'oblige à passer par un fichier : tu pourrais générer le markdown à la volée depuis ta base de données ou une API de transports, le client ne verra pas la différence.








En relisant ton controller, j'ai repéré trois bugs qui vont te tomber dessus prochainement.

Le premier concerne les `switch` imbriqués dans `tools/call` et `prompts/get`. Ils n'ont pas de `break` ni de `default`, donc si le nom de l'outil est inconnu, l'exécution « tombe » dans le cas suivant : un appel à un outil inexistant renverrait la liste des prompts ! Ajoute un `default` qui renvoie une erreur dans chaque `switch` interne.

Le troisième touche tous tes appels avec `...$params['arguments']` : si le client envoie un argument en trop ou mal nommé, PHP lève une erreur « Unknown named parameter » et ton serveur répond avec une page d'erreur HTML. Pour un serveur qui reçoit des données générées par une IA, il est plus sûr d'extraire les arguments explicitement (`$args['start'] ?? null`) et de renvoyer un résultat avec `isError: true` quand ils sont invalides.



Voici une proposition. L'idée est de ne plus passer les arguments avec `...` mais de transmettre le tableau tel quel, puis de valider chaque argument dans la méthode de l'outil. J'ajoute aussi deux petites méthodes utilitaires pour éviter de répéter la structure des erreurs partout.

**La méthode `entry`**

```php
public function entry(Request $request)
{
    Log::info((string) $request->getContent());

    $method = $request->input('method');
    $params = $request->input('params', []);
    $id     = $request->input('id');

    // Notification (pas d'id) : on accuse réception sans corps
    if ($id === null) {
        return response('', 202);
    }

    switch ($method) {
        case 'initialize':
            return $this->initialize($request);
        case 'resources/list':
            return $this->resourcesList($request);
        case 'resources/read':
            return $this->resourcesRead($request, $params['uri'] ?? '');
        case 'resources/templates/list':
            return [
                'jsonrpc' => '2.0',
                'id'      => $id,
                'result'  => ['resourceTemplates' => []],
            ];
        case 'tools/list':
            return $this->toolsList($request);
        case 'tools/call':
            $name = $params['name'] ?? null;
            $args = $params['arguments'] ?? [];
            switch ($name) {
                case 'path_find':
                    return $this->findPath($request, $args);
                case 'time_find':
                    return $this->findTimes($request, $args);
                default:
                    return $this->jsonRpcError($id, -32602, "Unknown tool: $name");
            }
        case 'prompts/list':
            return $this->promptsList($request);
        case 'prompts/get':
            $name = $params['name'] ?? null;
            $args = $params['arguments'] ?? [];
            switch ($name) {
                case 'path_prompt':
                    return $this->promptsGet($request, $name, $args);
                default:
                    return $this->jsonRpcError($id, -32602, "Unknown prompt: $name");
            }
        case 'ping':
            return ['jsonrpc' => '2.0', 'id' => $id, 'result' => new \stdClass()];
        default:
            return $this->jsonRpcError($id, -32601, "Method not found: $method");
    }
}
```

Chaque `switch` interne se termine maintenant par un `default` qui fait un `return`, donc plus aucune exécution ne peut « tomber » dans le cas suivant.

**Les deux méthodes utilitaires**

```php
// Erreur de protocole : méthode, outil ou prompt inconnu
private function jsonRpcError($id, int $code, string $message): array
{
    return [
        'jsonrpc' => '2.0',
        'id'      => $id,
        'error'   => ['code' => $code, 'message' => $message],
    ];
}

// Erreur d'exécution d'un outil : l'IA la lit et peut corriger son appel
private function toolError($id, string $message): array
{
    return [
        'jsonrpc' => '2.0',
        'id'      => $id,
        'result'  => [
            'content' => [['type' => 'text', 'text' => $message]],
            'isError' => true,
        ],
    ];
}
```

La distinction entre les deux est importante. Un outil inconnu est une erreur de protocole, alors que des arguments invalides sont une erreur d'exécution : en la renvoyant dans `result` avec `isError: true`, l'IA voit le message et peut retenter son appel avec de meilleurs arguments.

**Les outils avec validation**

```php
private function findPath(Request $request, array $args)
{
    $id    = $request->input('id');
    $start = $args['start'] ?? null;
    $end   = $args['end'] ?? null;

    if (!is_string($start) || trim($start) === '' || !is_string($end) || trim($end) === '') {
        return $this->toolError($id, 'Les arguments "start" et "end" sont requis et doivent être des noms de stations.');
    }

    // $stations = Station::shortestPath($start, $end);
    $content = [
        'stations' => [
            ['name' => 'Port Marianne', 'line' => 1, 'id' => 12],
            ['name' => 'Comédie',       'line' => 1, 'id' => 18],
        ],
    ];

    return [
        'jsonrpc' => '2.0',
        'id'      => $id,
        'result'  => [
            'content' => [
                ['type' => 'text', 'text' => json_encode($content, JSON_UNESCAPED_UNICODE)],
            ],
            'structuredContent' => $content,
            'isError' => false,
        ],
    ];
}

private function findTimes(Request $request, array $args)
{
    $id        = $request->input('id');
    $lineId    = $args['line_id'] ?? null;
    $stationId = $args['station_id'] ?? null;

    if (!is_numeric($lineId) || !is_numeric($stationId)) {
        return $this->toolError($id, 'Les arguments "line_id" et "station_id" sont requis et doivent être des nombres.');
    }

    // $times = Station::stationTimes((int) $lineId, (int) $stationId);
    $content = ['times' => ['10:00', '20:05']];

    return [
        'jsonrpc' => '2.0',
        'id'      => $id,
        'result'  => [
            'content' => [
                ['type' => 'text', 'text' => json_encode($content, JSON_UNESCAPED_UNICODE)],
            ],
            'structuredContent' => $content,
            'isError' => false,
        ],
    ];
}
```

Les arguments en trop envoyés par le client sont désormais simplement ignorés au lieu de faire planter PHP. J'ai aussi utilisé `is_numeric` pour `line_id` et `station_id`, ce qui accepte à la fois `3` et `"3"`, au cas où un modèle enverrait le nombre sous forme de chaîne. Au passage, ça corrige une incohérence de ton ancienne signature, qui typait `station_id` en `string` alors que ton schéma le déclare en `number`.













php artisan serve --port=8080




Pourquoi j'ai l'erreur suivante quand j'essaie de connecter l'outil de debug mcp à mon serveur mcp (fait sur Laravel) : 

```
Invalid result for initialize: [
  {
    "expected": "string",
    "code": "invalid_type",
    "path": [
      "protocolVersion"
    ],
    "message": "Invalid input: expected string, received undefined"
  },
  {
    "expected": "object",
    "code": "invalid_type",
    "path": [
      "capabilities",
      "resources"
    ],
    "message": "Invalid input: expected object, received array"
  },
  {
    "expected": "object",
    "code": "invalid_type",
    "path": [
      "serverInfo"
    ],
    "message": "Invalid input: expected object, received undefined"
  }
]
```



L'outil de debug (probablement MCP Inspector) valide la réponse de ton serveur à la requête `initialize` avec un schéma strict, et il signale trois problèmes dans ce que renvoie ton serveur Laravel.

**1. `capabilities.resources` est un tableau au lieu d'un objet**

C'est le piège classique de PHP : un tableau vide `[]` est encodé en JSON comme `[]`, et non comme `{}`. Donc si tu as quelque chose comme :

```php
'capabilities' => [
    'resources' => [],
],
```

ça donne `"resources": []` alors que le protocole attend `"resources": {}`. La solution est de forcer un objet :

```php
'capabilities' => [
    'resources' => new \stdClass(),   // ou (object) []
    'tools'     => new \stdClass(),
],
```

Fais attention à toutes les capabilities vides, pas seulement `resources`.

**2 et 3. `protocolVersion` et `serverInfo` sont absents**

L'inspecteur ne les trouve pas du tout, ce qui suggère que la structure de ta réponse n'est pas celle attendue. Les causes fréquentes avec Laravel sont un `JsonResource` qui enveloppe tout dans une clé `data` (donc `result.data.protocolVersion` au lieu de `result.protocolVersion`), une conversion automatique en snake_case (`protocol_version`, `server_info`) alors que le protocole exige du camelCase, ou simplement des champs oubliés.

Voici à quoi doit ressembler la réponse complète :

```json
{
  "jsonrpc": "2.0",
  "id": 0,
  "result": {
    "protocolVersion": "2025-06-18",
    "capabilities": {
      "resources": {},
      "tools": {}
    },
    "serverInfo": {
      "name": "mon-serveur-laravel",
      "version": "1.0.0"
    }
  }
}
```

Côté PHP, ça donnerait par exemple :

```php
return response()->json([
    'jsonrpc' => '2.0',
    'id'      => $request->input('id'),
    'result'  => [
        'protocolVersion' => $request->input('params.protocolVersion', '2025-06-18'),
        'capabilities'    => [
            'resources' => new \stdClass(),
            'tools'     => new \stdClass(),
        ],
        'serverInfo' => [
            'name'    => 'mon-serveur-laravel',
            'version' => '1.0.0',
        ],
    ],
]);
```

Pour `protocolVersion`, la bonne pratique est de renvoyer la version demandée par le client si ton serveur la supporte, sinon la version la plus récente que tu gères.

Si ça ne règle pas le problème, colle-moi le JSON brut que renvoie ton serveur (tu peux le voir dans l'onglet réseau de l'inspecteur ou avec un `curl`) et le code qui le génère, je regarderai précisément ce qui cloche.








Voici ce que mon serveur renvoi :

```
    private function initialize(Request $request)
    {
        return [
            "jsonrpc" => "2.0",
            "id" => (int)$request->get('id'), // l'id qu'on aura reçu au niveau de la requête, pour que le client puisse faire le lien entre la requête et la réponse
            "result" => [
                "resultType" => "complete",
                "supportedVersions" => ["2026-07-28"], // Le numéro de version du protocole que le serveur supporte, ici on met la dernière version disponible
                "capabilities" => [ // Les outils qu'on va supporter
                    "tools" => [
                        "listChanged" => false // Permet de dire si la liste va changer ou non dans le futur, 'true' par défaut
                    ],
                    "resources" => [] // !!
                ],
                "_meta" => [
                    "io.modelcontextprotocol/serverInfo" => [ // Pour donner des informations sur le serveur, comme le nom et la version
                        "name" => "trameway-montpellier",
                        "version" => "1.0.0"
                    ]
                ],
                "ttlMs" => 3600000, // !!
                "cacheScope" => "public" // !!
            ]
        ];
    }
```


Ton code explique bien les trois erreurs, et la cause principale est intéressante : ta réponse suit un format différent de celui que l'inspecteur attend.

**Le décalage de version**

Ton serveur renvoie `supportedVersions`, `resultType`, `serverInfo` dans `_meta`, `ttlMs` et `cacheScope`, ce qui correspond visiblement à une version récente du protocole (`2026-07-28`). L'inspecteur, lui, valide la réponse avec le schéma « classique » de `initialize`, qui exige un champ `protocolVersion` (une chaîne) et un objet `serverInfo` directement dans `result`. Il ne trouve ni l'un ni l'autre, d'où les erreurs 1 et 3.

Je dois être transparent : cette version du protocole est postérieure à mes connaissances (qui s'arrêtent à fin juin 2026), donc je ne peux pas te confirmer les détails exacts de ce nouveau format. Mais le message d'erreur montre clairement que ton inspecteur ne le connaît pas, ou pas encore.

Tu as deux options. La première est de mettre à jour l'inspecteur vers une version qui supporte `2026-07-28`, si elle existe (avec `npx @modelcontextprotocol/inspector@latest` par exemple). La seconde, plus robuste puisque beaucoup de clients en circulation utiliseront encore l'ancien format pendant un moment, est de renvoyer les deux formats à la fois. Les champs supplémentaires sont en général ignorés par les clients qui ne les connaissent pas.

**Le tableau vide**

L'erreur 2 vient bien de `"resources" => []`, encodé en `[]` au lieu de `{}`. Mais si ton serveur ne gère pas vraiment les ressources, le mieux est de retirer cette capability : on ne doit déclarer que ce qu'on implémente. Sinon, utilise `new \stdClass()`.

**Version compatible**

```php
private function initialize(Request $request)
{
    $serverInfo = [
        "name"    => "trameway-montpellier",
        "version" => "1.0.0",
    ];

    return [
        "jsonrpc" => "2.0",
        "id"      => $request->input('id'), // renvoyé tel quel
        "result"  => [
            // Format classique, attendu par l'inspecteur
            "protocolVersion" => "2025-06-18",
            "serverInfo"      => $serverInfo,

            // Format récent
            "resultType"        => "complete",
            "supportedVersions" => ["2026-07-28", "2025-06-18"],
            "_meta" => [
                "io.modelcontextprotocol/serverInfo" => $serverInfo,
            ],
            "ttlMs"      => 3600000,
            "cacheScope" => "public",

            "capabilities" => [
                "tools" => [
                    "listChanged" => false,
                ],
                // "resources" retiré, ou new \stdClass() si tu les gères
            ],
        ],
    ];
}
```

Un petit détail au passage : j'ai retiré le cast `(int)` sur l'`id`. En JSON-RPC, l'identifiant peut être une chaîne ou un nombre, et le serveur doit le renvoyer exactement tel qu'il l'a reçu. Si un client envoie `"id": "abc"`, ton cast le transformerait en `0` et le client ne retrouverait plus sa requête.

Si tu veux être plus propre, tu peux aussi lire `$request->input('params.protocolVersion')` pour savoir quelle version le client demande, et ne renvoyer que le format correspondant.








Petite remarque d'abord : le bloc de code à la fin de ton message est vide, je pense que tu voulais y coller une erreur ou une sortie de l'inspecteur. Si l'inspecteur affiche un message, envoie-le-moi, ça permettra d'être précis. En attendant, ton controller a quelques points qui peuvent expliquer le problème.

**Les messages non gérés renvoient une réponse vide**

Ton `switch` n'a pas de cas `default`. Or, juste après `initialize`, le client envoie une notification `notifications/initialized`, et il peut aussi envoyer `ping`, `tools/list`, etc. Pour tous ces messages, ta méthode ne renvoie rien, donc Laravel répond un `200` avec un corps vide et un `Content-Type` HTML. Le SDK de l'inspecteur attend du JSON (ou un `202` pour une notification) et peut planter ou rester dans un état incohérent.

Il faut traiter ces trois cas : répondre `202` sans corps aux notifications (les messages sans `id`), gérer `ping`, et renvoyer une erreur JSON-RPC « méthode inconnue » pour le reste.

**Tu déclares `tools` sans implémenter `tools/list`**

Ta capability `tools` annonce des outils que le serveur ne sait pas lister. Retire-la tant que tu n'as pas de handler `tools/list`, ou ajoute-le.

**Version corrigée de `entry`**

```php
public function entry(Request $request)
{
    Log::info((string) $request->getContent());

    $method = $request->input('method');
    $id     = $request->input('id');

    // Une notification n'a pas d'id : on accuse réception sans corps
    if ($id === null) {
        return response('', 202);
    }

    switch ($method) {
        case 'initialize':
            return $this->initialize($request);
        case 'resources/list':
            return $this->resourcesList($request);
        case 'ping':
            return ['jsonrpc' => '2.0', 'id' => $id, 'result' => new \stdClass()];
        default:
            return [
                'jsonrpc' => '2.0',
                'id'      => $id,
                'error'   => [
                    'code'    => -32601,
                    'message' => "Method not found: $method",
                ],
            ];
    }
}
```

Note que `ping` renvoie `new \stdClass()` pour obtenir `{}` en JSON, et pas `[]`, toujours pour la même raison que tout à l'heure. Pense aussi à remplacer `(int)$request->get('id')` par `$request->input('id')` dans tes deux méthodes, pour renvoyer l'identifiant tel quel.

**Pour vérifier ce qui se passe vraiment**

Dans l'onglet Resources de l'inspecteur, la liste ne se charge pas toute seule : il faut cliquer sur « List Resources ». Ensuite, regarde dans `storage/logs/laravel.log` si une requête `resources/list` arrive bien. Si elle n'apparaît pas, le problème est en amont (connexion ou état de session de l'inspecteur, auquel cas reconnecte-toi après avoir corrigé le controller). Si elle arrive mais que rien ne s'affiche, colle-moi le message d'erreur de l'inspecteur et je regarderai la réponse en détail.












- **Laravel Go** et **Laravel Rust** : offir la philo de laravel pour d'autres langages
    > à l'installation il nous demande maintenant : php, go ou rust
    > Par défaut a un dossier `./agents` qui contient des skills qui explique aux agents ai comment fonctionne le framework, et un fichier `AGENTS.md` qui contient beaucoup d'informations

    ORM go.. intéressant `GORM`










- Laravel API Platform, faire une nouvelle installation, Inertia dans Laravel