# Projet LenSymphony-Web

Ce document présente la conception de la base de données pour le Sprint 1 de l'application collaborative **LenSymphony-Web**.

---

## 1. Dictionnaire de Données

Ce tableau décrit la structure détaillée de la base de données.

| Nom de la Table | Nom du Champ | Type de Données | Contraintes | Description |
| :--- | :--- | :--- | :--- | :--- |
| **user** | `id` | Entier | Non null, Primary key | Identifiant d’un utilisateur |
| **user** | `nom` | Varchar(100) | Non null | Nom d’un utilisateur |
| **user** | `email` | Varchar(100) | Non null | Adresse e-mail d’un utilisateur |
| **user** | `password` | Varchar(100) | Non null, Min 8 car. | Mot de passe d’un utilisateur |
| **user** | `date_creation` | Date | Non null | Date de création du compte |
| **user** | `role` | Varchar(100) | Non null | Rôle d’un utilisateur |
| **commentaire** | `id` | Entier | Non null, Primary key | Identifiant d’un commentaire |
| **commentaire** | `contenu` | Varchar(100) | Non null | Contenu d’un commentaire |
| **commentaire** | `date` | Date | Non null | Date de post du commentaire |
| **commentaire** | `note` | Decimal | Non null, >0 et <5 | Note attribuée (étoiles) |
| **commentaire** | `id_user` | Entier | Non null, Foreign key | Auteur du commentaire |
| **commentaire** | `id_arrangement` | Entier | Non null, Foreign key | Arrangement commenté |
| **partition** | `id` | Entier | Non null, Primary key | Identifiant d’une partition |
| **partition** | `nom` | Varchar(100) | Non null | Nom d’une partition |
| **partition** | `id_createur` | Entier | Non null, Foreign key | Créateur de la partition |
| **partition** | `categorie` | Varchar(100) | Non null | Catégorie de la partition |
| **like** | `est_like` | Boolean | Non null | Etat du like |
| **like** | `id_arrangement` | Entier | Non null, Foreign key | Arrangement liké |
| **like** | `id_user` | Entier | Non null, Foreign key | Utilisateur qui like |
| **instrument** | `id` | Entier | Non null, Primary key | Identifiant d’un instrument |
| **instrument** | `nom` | Varchar(100) | Non null | Nom d’un instrument |
| **arrangement** | `id` | Entier | Non null, Primary key | Identifiant d’un arrangement |
| **arrangement** | `nom` | Varchar(100) | Non null | Nom d’un arrangement |
| **arrangement** | `id_instrument` | Entier | Non null, Foreign key | Instrument principal |
| **arrangement** | `id_partition` | Entier | Non null, Foreign key | Partition parente |
| **piste** | `id_instrument` | Entier | Non null, Foreign key | Instrument de la piste |
| **piste** | `id_arrangement` | Entier | Non null, Foreign key | Arrangement lié |

---

## 2. Diagrammes UML

### Modèle Conceptuel de Données (MCD)

Le diagramme ci-dessous représente les entités du système et leurs relations sémantiques.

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

' Relations
User "1" -- "*" Partition : crée >

' Structure musicale
Partition "1" -- "*" Arrangement : possède >
Instrument "1" -- "*" Arrangement : instrument_principal >
Arrangement "*" -- "*" Instrument : pistes_audio >

' Interactions sociales sur l'Arrangement
User "1" -- "*" Commentaire : écrit >
Arrangement "1" -- "*" Commentaire : reçoit >

User "1" -- "*" Like : émet >
Arrangement "1" -- "*" Like : reçoit >
@enduml
```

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
    id_instrument: INT <<FK>>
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

class like {
    id_arrangement: INT <<PK, FK>>
    id_user: INT <<PK, FK>>
    est_like: BOOLEAN
}

class piste {
    id_arrangement: INT <<PK, FK>>
    id_instrument: INT <<PK, FK>>
}

' Relations (Clés étrangères)
user "1" <-- "*" partition : id_createur

partition "1" <-- "*" arrangement : id_partition
instrument "1" <-- "*" arrangement : id_instrument

user "1" <-- "*" commentaire : id_user
arrangement "1" <-- "*" commentaire : id_arrangement

arrangement "1" <-- "*" like : id_arrangement
user "1" <-- "*" like : id_user

arrangement "1" <-- "*" piste : id_arrangement
instrument "1" <-- "*" piste : id_instrument
@enduml
```
