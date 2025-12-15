# Projet LenSymphony-Web



## Dictionnaire de Données de LenSymphony-Web (MLD)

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
