# Projet LenSymphony-Web



## Dictionnaire de Données de LenSymphony-Web (MLD)

Ce tableau décrit la structure de la base de données de l'application web collaborative LenSymphony-Web.

| Nom de la Table |  Nom du Champ   | Type de Données |               Contraintes                |                           Description                            |
|:---------------:|:---------------:|:---------------:|:----------------------------------------:|:----------------------------------------------------------------:|
|    **user**     |      `id`       |     Entier      |          Non null, Primary key           |                   Identifiant d’un utilisateur                   |
|    **user**     |      `nom`      |  Varchar(100)   |                 Non null                 |                       Nom d’un utilisateur                       |
|    **user**     |     `email`     |  Varchar(100)   |                 Non null                 |                 Adresse e-mail d’un utilisateur                  |
|    **user**     |   `password`    |  Varchar(100)   |      Non null, Minimum 8 caractères      |                  Mot de passe d’un utilisateur                   |
|    **user**     | `date_creation` |      Date       |                 Non null                 |           Date de création du compte d’un utilisateur            |
|    **user**     |    `role_id`    |     Entier      |          Non null, Foreign key           |               Identifiant du rôle d’un utilisateur               |
|    **role**     |      `id`       |     Entier      |          Non null, Primary key           |                      Identifiant d’un role                       |
|    **role**     |      `nom`      |  Varchar(100)   |                 Non null                 |                          Nom d’un role                           |
| **commentaire** |      `id`       |     Entier      |          Non null, Primary key           |                   Identifiant d’un commentaire                   |
| **commentaire** |    `contenu`    |  Varchar(100)   |                 Non null                 |                     Contenu d’un commentaire                     |
| **commentaire** |     `date`      |      Date       |                 Non null                 |                   Date de post du commentaire                    |
| **commentaire** |     `note`      |     Decimal     | Non null, Inférieur à 5 et supérieur à 0 | Note attribuée (en étoile) par l’utilisateur sur son commentaire |
| **commentaire** |    `id_user`    |     Entier      |           Non nul, Foreign key           |      Identifiant de l’utilisateur ayant créé le commentaire      |
| **commentaire** | `id_partition`  |     Entier      |          Non null, Foreign key           |              Identifiant de la partition commentée               |
|  **partition**  |      `id`       |     Entier      |          Non null, Primary key           |                   Identifiant d’une partition                    |
|  **partition**  |      `nom`      |  Varchar(100)   |                 Non null                 |                       Nom d’une partition                        |
|  **partition**  |  `id_createur`  |     Entier      |          Non null, Foreign key           |             Identifiant du créateur de la partition              |
|  **partition**  | `id_categorie`  |     Entier      |          Non null, Foreign key           |           Identifiant de la catégorie de la partition            |
|  **partition**  |    `id_like`    |     Entier      |          Non null, Foreign key           |                 Identifiant du like (ou dislike)                 |
|  **categorie**  |      `id`       |     Entier      |          Non null, Primary key           |                   Identifiant de la catégorie                    |
|  **categorie**  |      `nom`      |  Varchar(100)   |                 Non null                 |                       Nom de la catégorie                        |
|    **like**     |      `id`       |     Entier      |          Non null, Primary key           |                       Identifiant du like                        |
|    **like**     |   `est_like`    |     Boolean     |                 Non null                 |                           Etat du like                           |
|    **like**     | `id_partition`  |     Entier      |          Non null, Foreign key           |             Identifiant d’une partition pour le like             |
|    **like**     |    `id_user`    |     Entier      |          Non null, Foreign key           |            Identifiant d’un utilisateur pour le like             |
| **instrument**  |      `id`       |     Entier      |          Non null, Primary key           |                   Identifiant d’un instrument                    |
| **instrument**  |      `nom`      |  Varchar(100)   |                 Non null                 |                       Nom d’un instrument                        |
| **arrangement** |      `id`       |     Entier      |          Non null, Primary key           |                   Identifiant d’un arrangement                   |
| **arrangement** |      `nom`      |  Varchar(100)   |                 Non null                 |                       Nom d’un arrangement                       |
| **arrangement** | `id_instrument` |     Entier      |          Non null, Foreign key           |         Identifiant d’un instrument dans un arrangement          |
| **arrangement** | `id_partition`  |     Entier      |          Non null, Foreign key           |         Identifiant d’une partition dans un arrangement          |
