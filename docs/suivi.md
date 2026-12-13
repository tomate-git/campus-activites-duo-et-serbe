# Suivi du binôme

## Conception

- Membres du binôme :
- Emplacement du dictionnaire, du MCD et du modèle relationnel :
- Validation du schéma par le professeur :

## Recette

Résultats observés lors d'un essai complet (PHP 8.3, MariaDB 10.11, base reconstruite avec 02, 03 et 04). La colonne « Vérifié par » reste à remplir : chacun doit refaire l'essai sur son poste, pour le parcours de son partenaire.

| Situation | Résultat attendu | Résultat observé | Vérifié par |
|---|---|---|---|
| Ouvrir la fiche avec un identifiant inexistant | Message clair | « Cette activité est introuvable. » (HTTP 404) ; identifiant invalide : message dédié (HTTP 400) | |
| S'inscrire à une activité ouverte avec des places | L'inscription apparaît, une place est occupée | Redirection vers Mes inscriptions, activité listée, places restantes 29 → 28 | |
| Se réinscrire | Refus, nombre d'inscrits correct | « Vous êtes déjà inscrit à cette activité. », inscrits inchangés | |
| Choisir une activité complète | Refus, nombre d'inscrits correct | « Cette activité est complète. » ; deux inscriptions simultanées sur la dernière place : une seule retenue | |
| Activité passée ou annulée | Message compréhensible | « Cette activité est terminée. » / « Cette activité est annulée. », aucune inscription créée | |
| Se désister | L'inscription disparaît, une place se libère | Activité retirée de la liste, places restantes 28 → 29 ; seule l'inscription du membre connecté est supprimée, même avec un `compte_id` ajouté au formulaire | |
| Modifier l'activité d'un autre compte (identifiant changé à la main) | Refus | « Vous ne pouvez agir que sur les activités que vous organisez. », titre inchangé en base | |
| Annuler l'activité d'un autre compte | Refus | Même refus, état inchangé en base | |
| Voir les inscrits d'une activité d'un autre compte | Refus | Même refus | |
| Annuler sa propre activité | Signalée aux inscrits, plus d'inscription | État `annulee`, inscriptions conservées, mention « Annulée » dans la liste des inscrits, nouvelle inscription refusée | |
| Baisser la capacité sous le nombre d'inscrits | Refus | « La capacité ne peut pas être inférieure au nombre d'inscrits. » (capacité égale au nombre d'inscrits acceptée) | |
| Créer une activité : capacité 0 ou négative, date passée, catégorie inexistante, champ vide | Refus | Un message par cas, aucune activité créée | |
| Inscription au site : e-mail déjà utilisé (même en majuscules), mot de passe de 7 caractères, confirmation différente, e-mail invalide | Refus | Un message par cas, un seul compte en base, mot de passe stocké haché (bcrypt) | |
| Connexion avec e-mail absent ou mauvais mot de passe | Même message | « Identifiants incorrects. » dans les deux cas, aucune session ouverte | |
| Accès aux pages protégées sans connexion, formulaire et traitement | Refus | Redirection vers la connexion avec « Connectez-vous pour accéder à cette page. » | |
| Titre d'activité contenant du HTML | Affiché comme texte | `<script>` affiché en texte dans le catalogue | |

## Livraisons

| Version | Identifiant du commit | Fonctionnalités vérifiées | Points à reprendre |
|---|---|---|---|
| Première livraison | | | |
| Seconde livraison | | | |

## Suivi des retours

| Retour reçu | Modification apportée | Vérification |
|---|---|---|
| | | |
