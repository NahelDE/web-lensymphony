# Projet WebLensymphony

L'objectif de WebLensymphony est de permettre aux utilisateurs (musiciens, arrangeurs) de créer, stocker et partager des partitions numériques. 
Le projet encourage principalement la collaboration en permettant de créer des arrangements de ces partitions et d'interagir via des likes et des commentaires (pas encore implémenté au sprint 1).

## Dictionnaire de Données de WebLensymphony (MLD)

Ce tableau décrit la structure de la base de données de l'application web collaborative LenSymphony-Web.

| Nom de la Table |   Nom du Champ   | Type de Données |               Contraintes                |                           Description                            |
|:---------------:|:----------------:|:---------------:|:----------------------------------------:|:----------------------------------------------------------------:|
|    **user**     |       `id`       |     Entier      |          Non null, Primary key           |                   Identifiant d’un utilisateur                   |
|    **user**     |      `nom`       |  Varchar(100)   |                 Non null                 |                       Nom d’un utilisateur                       |
|    **user**     |     `email`      |  Varchar(100)   |                 Non null                 |                 Adresse e-mail d’un utilisateur                  |
|    **user**     |    `password`    |  Varchar(100)   |      Non null, Minimum 8 caractères      |                  Mot de passe d’un utilisateur                   |
|    **user**     | `date_creation`  |      Date       |                 Non null                 |           Date de création du compte d’un utilisateur            |
|    **user**     |      `role`      |  Varchar(100)   |                 Non null                 |                      Rôle d’un utilisateur                       |
| **commentaire** |       `id`       |     Entier      |          Non null, Primary key           |                   Identifiant d’un commentaire                   |
| **commentaire** |    `contenu`     |  Varchar(100)   |                 Non null                 |                     Contenu d’un commentaire                     |
| **commentaire** |      `date`      |      Date       |                 Non null                 |                   Date de post du commentaire                    |
| **commentaire** |      `note`      |     Decimal     | Non null, Inférieur à 5 et supérieur à 0 | Note attribuée (en étoile) par l’utilisateur sur son commentaire |
| **commentaire** |    `id_user`     |     Entier      |           Non nul, Foreign key           |      Identifiant de l’utilisateur ayant créé le commentaire      |
| **commentaire** | `id_arrangement` |     Entier      |          Non null, Foreign key           |              Identifiant de l'arrangement commentée              |
|  **partition**  |       `id`       |     Entier      |          Non null, Primary key           |                   Identifiant d’une partition                    |
|  **partition**  |      `nom`       |  Varchar(100)   |                 Non null                 |                       Nom d’une partition                        |
|  **partition**  |  `id_createur`   |     Entier      |          Non null, Foreign key           |             Identifiant du créateur de la partition              |
|  **partition**  |   `categorie`    |  Varchar(100)   |                 Non null                 |                    Catégorie de la partition                     |
|    **like**     |    `est_like`    |     Boolean     |                 Non null                 |                           Etat du like                           |
|    **like**     | `id_arrangement` |     Entier      |          Non null, Foreign key           |            Identifiant d’un arrangement pour le like             |
|    **like**     |    `id_user`     |     Entier      |          Non null, Foreign key           |            Identifiant d’un utilisateur pour le like             |
| **instrument**  |       `id`       |     Entier      |          Non null, Primary key           |                   Identifiant d’un instrument                    |
| **instrument**  |      `nom`       |  Varchar(100)   |                 Non null                 |                       Nom d’un instrument                        |
| **arrangement** |       `id`       |     Entier      |          Non null, Primary key           |                   Identifiant d’un arrangement                   |
| **arrangement** |      `nom`       |  Varchar(100)   |                 Non null                 |                       Nom d’un arrangement                       |
| **arrangement** | `id_instrument`  |     Entier      |          Non null, Foreign key           |         Identifiant d’un instrument dans un arrangement          |
| **arrangement** |  `id_partition`  |     Entier      |          Non null, Foreign key           |         Identifiant d’une partition dans un arrangement          |
|    **piste**    | `id_instrument`  |     Entier      |          Non null, Foreign key           |         Identifiant de l'instrument dans un arrangement          |
|    **piste**    | `id_arrangement` |     Entier      |          Non null, Foreign key           |                   Identifiant de l'arrangement                   |
|    **piste**    |  `numéro_piste`  |     Entier      |                 Non null                 |                      Le numéro de la piste                       |


---

## 2. Diagrammes UML

### Modèle Conceptuel de Données (MCD)

```plantuml
@startuml
' --- MCD : LenSymphony-Web ---
hide circle
skinparam classAttributeIconSize 0

class User {
nom: string
email: string
password: string
date_creation: date
role: string
}

class Partition {
nom: string
categorie: string
}

class Arrangement {
nom: string
}

class Instrument {
nom: string
}

class Commentaire {
contenu: string
date: date
note: decimal
}

class Like {
est_like: boolean
}

class Piste {
numero_piste: int
}

' Relations Directes
User "1" -- "*" Partition : crée >
Partition "1" -- "*" Arrangement : possède >

' Interactions (Commentaires)
User "1" -up- "*" Commentaire : écrit >
Arrangement "1" -- "*" Commentaire : reçoit >

' --- CLASSES D'ASSOCIATION (Relations *--*) ---

' Relation Like : Entre User et Arrangement
User "*" -- "*" Arrangement : aime >
(User, Arrangement) .. Like

' Relation Piste : Entre Arrangement et Instrument
Arrangement "*" -- "*" Instrument : composé de >
(Arrangement, Instrument) .. Piste

@enduml
```
### Modèle Logique de Données (MLD)

```plantuml
@startuml
' --- MLD : Structure SQL LenSymphony ---
hide circle
skinparam classAttributeIconSize 0

class user {
id: INT <<PK>>
nom: VARCHAR(100)
email: VARCHAR(100)
password: VARCHAR(100)
date_creation: DATE
role: VARCHAR(100)
}

class partition {
id: INT <<PK>>
id_createur: INT <<FK>>
nom: VARCHAR(100)
categorie: VARCHAR(100)
}

class arrangement {
id: INT <<PK>>
id_partition: INT <<FK>>
nom: VARCHAR(100)
}

class instrument {
id: INT <<PK>>
nom: VARCHAR(100)
}

class commentaire {
id: INT <<PK>>
id_user: INT <<FK>>
id_arrangement: INT <<FK>>
contenu: VARCHAR(100)
date: DATE
note: DECIMAL
}

' --- TABLE PIVOT (Issue de l'association Like) ---
class like {
id_arrangement: INT <<PK, FK>>
id_user: INT <<PK, FK>>
est_like: BOOLEAN
}

' --- TABLE PIVOT (Issue de l'association Piste) ---
class piste {
id_arrangement: INT <<PK, FK>>
id_instrument: INT <<PK, FK>>
numero_piste: INT
}

' Relations (Clés étrangères)
user "1" -- "*" partition : id_createur

partition "1" -- "*" arrangement : id_partition

user "1" -- "*" commentaire : id_user
arrangement "1" -- "*" commentaire : id_arrangement

' Liens vers la table pivot LIKE
arrangement "1" -- "*" like : id_arrangement
user "1" -- "*" like : id_user

' Liens vers la table pivot PISTE
arrangement "1" -- "*" piste : id_arrangement
instrument "1" -- "*" piste : id_instrument
@enduml
```
# Lien tags 
## Jalon 1:
https://gitlab.univ-artois.fr/leo_leconte/weblensymphony/-/tags/sprint-1-complete
## Jalon 2:
https://gitlab.univ-artois.fr/leo_leconte/weblensymphony/-/tags/sprint-2-completed
## Jalon 3:
https://gitlab.univ-artois.fr/leo_leconte/weblensymphony/-/tags/sprint-3-completed
## Jalon 4:
https://gitlab.univ-artois.fr/leo_leconte/weblensymphony/-/tags/sprint-4-completed



# Tableau de répartition des tâches Jalon 1:
|                      Tâche                       |     Membre      | Issue |
|:------------------------------------------------:|:---------------:|:-----:|
|       Création et initialisation du projet       |       Léo       |  #1   |
|             Dictionnaire de données              |     Maxence     |  #3   |
|                    MLD & MCD                     |   Abderahmane   |  #3   |
|   Création blade et projet fonctionnel de base   |       Léo       |  #4   |
|    Remplissage des pages statiques et routes     | Nahel & Maxence |  #6   |
|         Migrations & Seeders & Eloquent          |      Nahel      |  #8   |
|   Configuration du projet (db;.env;.gitignore)   |      Nahel      |  #5   |
| Tableau de répartition des tâches & présentation |       Léo       |  #7   |


# Tableau de répartition des tâches Jalon 2:
|                      Tâche                       |       Membre        | Issue |
|:------------------------------------------------:|:-------------------:|:-----:|
|         Gestion des profils utilisateurs         |       Maxence       |  #11  |
|               Adaptation des views               | Abderahmane & Nahel |  #13  |
|        Rôles utilisateurs et permissions         |     Abderahmane     |  #12  |
| Composant blade authentification , vue associées |         Léo         |  #10  |
|          Authentification avec fortify           |  Léo & Abderahmane  |  #9   |
|              Tableau de répartition              |        Nahel        |  #15  |


# Tableau de répartition des tâches Jalon 3:
|                 Tâche                 |   Membre    | Issue |
|:-------------------------------------:|:-----------:|:-----:|
|      Suppression d'une partition      |   Maxence   |  #21  |
| Creation/Modif/Enlever un arrangement |    Nahel    |  #23  |
|          Critère de filtrage          |     Léo     |  #19  |
|            Crud partition             | Abderahmane |  #18  |
|            Bugfix général             |    Nahel    |  #22  |
|        Tableau de répartition         |    Nahel    |  #23  |
|    Champs pdf et xml téléversable     |    Nahel    |  #24  |

# Tableau de répartition des tâches Jalon 4:
|             Tâche              |   Membre    | Issue |
|:------------------------------:|:-----------:|:-----:|
|        Commentaire/Like        |    Nahel    |  #28  |
|     Config projet pour xml     |     Léo     |  #27  |
|   Utilisation de lensymphony   |   Maxence   |  #26  |
|     Arrangements musicaux      | Abderahmane |  #25  |
|      Validation par email      |     Léo     |  #16  |
|Tableau de répartition/readme   | Nahel & Léo |  #29  |


## Note au sujet de l'utilisation des IA génératives :
Nous l'avons majoritairement utilisée afin de gagner du temps lorsque les codes étaient redondants ou nous
demandaient d'utiliser des principes que nous connaissions déjà, mais étaient fastidieux, de plus nous avons
compris tout ce qu'elle nous a fourni. Nous avons aussi été aidé pour le style (CSS),
et pour nous conseiller sur certaines fonctionnalités lors du développement.


