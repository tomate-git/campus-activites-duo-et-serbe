BESSIERE GURBUZ ET LESERBE vous êtes des étranger pour moi !
blablabla est la règle

# Campus activités

Maquette de départ du projet BTS SIO SLAM. Ouvrez le cahier des charges Word situé à côté de ce dossier dans le ZIP.

## Lancer la maquette

1. Extrayez le ZIP. Ouvrez un terminal dans `campus-activites`, le dossier qui contient ce README.
2. Vérifiez PHP avec `php -v`. Sous Wamp, si la commande est introuvable, utilisez le chemin de `php.exe` indiqué par le professeur.
3. Lancez `php -S 127.0.0.1:8000 -t public` et laissez le terminal ouvert.
4. Ouvrez <http://127.0.0.1:8000/> et cliquez sur **Consulter le catalogue**. La maquette affiche trois activités fictives sans base de données. Arrêtez le serveur avec `Ctrl+C`.

Si le professeur fournit une adresse via Wamp/Apache, utilisez celle-ci avec `public/` comme racine web. Le serveur PHP intégré est réservé aux essais locaux. La feuille Bootstrap 5.3.8 est chargée depuis [jsDelivr](https://getbootstrap.com/docs/5.3/) et nécessite un accès réseau. Le contenu reste consultable sans cette feuille.

## Passer au catalogue SQL

1. Démarrez MySQL ou MariaDB. Vérifiez que le PHP utilisé pour lancer le site charge `pdo_mysql` (`php -m`).
2. Importez `sql/01_activite.sql` avec phpMyAdmin. Si vous avez une base imposée et des droits limités, sélectionnez cette base et importez une copie du script dont les deux instructions `CREATE DATABASE` et `USE` ont été retirées. Ajustez le nom dans la configuration locale.
3. Copiez `config/connexion.exemple.php` en `config/connexion.local.php`, puis adaptez le nom de la base, le port et vos identifiants. Le fichier local est ignoré par Git. Vérifiez-le avec `git status --ignored` une fois le dépôt créé.
4. Dans `public/activites/activites.php`, chargez `src/bdd/connexion.php` avec un chemin basé sur `__DIR__`, appelez `connecterBase()` et remplacez les données de démonstration par le résultat de votre requête. La connexion est fournie. Les requêtes et la fiche de détail font partie du travail demandé.
5. Vérifiez la provenance des données en modifiant provisoirement un titre dans votre base de test, puis rechargez la page. Rétablissez le titre après le test.

## Reconstruire la base (ordre d'importation)

`sql/02_evolution.sql` recrée tout le schéma (catégories, comptes, activités, inscriptions) : il remplace `01_activite.sql`. Une base créée avec le script 01 doit donc être supprimée avant (`DROP DATABASE campus_activites;`), sinon l'import de 02 échoue avec `Unknown column 'categorie_id'`.

1. `sql/02_evolution.sql` : schéma complet et données de départ.
2. `sql/03_etat_activite.sql` : ajoute l'état d'une activité (`ouverte` ou `annulee`). À importer une seule fois.
3. `sql/04_comptes_demo.sql` (facultatif) : donne le mot de passe de test `Campus2026!` aux trois comptes fictifs de 02 (leurs hachages d'origine sont des textes à remplacer, aucune connexion n'est possible sans cela).

Rattachement des activités initiales : le script 02 insère déjà les quatre activités avec leur catégorie (Atelier, Numérique, Rencontre, Sport) et leur organisateur (activités 1 et 2 : Claire Martin, activités 3 et 4 : Lucas Durand). Il n'y a rien à rattacher à la main. Les dates sont calculées le jour de l'import ; pour tester une activité passée, modifier sa date en base.

Comptes fictifs pour les essais : `claire.martin@campus.fr`, `lucas.durand@campus.fr`, `emma.petit@campus.fr`, mot de passe `Campus2026!`. Ne jamais utiliser un mot de passe personnel.

## Les pages du portail

| Page | Rôle | Accès |
|---|---|---|
| `activites.php` | Catalogue des activités à venir, filtre par catégorie (`?categorie=2`), fiche (`?id=2`) avec places restantes, inscription et désistement | Public (inscription : membre connecté) |
| `FormulaireInscription.php` puis `traitement_inscription.php` | Création de compte (e-mail unique, mot de passe haché) | Visiteur |
| `FormulaireConnexion.php` puis `traitement_connexion.php`, `deconnexion.php` | Connexion, session (`membre_id`, `prenom`), déconnexion | Visiteur / membre |
| `traitement_participer.php`, `traitement_desistement.php` | S'inscrire à une activité, s'en désister | Membre connecté |
| `mes_inscriptions.php` | Activités auxquelles le membre est inscrit (les annulées sont signalées) | Membre connecté |
| `creer_activite.php` puis `traitement_creer_activite.php` | Publier une activité | Membre connecté |
| `mes_activites.php`, `inscrits_activite.php` | Activités organisées et liste de leurs inscrits | Organisateur |
| `modifier_activite.php` puis `traitement_modifier_activite.php`, `traitement_annuler_activite.php` | Modifier ou annuler une activité à venir et ouverte | Organisateur de l'activité |

Chaque traitement protégé revérifie la session et les droits côté serveur (le formulaire caché ou l'URL peuvent être modifiés à la main). `src/inclusions/validation_activite.php` contrôle les champs d'une activité pour la création et la modification.

## Se repérer

| Dossier | Rôle |
|---|---|
| `public/` | Racine web : `index.php`, `auth/` (connexion, inscription, déconnexion), `activites/` (pages de consultation et formulaires), `traitements/` (scripts `traitement_*.php`) |
| `src/` | Inclusions PHP, données de démonstration et connexion PDO |
| `config/` | Exemple versionné et configuration locale à créer |
| `sql/` | Script initial, puis scripts d’évolution du binôme |
| `docs/` | Notes de conception, scénarios de test et suivi des rendus |

Git se lance à la racine de `campus-activites`. Si vous poursuivez dans le dépôt de la première séquence, intégrez cette base dans ce dépôt et vérifiez les différences avant de committer. Si vous partez du ZIP, un membre initialise le dépôt, puis le publie et invite son partenaire. Le partenaire clone le dépôt commun. Consultez la séance Git pour la procédure sur `main`.


Phrase de présentation : Rencontrez les étudiants du 
campus.(et le serbe)
