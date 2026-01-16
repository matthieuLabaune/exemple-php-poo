# 🌐 Fonctionnement du Web avec PHP

## Cycle Requête/Réponse HTTP complet

```mermaid
sequenceDiagram
    participant Client as 🖥️ Client<br/>(Navigateur)
    participant HTTP as 🌐 HTTP<br/>(Protocole)
    participant Serveur as 🖧 Serveur Web<br/>(Apache/Nginx)
    participant PHP as ⚙️ PHP<br/>(Interpréteur)
    participant DB as 🗄️ Base de données<br/>(MySQL)

    Note over Client,DB: 📤 REQUÊTE (Request)

    Client->>HTTP: GET /users.php ou POST /login.php

    Note right of Client: GET : données dans l'URL<br/>POST : données dans le corps

    HTTP->>Serveur: Requête HTTP<br/>+ Headers + Données

    Serveur->>PHP: Exécute le script .php

    PHP->>PHP: $_GET['id']<br/>$_POST['email']

    PHP->>DB: Requête SQL<br/>(SELECT, INSERT, UPDATE)

    DB-->>PHP: Résultats (données)

    PHP->>PHP: Traitement + Génération HTML

    Note over Client,DB: 📥 RÉPONSE (Response)

    PHP-->>Serveur: Code HTML généré

    Serveur-->>HTTP: Réponse HTTP<br/>Code statut (200, 404, 500)

    HTTP-->>Client: HTML + CSS + JS

    Client->>Client: Affiche la page
```

## Différence GET vs POST

```mermaid
flowchart TB
    subgraph CLIENT["🖥️ CLIENT (Navigateur)"]
        A[Utilisateur]
        F1["Formulaire<br/>method='GET'"]
        F2["Formulaire<br/>method='POST'"]
        URL[Lien / URL directe]
    end

    subgraph GET["📗 Requête GET"]
        G1["URL visible<br/>page.php?nom=Jean&age=25"]
        G2["✅ Bookmarkable<br/>✅ Historique navigateur<br/>❌ Limité ~2000 caractères<br/>❌ Données visibles dans l'URL"]
    end

    subgraph POST["📕 Requête POST"]
        P1["URL simple<br/>page.php"]
        P2["Corps de la requête<br/>(données cachées)"]
        P3["❌ Non bookmarkable<br/>✅ Pas de limite de taille<br/>✅ Données non visibles<br/>✅ Pour données sensibles"]
    end

    subgraph SERVEUR["🖧 SERVEUR PHP"]
        SG["$_GET['nom']<br/>$_GET['age']"]
        SP["$_POST['email']<br/>$_POST['password']"]
        TRAIT[Traitement PHP]
        DB[(Base de données)]
    end

    A --> URL --> G1
    A --> F1 --> G1
    A --> F2 --> P1

    G1 --> G2 --> SG
    P1 --> P2 --> P3 --> SP

    SG --> TRAIT
    SP --> TRAIT
    TRAIT <--> DB
```

## Tableau récapitulatif

| Concept | Stockage | Durée | Sécurité | Utilisation |
|---------|----------|-------|----------|-------------|
| **$_GET** | URL | Requête | ❌ Visible | Filtres, pagination, recherche |
| **$_POST** | Corps HTTP | Requête | ⚠️ Caché | Formulaires, données sensibles |

## Superglobales PHP (GET & POST)

```php
<?php
// GET - Données dans l'URL
// Exemple: page.php?id=5&name=Jean
$id = $_GET['id'];       // 5
$name = $_GET['name'];   // "Jean"

// POST - Données du formulaire
// <form method="POST" action="login.php">
$email = $_POST['email'];
$password = $_POST['password'];
```

## Codes de statut HTTP

| Code | Signification | Description |
|------|---------------|-------------|
| **200** | OK | Requête réussie |
| **201** | Created | Ressource créée (après POST) |
| **301** | Moved Permanently | Redirection permanente |
| **302** | Found | Redirection temporaire |
| **400** | Bad Request | Requête mal formée |
| **401** | Unauthorized | Authentification requise |
| **403** | Forbidden | Accès interdit |
| **404** | Not Found | Page non trouvée |
| **500** | Internal Server Error | Erreur serveur |
