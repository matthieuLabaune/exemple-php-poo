# 📦 Session vs 🗄️ Base de données

## Différence fondamentale

```mermaid
flowchart TB
    subgraph SESSION["📦 SESSION"]
        S1["Stockage TEMPORAIRE"]
        S2["Durée : session navigateur"]
        S3["Lié à UN utilisateur"]
        S4["Données volatiles"]
        S5["Stocké sur le serveur<br/>(fichier ou mémoire)"]
        S6["Identifié par PHPSESSID"]
    end

    subgraph DATABASE["🗄️ BASE DE DONNÉES"]
        D1["Stockage PERMANENT"]
        D2["Durée : illimitée"]
        D3["Partagé entre TOUS les utilisateurs"]
        D4["Données persistantes"]
        D5["Stocké sur disque<br/>(MySQL, PostgreSQL...)"]
        D6["Identifié par clé primaire (ID)"]
    end

    U1["👤 Utilisateur A"] --> SESSION
    U2["👤 Utilisateur B"] --> SESSION2["📦 Sa propre session"]

    U1 --> DATABASE
    U2 --> DATABASE
```

## Quand utiliser quoi ?

```mermaid
flowchart TB
    Q["❓ Quelle donnée stocker ?"]

    Q --> T1{"Doit survivre à<br/>la fermeture du navigateur ?"}

    T1 -->|"NON"| SESSION["📦 SESSION"]
    T1 -->|"OUI"| T2{"Doit être partagée<br/>entre utilisateurs ?"}

    T2 -->|"NON"| COOKIE["🍪 COOKIE<br/>(préférences personnelles)"]
    T2 -->|"OUI"| DATABASE["🗄️ DATABASE"]

    subgraph EXEMPLES_SESSION["Exemples SESSION"]
        ES1["✅ Utilisateur connecté"]
        ES2["✅ Panier d'achat temporaire"]
        ES3["✅ Messages flash"]
        ES4["✅ Token CSRF"]
        ES5["✅ Étapes d'un formulaire multi-pages"]
    end

    subgraph EXEMPLES_DB["Exemples DATABASE"]
        ED1["✅ Compte utilisateur"]
        ED2["✅ Commandes passées"]
        ED3["✅ Articles du blog"]
        ED4["✅ Historique des achats"]
        ED5["✅ Messages / commentaires"]
    end

    SESSION --> EXEMPLES_SESSION
    DATABASE --> EXEMPLES_DB
```

## Cycle de vie comparé

```mermaid
sequenceDiagram
    participant U as 👤 Utilisateur
    participant B as 🖥️ Navigateur
    participant S as 📦 Session
    participant DB as 🗄️ Database

    Note over U,DB: 1️⃣ L'UTILISATEUR SE CONNECTE

    U->>B: Login (email + password)
    B->>DB: SELECT * FROM users WHERE email = ?
    DB-->>B: User trouvé (id=42)
    B->>S: $_SESSION['user_id'] = 42
    Note right of S: Session créée<br/>Temporaire !

    Note over U,DB: 2️⃣ L'UTILISATEUR NAVIGUE

    U->>B: Ajoute produit au panier
    B->>S: $_SESSION['panier'][] = $produit
    Note right of S: Panier en session<br/>NON sauvegardé en DB

    U->>B: Passe commande
    B->>S: Lit $_SESSION['panier']
    B->>DB: INSERT INTO commandes (...)
    Note right of DB: Commande sauvegardée<br/>PERMANENT !
    B->>S: unset($_SESSION['panier'])
    Note right of S: Panier vidé

    Note over U,DB: 3️⃣ L'UTILISATEUR FERME LE NAVIGATEUR

    U->>B: Ferme l'onglet / navigateur
    B->>S: Session expirée
    Note right of S: ❌ SESSION DÉTRUITE<br/>Panier perdu si non commandé

    Note over U,DB: 4️⃣ L'UTILISATEUR REVIENT PLUS TARD

    U->>B: Ouvre le site
    B->>S: Nouvelle session (vide)
    U->>B: Se reconnecte
    B->>DB: SELECT * FROM commandes WHERE user_id = 42
    DB-->>B: Historique des commandes
    Note right of DB: ✅ DONNÉES TOUJOURS LÀ
```

## Tableau comparatif

| Critère | 📦 Session | 🗄️ Base de données |
|---------|-----------|---------------------|
| **Durée de vie** | Temporaire (session navigateur) | Permanente |
| **Portée** | 1 utilisateur | Tous les utilisateurs |
| **Stockage** | Fichier serveur / RAM | Disque (MySQL, etc.) |
| **Performance** | Très rapide | Plus lent (requêtes SQL) |
| **Capacité** | Limitée (~quelques Mo) | Illimitée |
| **Survit au redémarrage serveur** | ❌ Non (sauf config) | ✅ Oui |
| **Partageable entre serveurs** | ❌ Non (sauf Redis) | ✅ Oui |
| **Requiert connexion** | Non | Oui |

## Architecture typique

```mermaid
flowchart TB
    subgraph CLIENT["🖥️ CLIENT"]
        Browser["Navigateur"]
        Cookie["🍪 Cookie PHPSESSID"]
    end

    subgraph SERVER["🖧 SERVEUR"]
        PHP["⚙️ PHP"]

        subgraph TEMP["Données TEMPORAIRES"]
            Session["📦 $_SESSION"]
            SessionFile["Fichier session<br/>/tmp/sess_abc123"]
        end

        subgraph PERM["Données PERMANENTES"]
            DB[(🗄️ MySQL)]
            Tables["Tables :<br/>- users<br/>- products<br/>- orders"]
        end
    end

    Browser <-->|"PHPSESSID"| Cookie
    Cookie <-->|"Identifie"| Session
    Session <-->|"Stocké dans"| SessionFile

    PHP <--> Session
    PHP <-->|"SQL Queries"| DB
    DB --- Tables
```

## Exemple de code : Login avec Session + DB

```php
<?php
session_start();

// 1. VÉRIFICATION EN BASE DE DONNÉES (permanent)
function login(string $email, string $password, PDO $pdo): bool
{
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // 2. STOCKAGE EN SESSION (temporaire)
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        return true;
    }
    return false;
}

// 3. VÉRIFICATION DE CONNEXION (via session)
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

// 4. RÉCUPÉRATION DES DONNÉES UTILISATEUR (via DB)
function getUserData(PDO $pdo): ?array
{
    if (!isLoggedIn()) {
        return null;
    }

    // On utilise l'ID stocké en session pour requêter la DB
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// 5. DÉCONNEXION (supprime la session)
function logout(): void
{
    $_SESSION = [];
    session_destroy();
}
```

## Exemple : Panier d'achat

```php
<?php
session_start();

// PANIER EN SESSION (temporaire, le temps de la visite)
function addToCart(int $productId, int $quantity): void
{
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $_SESSION['cart'][$productId] = $quantity;
}

function getCart(): array
{
    return $_SESSION['cart'] ?? [];
}

// COMMANDE EN DATABASE (permanent, historique)
function checkout(PDO $pdo): int
{
    $cart = getCart();

    if (empty($cart)) {
        throw new Exception("Panier vide");
    }

    // Créer la commande en DB
    $stmt = $pdo->prepare("
        INSERT INTO orders (user_id, total, created_at)
        VALUES (?, ?, NOW())
    ");
    $stmt->execute([$_SESSION['user_id'], calculateTotal($cart)]);
    $orderId = $pdo->lastInsertId();

    // Ajouter les lignes de commande en DB
    $stmt = $pdo->prepare("
        INSERT INTO order_items (order_id, product_id, quantity)
        VALUES (?, ?, ?)
    ");
    foreach ($cart as $productId => $quantity) {
        $stmt->execute([$orderId, $productId, $quantity]);
    }

    // Vider le panier de la session
    unset($_SESSION['cart']);

    return $orderId;
}
```

## Résumé visuel

```mermaid
flowchart LR
    subgraph VOLATILE["⏳ DONNÉES TEMPORAIRES"]
        S1["Session active"]
        S2["Panier en cours"]
        S3["Token CSRF"]
        S4["Messages flash"]
    end

    subgraph PERSISTENT["💾 DONNÉES PERMANENTES"]
        D1["Comptes utilisateurs"]
        D2["Commandes passées"]
        D3["Produits"]
        D4["Contenu du site"]
    end

    SESSION["📦 SESSION"]
    DB["🗄️ DATABASE"]

    VOLATILE --> SESSION
    PERSISTENT --> DB

    SESSION -.->|"Après commande"| DB
```

**Règle d'or :**
- **Session** = Ce dont j'ai besoin MAINTENANT (pendant cette visite)
- **Database** = Ce dont j'aurai besoin PLUS TARD (historique, données permanentes)
