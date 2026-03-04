# Framework Web 2 — 2025-2026 Projet Symfony Medico
- membres du groupe :
Elyes Fetmouche- elyes.fetmouche@etu.univ-orleans.fr

Rayane Touak - rayane.touak@etu.univ-orleans.fr

Kamilia Hacini - kamilia.hacini@etu.univ-orleans.fr

Sarah Chibane - sarah.chibane@etu.univ-orleans.fr

# Question1:Creation de Medico



1) Modifification du fichier docker-compose.yml aux endroits indiqués 

2) Exécution : 

docker compose up --build -d 


4) Pour commencer à travailler dans le container : 

docker exec -ti fw2-symfony bash 

4) 
- cd cc1-g22
- symfony new medico --webapp
- cd medico
- test:symfony server:start

# Question2: Création de la page /about:
- cd ~/cc1-g22
- docker exec -it fw2-symfony bash
- cd /var/html/www
--------------------------------------
- Création du CONTROLLER AboutController:
---------------------------------------
symfony console make:controller AboutController
- Cela va créer :
* src/Controller/AboutController.php
* templates/about/index.html.twig

---------------------------------------------------------
symfony server:start --port=8000 --no-tls --allow-all-ip

- Test:http://localhost:8080/about
---------------------------------------------------------

# Question 3: Création de l'entité Consultation:
---------------------------------------------------------
Création de l’entité Consultation avec:
---------------------------------------------------------
- id (clé primaire)
- age (integer, NOT NULL)
- description (TEXT, NOT NULL)
- date (DATE, NOT NULL)
---------------------------------------------------------
Génération de la migration et mise à jour de la base SQLite:
- symfony console make:migration
- symfony console doctrine:migrations:migrate
---------------------------------------------------------

# Question 4: Les fixtures:
---------------------------------------------------------
Création de ConsultationFixture:
---------------------------------------------------------
- Génération d’au moins 50 consultations
- Ages aléatoires
- Dates aléatoires sur 5 ans
- Descriptions variées
---------------------------------------------------------
Chargement via:
- symfony console doctrine:fixtures:load
---------------------------------------------------------

# Question 5 : Affichage d'une consultation
---------------------------------------------------------
- Création de la route '/consults/{id}' dans 'ConsultationController'.
- Utilisation du ParamConverter pour récupérer automatiquement l'entité 'Consultation'.
- Création du template 'templates/consultation/show.html.twig' pour afficher tous les détails d'une consultation (Id, Age, Date, Description complète).
- Commande de vérification des routes: 'symfony console debug:router'
---------------------------------------------------------

# Question 6: Liste des consultations
---------------------------------------------------------
- Route: /consults
- Affichage: age, date, 20 premiers caractères de description
- Actions: Voir / Modifier / Supprimer
- Template: templates/consultation/list.html.twig
---------------------------------------------------------

# Question 7 : Routes personnalisées
---------------------------------------------------------

- Les routes ont été configurées pour respecter le sujet:

| Action | URL |
|--------|------|
| Liste | /consults/ |
| Nouveau | /consults/new |
| Détail | /consults/{id} |
| Modifier | /consults/{id}/edit |
| Supprimer | /consults/{id} |
---------------------------------------------------------
Commande de vérification:
- symfony console debug:router
---------------------------------------------------------
Pour nettoyer le cache:
- rm -rf var/cache/dev
- symfony console cache:clear
---------------------------------------------------------
Application disponible sur:
- http://localhost:8080/consults/
---------------------------------------------------------

# Question 8 : Suppression d'une consultation
---------------------------------------------------------

Fonctionnalités:
- Depuis la liste des consultations ('/consults'), un bouton "Supprimer" permet d’accéder à une page de confirmation.
- Après confirmation, la consultation est définitivement supprimée de la base de données.
---------------------------------------------------------
Les fichiers principaux sont:
- Controller: 'src/Controller/ConsultationController.php' 
    Méthode 'deleteConfirm()' pour afficher la page de confirmation.
- Controller: méthode 'delete()' pour supprimer après confirmation (POST).
- Template : 'templates/consultation/delete.html.twig' pour afficher la page de confirmation.
- Liste mise à jour ('list.html.twig') : ajout d'un bouton "Supprimer" pour chaque consultation.
---------------------------------------------------------

# Question 9 : Modification d'une consultation existante
---------------------------------------------------------
Fonctionnalités:
- Depuis la liste des consultations ('/consults'), un lien "Modifier" permet d’accéder au formulaire.
- Les champs 'age' et 'description' sont modifiables.
- Le champ 'date' de création est affiché mais **non modifiable**.
- Après validation du formulaire, les données sont mises à jour dans la base.
---------------------------------------------------------
Fichiers principaux:
- Controller: 'src/Controller/ConsultationController.php' Méthode 'edit()' pour gérer l’affichage et la soumission du formulaire.
- FormType: 'src/Form/ConsultationType.php'
- Champ 'date' désactivé ('disabled => true'), 'age' et 'description' modifiables.
- Template: 'templates/consultation/edit.html.twig' pour afficher le formulaire de modification.
- Liste mise à jour ('list.html.twig'): ajout d’un bouton "Modifier" pour chaque consultation.
---------------------------------------------------------

# Question 10 : Création de l'entité Traitement
---------------------------------------------------------
Création de l'entité Traitement avec:
---------------------------------------------------------
- id (clé primaire)
- medicament (string, NOT NULL)
- quantite (integer, NOT NULL)
- contenant (string, NOT NULL) ex: boîte, bouteille...
- duree (integer, NOT NULL) en jours
- posologie (string, NOT NULL)
- consultation (ManyToOne, NOT NULL) lié à une Consultation
---------------------------------------------------------
Commandes utilisées:
- php bin/console make:entity Traitement
- php bin/console make:migration
- php bin/console doctrine:migrations:migrate
---------------------------------------------------------

# Question 11 : Vues et templates pour les traitements
---------------------------------------------------------
CRUD complet des traitements associés à une consultation:
---------------------------------------------------------
| Action    | URL                                        |
|-----------|--------------------------------------------|
| Liste     | /consults/{n}/traitements                  |
| Ajouter   | /consults/{n}/traitements/new              |
| Modifier  | /consults/{n}/traitements/{m}/edit         |
| Supprimer | /consults/{n}/traitements/{m}/delete       |
| Consulter | /consults/{n}/traitements/{m}              |
---------------------------------------------------------
Fichiers créés:
- Controller: src/Controller/TraitementController.php
- FormType: src/Form/TraitementType.php
- Templates:
  * templates/traitement/index.html.twig
  * templates/traitement/new.html.twig
  * templates/traitement/edit.html.twig
  * templates/traitement/show.html.twig
- Modification: templates/consultation/show.html.twig
  (ajout du lien "Voir les traitements")
---------------------------------------------------------
Commandes utilisées:
- php bin/console make:controller TraitementController
- php bin/console debug:router
- php bin/console cache:clear
---------------------------------------------------------


# Gestion des utilisateurs - Question 12

## Objectif
Créer une entité `User` pour gérer l’authentification dans l’application Medico, avec les attributs et rôles nécessaires, et créer des fixtures pour ajouter des utilisateurs de test.

## Étapes réalisées

### 1. Création de l’entité User
- Commande utilisée :  
php bin/console make:entity User

- Attributs:
- email (string, max 255, unique)

- ssn (string, longueur 15, unique)

- nom (string)

- prenom (string)

- genre (string)

- password (string, max 255)

- roles (array, valeurs possibles : ROLE_ADM
IN, ROLE_MED, ROLE_PATIENT


### 2.Création de la fixture UserFixture:
php bin/console make:fixture UserFixture


### 3.Ajout des utilisateurs tests dans DataFixture.php/UserFixture.php:
Admin
-------

Email : admin@medico.fr

SSN : 000000000000001

Mot de passe : admin123

Rôle : ROLE_ADMIN





Médecin
-------
Email : medecin@medico.fr

SSN : 000000000000002

Mot de passe : med123

Rôle : ROLE_MED



Patients
----------

5 utilisateurs créés avec boucle for :

Emails : patient1@medico.fr à patient5@medico.fr

SSN : 000000000000001 à 000000000000005 (padding à 15 caractères)

Mot de passe : patient123

Rôle : ROLE_PATIENT


### 4.Chargement des fixtures:
php bin/console doctrine:fixtures:load

### Test:
| Rôle      | Email                                           | Mot de passe |
| --------- | ----------------------------------------------- | ------------ |
| Admin     | [admin@medico.fr](mailto:admin@medico.fr)       | admin123     |
| Médecin   | [medecin@medico.fr](mailto:medecin@medico.fr)   | med123       |
| Patient 1 | [patient1@medico.fr](mailto:patient1@medico.fr) | patient123   |
| Patient 2 | [patient2@medico.fr](mailto:patient2@medico.fr) | patient123   |
| Patient 3 | [patient3@medico.fr](mailto:patient3@medico.fr) | patient123   |
| Patient 4 | [patient4@medico.fr](mailto:patient4@medico.fr) | patient123   |
| Patient 5 | [patient5@medico.fr](mailto:patient5@medico.fr) | patient123   |





# Authentification- Question 13:

### installation du système d'authentification:
composer require symfony/security-bundle
php bin/console make:user

- Choix effectués:
Nom de la classe : User
Propriété unique : email
Hashage automatique

### Création du système de login:
php bin/console make:auth
- Choix:
Login form authenticator

Nom du contrôleur : SecurityController

- Fichiers générés:
src/Controller/SecurityController.php

src/Security/LoginFormAuthenticator.php

templates/security/login.html.twig



### Création de l'inscription:
php bin/console make:registration-form
-Fichiers générés:
src/Controller/RegistrationController.php

src/Form/RegistrationFormType.php

templates/registration/register.html.twig


### Formulaire d 'inscription:
- Ajout  dans RegistrationFormType.php des champs:
nom

prenom

ssn

genre

roles


### Configuartion sécurité: config/packages/security.yaml
-
security:
    password_hashers:
        App\Entity\User:
            algorithm: auto

    providers:
        app_user_provider:
            entity:
                class: App\Entity\User
                property: email

    firewalls:
        dev:
            pattern: ^/(_(profiler|wdt)|css|images|js)/
            security: false
        main:
            lazy: true
            provider: app_user_provider
            form_login:
                login_path: app_login
                check_path: app_login
                enable_csrf: true
                default_target_path: app_about
            logout:
                path: app_logout
                target: app_login

    access_control:
        - { path: ^/login, roles: PUBLIC_ACCESS }
        - { path: ^/register, roles: PUBLIC_ACCESS }
        - { path: ^/about, roles: PUBLIC_ACCESS }
        - { path: ^/, roles: ROLE_USER }



### Modification du template base.html.twig:
Affichage utilisateur connecté

Affichage des rôles

Bouton déconnexion

Bouton connexion / inscription si non connecté


### Redirection aprés connexion:
- dans security.yaml:
default_target_path: app_about
(redirection vers la page principale)

### Test:
### chargement des fixtures:
- php bin/console doctrine:fixtures:load
- symfony server:start

| Rôle      | Email                                           | Mot de passe |
| --------- | ----------------------------------------------- | ------------ |
| Admin     | [admin@medico.fr](mailto:admin@medico.fr)       | admin123     |
| Médecin   | [medecin@medico.fr](mailto:medecin@medico.fr)   | med123       |
| Patient 1 | [patient1@medico.fr](mailto:patient1@medico.fr) | patient123   |
| Patient 2 | [patient2@medico.fr](mailto:patient2@medico.fr) | patient123   |
| Patient 3 | [patient3@medico.fr](mailto:patient3@medico.fr) | patient123   |
| Patient 4 | [patient4@medico.fr](mailto:patient4@medico.fr) | patient123   |
| Patient 5 | [patient5@medico.fr](mailto:patient5@medico.fr) | patient123   |

---

# Question 14 : Relations entre consultations et utilisateurs
---
## Objectif
---
Lier chaque consultation à un **Patient** et à un **Médecin** (tous deux issus de l'entité 'User'), mettre à jour les formulaires et les fixtures pour refléter ces changements.
---
## Étapes réalisées
---
### 1. Modification de l'entité Consultation
- Ajout de deux relations 'ManyToOne' vers l'entité 'User':
    - '$patient': associé à l'utilisateur ayant le rôle 'ROLE_PATIENT'.
    - '$medecin': associé à l'utilisateur ayant le rôle 'ROLE_MEDECIN'.
- **Stratégie de suppression:** Utilisation de l'option 'onDelete: 'RESTRICT''. 
    - *Justification:* Nous avons choisi d'interdire la suppression d'un utilisateur tant que des consultations lui sont rattachées afin de garantir l'intégrité du dossier médical et d'éviter des données "orphelines".
---
### 2. Mise à jour du Formulaire
---
- Modification de 'ConsultationType.php' pour inclure les champs 'patient' et 'medecin'.
- Utilisation de 'EntityType::class' pour permettre la sélection des utilisateurs via leur email dans les listes déroulantes.
---
### 3. Mise à jour des Fixtures
---
- Refonte de 'AppFixtures.php':
    - Création de 1 Admin, 1 Médecin et 5 Patients.
    - Génération de 50 consultations où chaque consultation est assignée aléatoirement à l'un des 5 patients et au médecin référent.
---
### 4. Mise à jour des Vues (Templates)
---
- **Liste ('index.html.twig'):** Ajout des colonnes "Patient" et "Médecin" affichant leurs emails respectifs.
- **Détails ('show.html.twig'):** Affichage complet des informations liées au patient et au médecin pour la consultation sélectionnée.
---
## Commandes utilisées
---
- 'symfony console make:entity Consultation' (pour ajouter les champs)
- 'symfony console doctrine:schema:update --force' (pour mettre à jour SQLite)
- 'symfony console doctrine:fixtures:load' (pour régénérer les données propres)
---
# Question 15 : Contrôle d'accès (Consultations & Traitements)

## Objectif

Mettre en place un système complet de contrôle d'accès afin de sécuriser l'accès aux consultations et aux traitements selon le rôle de l'utilisateur connecté.

| Rôle    | Droits                                                        |
|---------|---------------------------------------------------------------|
| ADMIN   | Accès total à toutes les consultations et traitements         |
| MEDECIN | Accès uniquement aux consultations dont il est responsable    |
| PATIENT | Accès en lecture uniquement à ses propres consultations       |
| Autres  | Accès refusé                                                  |

Ces restrictions sont appliquées dans les contrôleurs et dans les templates Twig.

## Étapes réalisées

### 1. Contrôle d'accès dans les contrôleurs

**`ConsultationController`**

Chaque action (`index`, `show`, `edit`, `delete`, etc.) vérifie :
- `ROLE_ADMIN` → accès autorisé
- `ROLE_MED` → accès autorisé uniquement si `consultation.getMedecin() === app.user`
- `ROLE_PATIENT` → accès autorisé uniquement si `consultation.getPatient() === app.user`
- Sinon → `AccessDeniedHttpException` (403)

**`TraitementController`**

Même logique que pour les consultations :
- `ROLE_ADMIN` → accès total
- `ROLE_MED` → accès uniquement aux traitements liés à ses consultations
- `ROLE_PATIENT` → accès en lecture uniquement, et seulement pour ses consultations
- Autres → accès refusé (403)

Les méthodes `index`, `show`, `new`, `edit`, `delete` ont été sécurisées avec ces règles.

### 2. Mise à jour des templates Twig

Les vues ont été modifiées pour afficher ou masquer les actions selon le rôle de l'utilisateur connecté.

**`consultation/show.html.twig`**
- `ROLE_ADMIN` → voit les boutons Modifier / Supprimer
- `ROLE_MED` → voit Modifier / Supprimer uniquement si c'est sa consultation
- `ROLE_PATIENT` → ne voit aucun bouton d'édition

**`traitement/show.html.twig`**
```twig
{% if is_granted('ROLE_ADMIN')
   or (is_granted('ROLE_MED') and traitement.consultation.medecin == app.user) %}
    <a class="btn btn-warning">Modifier</a>
    <a class="btn btn-danger">Supprimer</a>
{% endif %}
```

Les patients ne voient que les informations, jamais les boutons d'action.

### 3. Mise à jour des fixtures

Afin de tester correctement les règles d'accès, les fixtures ont été modifiees :

| Rôle      | Email                  | Mot de passe |
|-----------|------------------------|--------------|
| Admin     | admin@medico.fr        | admin123     |
| Médecin 1 | medecin1@medico.fr     | med123       |
| Médecin 2 | medecin2@medico.fr     | med123       |
| Médecin 3 | medecin3@medico.fr     | med123       |
| Patient 1 | patient1@medico.fr     | patient123   |
| Patient 2 | patient2@medico.fr     | patient123   |
| Patient 3 | patient3@medico.fr     | patient123   |
| Patient 4 | patient4@medico.fr     | patient123   |
| Patient 5 | patient5@medico.fr     | patient123   |

- 5 consultations par médecin (15 au total), chacune liée à un patient aléatoire
- 2 traitements par consultation (30 au total)

### 4. Tests réalisés

**ADMIN**
- Accès complet à toutes les consultations et traitements
- Peut modifier et supprimer partout

**MEDECIN**
- Voit uniquement ses propres consultations
- Peut modifier / supprimer ses consultations et leurs traitements
- Accès refusé (403) pour les consultations d'un autre médecin

**PATIENT**
- Voit uniquement ses propres consultations et leurs traitements
- Ne peut pas modifier / supprimer
- Accès refusé (403) pour les consultations d'un autre patient

# Question 16 : Page principale, menu commun et amélioration esthétique

## Objectif

Mettre en place une page principale accessible à la racine, créer un template global partagé par toutes les pages, et améliorer l'esthétique générale de l'application.

## Étapes réalisées

### 1. Template principal (`base.html.twig`)

Un template global a été créé pour servir de base à toutes les pages. Il contient :
- la structure HTML commune
- l'intégration de Bootstrap
- un menu de navigation (navbar)
- un footer stylisé
- un bloc `body` pour le contenu spécifique de chaque page

Toutes les pages héritent désormais de ce template via :
```twig
{% extends 'base.html.twig' %}
```

### 2. Menu commun (navbar)

Le menu est intégré dans `base.html.twig` et affiché sur toutes les pages. Il inclut les liens :
- Accueil
- À propos
- Connexion / Déconnexion
- Inscription

La navbar utilise `bg-primary` pour correspondre à la charte graphique.

### 3. Page principale à la racine

La page d'accueil est désormais accessible via `/`. Un contrôleur dédié a été ajouté :
```php
#[Route('/', name: 'app_home')]
public function index(): Response
{
    return $this->render('home/index.html.twig');
}
```

La redirection après connexion a été modifiée dans `security.yaml` :
```yaml
default_target_path: app_home
```

Ainsi, après authentification, l'utilisateur arrive directement sur la page principale.

### 4. Amélioration esthétique globale

**Page d'accueil (`home/index.html.twig`)**
- Fond en dégradé bleu médical
- Illustration flat design personnalisée
- Section "Fonctionnalités principales" avec cartes stylisées
- Mise en page responsive et moderne

**Page À propos (`about/index.html.twig`)**
- Même style visuel que la home pour cohérence
- Illustration différente (icône "livre médical")
- Nouvelle section "Pourquoi Medico ?"
- Trois cartes avec icônes différentes de celles de la home

**Footer**
- Ajout d'un footer en `bg-primary`
- Texte blanc pour lisibilité
- Cohérence visuelle avec la navbar

### 5. Organisation des templates
```
templates/
 ├── base.html.twig
 ├── home/
 │    └── index.html.twig
 └── about/
      └── index.html.twig
```

## Commandes utilisées
```bash
symfony console make:controller HomeController
symfony console cache:clear
```
# Question 17 : Pagination des consultations et des traitements

## Objectif

Mettre en place une pagination permettant d'afficher au maximum 10 consultations ou traitements par page, avec des liens de navigation pour passer d'une page à l'autre, en respectant les rôles et les routes existantes.

## Étapes réalisées

### 1. Pagination des consultations

**`ConsultationController`**

La méthode `index()` a été modifiée pour :
- récupérer la page courante via le paramètre `?page=`
- limiter l'affichage à 10 consultations par page
- calculer le nombre total de pages
- filtrer les résultats selon le rôle de l'utilisateur connecté (admin, médecin, patient)
- renvoyer les variables `current_page` et `total_pages` au template

**`consultation/list.html.twig`**

Une barre de pagination Bootstrap a été ajoutée sous le tableau :
- Bouton Précédent (désactivé en première page)
- Numéros de pages cliquables
- Bouton Suivant (désactivé en dernière page)

### 2. Pagination des traitements

**`TraitementController`**

La méthode `index()` a été modifiée pour :
- récupérer la page courante via le paramètre `?page=`
- afficher 10 traitements maximum par page
- filtrer uniquement les traitements liés à la consultation courante
- respecter les rôles (admin, médecin, patient)
- conserver la route imbriquée `/consults/{consultId}/traitements?page=2`

**`traitement/index.html.twig`**

Une pagination a été ajoutée sous la liste des traitements :
- navigation complète (Précédent / Numéros / Suivant)
- utilisation de `consultId` pour conserver la route imbriquée dans les liens de pagination

### 3. Fichiers modifiés
```
src/
 ├── Controller/
 │     ├── ConsultationController.php
 │     └── TraitementController.php
templates/
 ├── consultation/
 │     └── list.html.twig
 └── traitement/
       └── index.html.twig
```
# Question 18 : Menu dynamique selon le rôle

## Objectif

Adapter le menu principal de l'application afin qu'il affiche des liens différents selon le rôle de l'utilisateur connecté, et introduire deux nouvelles pages : "Mes patients" (médecins) et "Utilisateurs" (administrateurs).

| Rôle         | Accès                                            |
|--------------|--------------------------------------------------|
| ROLE_ADMIN   | Toutes les consultations + Gestion utilisateurs  |
| ROLE_MED     | Mes consultations + Mes patients                 |
| ROLE_PATIENT | Mes consultations uniquement                     |

## Étapes réalisées

### 1. Adaptation du menu (`base.html.twig`)

Le menu a été modifié pour afficher des sections conditionnelles via `is_granted()`, en restant responsive et intégré à Bootstrap.

### 2. Nouvelle page : "Mes patients" (médecin)

**`MedecinController.php`** — route `/medecin/patients`
- Accessible uniquement aux médecins et administrateurs
- Récupère les patients distincts ayant eu une consultation avec le médecin connecté
- Trie les patients par nom

**`medecin/patients.html.twig`**
- Affiche la liste des patients du médecin
- Message affiché si aucun patient n'est trouvé
- Bouton de retour vers les consultations

### 3. Nouvelle page : "Utilisateurs" (administrateur)

**`AdminController.php`** — route `/admin/utilisateurs`
- Accessible uniquement aux administrateurs
- Récupère tous les utilisateurs triés par nom
- Sépare les utilisateurs en deux catégories : médecins (`ROLE_MED`) et patients (`ROLE_PATIENT`)

**`admin/users.html.twig`**
- Affiche deux sections distinctes : liste des médecins et liste des patients
- Mise en page Bootstrap

### 4. Fichiers modifiés ou ajoutés
```
templates/
 └── base.html.twig
src/Controller/
 ├── MedecinController.php
 └── AdminController.php
templates/
 ├── medecin/
 │    └── patients.html.twig
 └── admin/
      └── users.html.twig
```

## Commandes utilisées
```bash
symfony console make:controller MedecinController
symfony console make:controller AdminController
symfony console cache:clear
```
# Question 19 : Recherche et filtres pour les médecins

## Objectif

Permettre à un médecin de rechercher parmi ses consultations et ses patients, avec des filtres sur le nom, prénom, numéro de sécurité sociale (SSN) et la date de consultation.

## Étapes réalisées

### 1. Recherche dans les consultations

**`ConsultationController.php`**

La méthode `index()` a été modifiee pour :
- récupérer le paramètre `search` depuis l'URL
- adapter la requête Doctrine avec un `JOIN` sur le patient
- filtrer sur nom, prénom, SSN ou date de consultation
- conserver la pagination existante et le filtre actif entre les pages

Le filtre fonctionne pour les médecins, les administrateurs et les patients (limité à leurs propres consultations).

**`consultation/list.html.twig`**

Un formulaire de recherche a été ajouté au-dessus du tableau :
- champ texte avec conservation du terme recherché
- bouton "Rechercher"
- pagination mise à jour pour conserver le filtre actif

### 2. Recherche dans la liste des patients du médecin

**`MedecinController.php`**

La méthode `patients()` a été modifiée pour :
- récupérer le paramètre `search` depuis l'URL
- filtrer les patients du médecin par nom, prénom ou SSN
- le filtrage est effectué en PHP à partir de la liste déjà construite via les consultations

La sécurité reste inchangée : seuls les médecins et administrateurs peuvent accéder à cette page.

**`medecin/patients.html.twig`**

Ajout d'un formulaire de recherche :
- champ texte avec conservation du terme recherché
- bouton "Rechercher"
- affichage du nom, prénom, email et SSN pour chaque résultat
- message clair affiché si aucun patient ne correspond

### 3. Fichiers modifiés
```
src/Controller/
 ├── ConsultationController.php
 └── MedecinController.php
templates/
 ├── consultation/
 │    └── list.html.twig
 └── medecin/
      └── patients.html.twig
```
# Question 20 : Recherche et filtres pour l'administrateur

## Objectif

Permettre à l'administrateur de rechercher des utilisateurs dans la page d'administration, avec des filtres sur le nom, prénom, adresse email et numéro de sécurité sociale (SSN).

## Étapes réalisées

### 1. Modifications du contrôleur (`AdminController.php`)

La méthode `users()` a été modifiée pour :
- récupérer le paramètre `search` depuis l'URL
- filtrer les utilisateurs en PHP sur les champs nom, prénom, email et SSN
- conserver la séparation entre médecins (`ROLE_MED`) et patients (`ROLE_PATIENT`)
- renvoyer la variable `search` au template pour conserver le terme saisi

La sécurité reste inchangée : seul l'administrateur peut accéder à cette page.

### 2. Modifications du template (`admin/users.html.twig`)

Un formulaire de recherche a été ajouté en haut de la page :
- champ texte avec conservation du terme recherché
- bouton "Rechercher"
- la recherche filtre simultanément la liste des médecins et la liste des patients
- le reste de l'affichage (séparation médecins / patients) reste inchangé

### 3. Fichiers modifiés
```
src/Controller/
 └── AdminController.php
templates/admin/
 └── users.html.twig
```
# Question 21 : Tri des consultations et affichage des traitements en cours/passés (patient)

## Objectif

Ajouter pour le patient deux fonctionnalités : le tri des consultations (par date ou par nom du médecin) et l'affichage séparé des traitements en cours et passés.

## Étapes réalisées

### 1. Tri des consultations

**`ConsultationController.php`**

Ajout de la gestion du paramètre GET `sort` avec quatre options :
- `date_desc` — Date (récent → ancien)
- `date_asc` — Date (ancien → récent)
- `medecin_asc` — Médecin (A → Z)
- `medecin_desc` — Médecin (Z → A)

Le QueryBuilder applique dynamiquement l'ordre choisi. Le paramètre `sort` est conservé dans les liens de pagination.

**`consultation/list.html.twig`**

Un menu déroulant de tri est affiché uniquement pour les patients :
```twig
{% if is_granted('ROLE_PATIENT') %}
<form method="get" class="mb-3">
    <div class="input-group">
        <select name="sort" class="form-select">
            <option value="date_desc">Date (récent → ancien)</option>
            <option value="date_asc">Date (ancien → récent)</option>
            <option value="medecin_asc">Médecin (A → Z)</option>
            <option value="medecin_desc">Médecin (Z → A)</option>
        </select>
        <button class="btn btn-primary">Trier</button>
    </div>
</form>
{% endif %}
```

### 2. Affichage des traitements en cours et passés

**Modification de l'entité `Traitement`**

Deux champs ont été ajoutés pour permettre la distinction entre traitements en cours et passés :
- `dateDebut` : datetime, nullable
- `dateFin` : datetime, nullable

**`TraitementType.php`**

Ajout des champs `dateDebut` et `dateFin` sous forme de `DateType` avec widget `single_text`.

**`PatientTraitementController.php`** — route `/patient/mes-traitements`

Deux requêtes QueryBuilder séparent les traitements :
```php
->andWhere('t.dateFin >= :today')  // traitements en cours
->andWhere('t.dateFin < :today')   // traitements passés
```

Accessible uniquement aux patients.

**`patient_traitements.html.twig`**

Affichage en deux sections distinctes (en cours / passés) avec pour chaque traitement : nom du médicament, date de début et date de fin.

### 3. Mise à jour du menu (`base.html.twig`)

Un lien "Mes traitements" a été ajouté dans le menu, visible uniquement pour `ROLE_PATIENT`.

### 4. Fichiers modifiés ou ajoutés
```
src/
 ├── Controller/
 │    ├── ConsultationController.php
 │    └── PatientTraitementController.php
 ├── Entity/
 │    └── Traitement.php
 └── Form/
      └── TraitementType.php
templates/
 ├── base.html.twig
 ├── consultation/
 │    └── list.html.twig
 └── patient/
      └── mes_traitements.html.twig
```

## Commandes utilisées
```bash
symfony console make:controller PatientTraitementController
symfony console make:migration
symfony console doctrine:migrations:migrate
symfony console cache:clear
```

# Question 22-23: (ELYES FETMOUCHE(1) + RAYANE TOUAK(2)):
###  Gestion des ordonnances, PDF et notifications
Objectif

Mettre en place un système complet d’ordonnances médicales permettant :

    la génération d’un PDF depuis une consultation,

    l’enregistrement de l’ordonnance en base,

    la notification du patient (ordonnance non lue),

    la consultation et le téléchargement des ordonnances,

    le marquage manuel comme lue,

    la sécurisation des accès selon les rôles.

 ## 1. Objectifs de l’extension ### Côté médecin 
 - Générer une ordonnance PDF depuis une consultation. 
 - Inclure automatiquement : 
 - les informations du patient,
  - les informations du médecin,
   - la date de la consultation, 
   - la liste des traitements associés. 
   - Enregistrer l’ordonnance dans la base de données. 
   - Permettre au médecin de consulter l’ordonnance générée.
    ### Côté patient 
    - Accéder à une page **Mes ordonnances**.
     - Voir la liste de toutes ses ordonnances.
      - Télécharger chaque ordonnance au format PDF.


## 2. Étapes de développement 
### 2.1. Création de l’entité Ordonnance
 Une nouvelle entité `Ordonnance` a été créée avec les champs suivants :
  - consultation (ManyToOne) 
  - patient (ManyToOne) 
  - medecin (ManyToOne)
   - dateGeneration (datetime) 
   - pdfPath (string) 
   Cette entité permet de stocker chaque ordonnance générée. 
   --- ### 2.2. Ajout de la relation Consultation → Traitements La consultation doit pouvoir fournir la liste des traitements associés. 
   Une relation **OneToMany** a été ajoutée dans l’entité `Consultation` :
    - `consultation.getTraitements()` permet de récupérer tous les traitements liés.
     Cette relation est utilisée pour afficher les traitements dans le PDF.
       ### 2.3. Génération du PDF (Dompdf)
        L’extension utilise **Dompdf** pour générer les ordonnances au format PDF. Étapes réalisées :
         1. Installation de Dompdf via Composer. 
         2. Création d’un template Twig `ordonnance/pdf.html.twig`.
          3. Génération du HTML depuis Twig. 
          4. Conversion du HTML en PDF. 
          5. Sauvegarde du PDF dans `/public/ordonnances/`
          
    ### a) Génération d’une ordonnance (médecin)
    - /consults/{id}/ordonnance/generate
    Fonctionnalités :
- Vérification des droits (médecin de la consultation ou admin).
- Génération du PDF.
- Enregistrement de l’ordonnance en base.
- Redirection vers la page d’affichage.

#### b) Affichage d’une ordonnance
/ordonnances/{id}
Affiche :
- les informations de l’ordonnance,
- un bouton pour télécharger le PDF.

#### c) Liste des ordonnances du patient
/patient/ordonnances
Affiche toutes les ordonnances du patient connecté.

---

### 2.5. Création des vues Twig

#### a) `ordonnance/pdf.html.twig`
Template utilisé pour générer le PDF.

#### b) `ordonnance/show.html.twig`
Affiche une ordonnance et propose le téléchargement du PDF.

#### c) `ordonnance/patient_list.html.twig`
Liste toutes les ordonnances du patient.

---

### 2.6. Mise à jour de l’interface (base.html.twig)

Ajout d’un bouton **Mes ordonnances** visible uniquement pour les patients 


### Notification patient (isRead):
Fonctionnement :

    Lorsqu’une ordonnance est générée → isRead = false

    Le patient voit une bulle rouge dans le menu (compteur)

    L’ordonnance devient lue lorsque :

        le patient ouvre la page /ordonnances/{id}

        OU télécharge le PDF

        OU clique sur “Marquer comme lue”

    Bouton ajouté dans les templates :

    Dans show.html.twig

    Dans patient_list.html.twig

    Visible uniquement pour le patient

    ### Mise à jour du menu (base.html.twig):
    Ajout d’un compteur dynamique :

    Affiche le nombre d’ordonnances non lues

    Visible uniquement pour les patients





# Améliorations front‑end réalisées:
###  1. Modernisation complète de l’interface avec Bootstrap 5

### 2. Refonte totale des formulaires (inscription, connexion, consultation, édition)

### 3. Amélioration de la navigation (navbar responsive)

### 4.. Mise en page responsive globale:
 Ajout du meta viewport pour une adaptation parfaite sur mobile.



# Question 22-23: Extension — Messagerie interne
Description de l'extension

L'extension ajoute un système de messagerie interne permettant aux médecins de contacter leurs patients directement depuis l'application, et aux patients de répondre à leurs médecins.
Fonctionnalités

  Un médecin peut envoyer un message à un patient depuis la liste de ses patients
Un patient peut répondre à un message reçu
Les messages non lus apparaissent en surbrillance dans la boîte de réception
Un badge de notification affiche le nombre de messages non lus dans le menu
La messagerie est accessible à tous les utilisateurs connectés


URLs
Action	URL
Boîte de réception	/messages
Envoyer un message	/messages/new/{userId}
Lire un message	/messages/{id}
Répondre	/messages/{id}/reply
Fichiers créés

    src/Entity/Message.php — entité Message
    src/Repository/MessageRepository.php — requêtes (countUnread)
    src/Controller/MessageController.php — toutes les routes
    src/Form/MessageType.php — formulaire d'envoi
    src/Twig/MessageExtension.php — variable globale unreadCount
    templates/message/index.html.twig — boîte de réception
    templates/message/new.html.twig — formulaire d'envoi
    templates/message/show.html.twig — lecture d'un message

Fichiers modifiés

    templates/base.html.twig — ajout badge notifications dans le menu
    templates/medecin/patients.html.twig — ajout bouton "Contacter"

Commandes utilisées

    php bin/console make:entity Message
    php bin/console make:controller MessageController
    php bin/console make:form MessageType Message
    php bin/console make:migration
    php bin/console doctrine:migrations:migrate
    php bin/console cache:clear
