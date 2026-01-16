# 🏗️ Programmation Orientée Objet (POO) en PHP

## Pourquoi la POO ?

```mermaid
flowchart LR
    subgraph AVANT["❌ AVANT (Procédural)"]
        A1["Tableau associatif"]
        A2["Fonctions séparées"]
        A3["Données non protégées"]
    end

    subgraph APRES["✅ APRÈS (POO)"]
        B1["Objet structuré"]
        B2["Méthodes intégrées"]
        B3["Données encapsulées"]
    end

    AVANT -->|"Évolution"| APRES

    C["✨ Avantages :<br/>Code organisé, réutilisable,<br/>maintenable, auto-documenté"]
    APRES --> C
```

## Classe et Objet

```mermaid
flowchart TB
    subgraph CLASSE["📦 CLASSE (Le moule)"]
        C1["class Product { }"]
        C2["Propriétés (données)"]
        C3["Méthodes (comportements)"]
    end

    subgraph OBJETS["🎯 OBJETS (Les instances)"]
        O1["$tshirt = new Product()"]
        O2["$jean = new Product()"]
        O3["$chaussure = new Product()"]
    end

    CLASSE -->|"new"| O1
    CLASSE -->|"new"| O2
    CLASSE -->|"new"| O3

    NOTE["Une classe = un plan<br/>Un objet = une réalisation concrète"]
```

## Structure d'une classe

```mermaid
flowchart TB
    subgraph CLASS["class Product { }"]
        subgraph PROPS["📊 Propriétés (données)"]
            P1["public string $name"]
            P2["public float $price"]
            P3["public int $stock"]
        end

        subgraph METHODS["⚡ Méthodes (comportements)"]
            M1["public function display()"]
            M2["public function getPriceIncludingTax()"]
        end
    end

    ACCESS["Accès avec -><br/>$product->name<br/>$product->display()"]

    CLASS --> ACCESS
```

## Le constructeur __construct()

```mermaid
sequenceDiagram
    participant Code as 📝 Code
    participant New as new Product()
    participant Construct as __construct()
    participant Objet as 🎯 Objet

    Code->>New: $p = new Product("T-shirt", 29.99)
    New->>Construct: Appel automatique
    Construct->>Construct: $this->name = "T-shirt"
    Construct->>Construct: $this->price = 29.99
    Construct-->>Objet: Objet initialisé
    Objet-->>Code: Retourne $p
```

```mermaid
flowchart TB
    subgraph CLASSIQUE["Syntaxe classique"]
        CL1["public function __construct(<br/>    string $name,<br/>    float $price<br/>) {<br/>    $this->name = $name;<br/>    $this->price = $price;<br/>}"]
    end

    subgraph MODERNE["✨ Syntaxe PHP 8+ (recommandée)"]
        MO1["public function __construct(<br/>    public string $name,<br/>    public float $price<br/>) {}"]
    end

    CLASSIQUE -.->|"Équivalent"| MODERNE
    NOTE["Constructor promotion :<br/>Déclare ET initialise en une ligne !"]
    MODERNE --> NOTE
```

## Encapsulation : public vs private

```mermaid
flowchart TB
    subgraph PUBLIC["🟢 public"]
        PU1["Accessible partout"]
        PU2["Depuis la classe ✅"]
        PU3["Depuis l'extérieur ✅"]
    end

    subgraph PRIVATE["🔴 private"]
        PV1["Accessible uniquement<br/>dans la classe"]
        PV2["Depuis la classe ✅"]
        PV3["Depuis l'extérieur ❌"]
    end

    subgraph EXEMPLE["Exemple"]
        E1["$product->name ✅<br/>(si public)"]
        E2["$product->price ❌<br/>(si private)"]
        E3["$product->getPrice() ✅<br/>(getter public)"]
    end
```

## Getters et Setters

```mermaid
flowchart LR
    subgraph OBJET["🎯 Objet Product"]
        PRIVATE["🔒 private $price"]
    end

    subgraph GETTER["📖 Getter (lire)"]
        G["getPrice(): float<br/>return $this->price"]
    end

    subgraph SETTER["✏️ Setter (écrire)"]
        S["setPrice(float $price)<br/>+ validation<br/>$this->price = $price"]
    end

    EXTERNE["🌍 Code externe"]

    EXTERNE -->|"$p->getPrice()"| GETTER
    GETTER -->|"lit"| PRIVATE
    PRIVATE -->|"retourne"| GETTER
    GETTER -->|"25.99"| EXTERNE

    EXTERNE -->|"$p->setPrice(30)"| SETTER
    SETTER -->|"valide & écrit"| PRIVATE
```

## $this : référence à l'objet courant

```mermaid
flowchart TB
    subgraph OBJET["🎯 Objet $tshirt"]
        THIS["$this"]
        NAME["name = 'T-shirt'"]
        PRICE["price = 29.99"]
        METHOD["getPriceIncludingTax()"]
    end

    THIS -->|"$this->name"| NAME
    THIS -->|"$this->price"| PRICE
    THIS -->|"$this->getPriceIncludingTax()"| METHOD

    NOTE["$this = 'moi-même'<br/>L'objet sur lequel on travaille"]
```

## Relations entre classes

```mermaid
flowchart TB
    subgraph RELATION["🔗 Association simple"]
        PRODUCT["Product"]
        CATEGORY["Category"]
        PRODUCT -->|"a une"| CATEGORY
    end

    CODE["$tshirt->getCategory()->getName()"]
    RELATION --> CODE
```

## Composition : Cart contient CartItem

```mermaid
flowchart TB
    subgraph CART["🛒 Cart"]
        ITEMS["items: CartItem[]"]
        ADD["addProduct()"]
        REMOVE["removeProduct()"]
        TOTAL["getTotal()"]
    end

    subgraph CARTITEM["📦 CartItem"]
        CI_PROD["product: Product"]
        CI_QTY["quantity: int"]
        CI_TOTAL["getTotal()"]
    end

    subgraph PRODUCT["🏷️ Product"]
        P_NAME["name"]
        P_PRICE["price"]
    end

    CART -->|"contient"| CARTITEM
    CARTITEM -->|"référence"| PRODUCT
```

```mermaid
sequenceDiagram
    participant Code as 📝 Code
    participant Cart as 🛒 Cart
    participant Item as 📦 CartItem
    participant Product as 🏷️ Product

    Code->>Product: new Product("T-shirt", 29.99)
    Code->>Cart: new Cart()
    Code->>Cart: addProduct($tshirt, 2)
    Cart->>Item: new CartItem($tshirt, 2)
    Cart->>Cart: items[$id] = $item

    Code->>Cart: getTotal()
    Cart->>Item: getTotal()
    Item->>Product: getPrice()
    Product-->>Item: 29.99
    Item-->>Cart: 59.98 (29.99 × 2)
    Cart-->>Code: 59.98
```

## Type hints avec classes

```mermaid
flowchart LR
    subgraph FONCTION["createOrder(Cart $cart, User $user): Order"]
        PARAM1["$cart doit être un Cart"]
        PARAM2["$user doit être un User"]
        RETURN["Retourne un Order"]
    end

    ERR["❌ Si mauvais type → Erreur immédiate"]
    OK["✅ Garantit les bons objets"]

    FONCTION --> ERR
    FONCTION --> OK
```

## Récapitulatif

| Concept | Syntaxe | Rôle |
|---------|---------|------|
| **Classe** | `class Product { }` | Modèle/plan de l'objet |
| **Propriété** | `public string $name;` | Données de l'objet |
| **Méthode** | `public function display() { }` | Comportement de l'objet |
| **Constructeur** | `public function __construct() { }` | Initialise l'objet |
| **Instanciation** | `$p = new Product();` | Crée un objet |
| **public** | `public $name;` | Accessible partout |
| **private** | `private $price;` | Accessible dans la classe uniquement |
| **$this** | `$this->name` | Référence à l'objet courant |
| **Getter** | `getPrice()` | Lire une propriété private |
| **Setter** | `setPrice($val)` | Modifier avec validation |

## Types de relations

| Relation | Exemple | Description |
|----------|---------|-------------|
| **Association** | Product → Category | Un produit *a une* catégorie |
| **Composition** | Cart → CartItem[] | Le panier *contient* des items |

## Collections d'objets

```mermaid
flowchart TB
    subgraph COLLECTION["📚 Collection = Tableau d'objets"]
        ARR["array<Product>"]
        P1["Product #1"]
        P2["Product #2"]
        P3["Product #3"]
    end

    ARR --> P1
    ARR --> P2
    ARR --> P3

    subgraph OPERATIONS["⚡ Opérations courantes"]
        OP1["Ajouter : $products[] = $newProduct"]
        OP2["Parcourir : foreach ($products as $p)"]
        OP3["Filtrer : array_filter()"]
        OP4["Rechercher : trouver par critère"]
    end

    COLLECTION --> OPERATIONS
```

```mermaid
flowchart TB
    subgraph CART["🛒 Cart (gère une collection)"]
        ITEMS["private array $items = []"]
        ADD["addItem(CartItem $item)"]
        REMOVE["removeItem(int $id)"]
        FIND["findItem(int $productId): ?CartItem"]
        ALL["getItems(): array"]
    end

    subgraph USAGE["Utilisation"]
        U1["$cart->addItem($item)"]
        U2["foreach ($cart->getItems() as $item)"]
        U3["$found = $cart->findItem(42)"]
    end

    CART --> USAGE

    NOTE["La classe encapsule le tableau<br/>et expose des méthodes métier"]
    USAGE --> NOTE
```

## Héritage vs Composition

### Héritage (extends)

```mermaid
flowchart TB
    subgraph HERITAGE["🧬 Héritage : 'est un' (is-a)"]
        ANIMAL["class Animal<br/>- name<br/>- eat()<br/>- sleep()"]
        DOG["class Dog extends Animal<br/>- bark()"]
        CAT["class Cat extends Animal<br/>- meow()"]

        DOG -->|"extends"| ANIMAL
        CAT -->|"extends"| ANIMAL
    end

    NOTE["Un Dog EST UN Animal<br/>Il hérite de toutes ses propriétés/méthodes"]
    HERITAGE --> NOTE
```

```mermaid
flowchart TB
    subgraph PROBLEME["❌ Problème de l'héritage profond"]
        A["Vehicle"]
        B["MotorVehicle"]
        C["Car"]
        D["ElectricCar"]
        E["TeslaModelS"]

        B -->|extends| A
        C -->|extends| B
        D -->|extends| C
        E -->|extends| D
    end

    ISSUES["🚨 Problèmes :<br/>- Hiérarchie rigide<br/>- Couplage fort<br/>- Difficile à modifier<br/>- 'Fragile base class problem'"]
    PROBLEME --> ISSUES
```

### Composition (has-a)

```mermaid
flowchart TB
    subgraph COMPOSITION["🧩 Composition : 'a un' (has-a)"]
        CAR["class Car"]
        ENGINE["Engine"]
        WHEELS["Wheels"]
        GPS["GPS"]
        RADIO["Radio"]

        CAR -->|"a un"| ENGINE
        CAR -->|"a des"| WHEELS
        CAR -->|"a un"| GPS
        CAR -->|"a une"| RADIO
    end

    NOTE["Une Car A UN Engine<br/>Les composants sont injectés"]
    COMPOSITION --> NOTE
```

```mermaid
flowchart TB
    subgraph FLEXIBLE["✅ Flexibilité de la composition"]
        CAR["Car"]
        ELECTRIC["ElectricEngine"]
        GASOLINE["GasolineEngine"]
        HYBRID["HybridEngine"]

        CAR -->|"peut avoir"| ELECTRIC
        CAR -->|"peut avoir"| GASOLINE
        CAR -->|"peut avoir"| HYBRID
    end

    AVANTAGE["On peut changer le moteur<br/>sans modifier la classe Car !"]
    FLEXIBLE --> AVANTAGE
```

## Pourquoi préférer la Composition ?

```mermaid
flowchart TB
    subgraph HERITAGE_CONS["❌ Héritage - Inconvénients"]
        H1["Couplage fort avec le parent"]
        H2["Une seule hiérarchie possible"]
        H3["Modification du parent = risque"]
        H4["Héritage de choses inutiles"]
        H5["Difficile à tester"]
    end

    subgraph COMPO_PROS["✅ Composition - Avantages"]
        C1["Couplage faible"]
        C2["Flexibilité maximale"]
        C3["Composants interchangeables"]
        C4["Prend uniquement ce dont on a besoin"]
        C5["Facile à tester (mocks)"]
    end
```

```mermaid
flowchart LR
    subgraph AVANT["❌ Héritage mal utilisé"]
        USER["class User"]
        ADMIN["class Admin extends User"]
        SUPERADMIN["class SuperAdmin extends Admin"]

        ADMIN -->|extends| USER
        SUPERADMIN -->|extends| ADMIN
    end

    subgraph APRES["✅ Composition"]
        USER2["class User"]
        ROLE["interface Role"]
        ADMIN_ROLE["AdminRole"]
        SUPER_ROLE["SuperAdminRole"]

        USER2 -->|"a un"| ROLE
        ADMIN_ROLE -.->|implements| ROLE
        SUPER_ROLE -.->|implements| ROLE
    end

    AVANT -->|"Refactoring"| APRES
```

```mermaid
flowchart TB
    subgraph REGLE["📏 Règle d'or"]
        Q["Posez-vous la question :"]
        ISA["'X EST UN Y' ?<br/>→ Héritage possible"]
        HASA["'X A UN Y' ?<br/>→ Composition"]
    end

    Q --> ISA
    Q --> HASA

    subgraph EXEMPLES["Exemples"]
        E1["Dog EST UN Animal ✅ Héritage OK"]
        E2["Car A UN Engine ✅ Composition"]
        E3["Admin EST UN User ? 🤔<br/>Mieux : User A UN Role"]
    end

    REGLE --> EXEMPLES

    CONSEIL["💡 En cas de doute :<br/>Préférez TOUJOURS la composition"]
    EXEMPLES --> CONSEIL
```

## Résumé : Héritage vs Composition

| Aspect | Héritage | Composition |
|--------|----------|-------------|
| **Relation** | "est un" (is-a) | "a un" (has-a) |
| **Couplage** | Fort | Faible |
| **Flexibilité** | Rigide | Flexible |
| **Réutilisabilité** | Limitée | Élevée |
| **Testabilité** | Difficile | Facile (injection) |
| **Modification** | Risquée | Sûre |
| **Quand l'utiliser** | Relations vraiment hiérarchiques | Par défaut |

## Code exemple complet : Jouets et Boîte à jouets

```mermaid
flowchart TB
    subgraph METAPHORE["🎮 Notre métaphore"]
        TOY["🧸 Toy = Un jouet"]
        TOYBOX["📦 ToyBox = Boîte à jouets<br/>(collection de jouets)"]
        CHILD["👶 Child = Enfant<br/>(a une boîte à jouets)"]
    end

    CHILD -->|"a une"| TOYBOX
    TOYBOX -->|"contient des"| TOY
```

### 1. La classe Toy (un jouet simple)

```php
<?php
// 🧸 Un jouet a un nom et un type
class Toy
{
    public function __construct(
        public string $name,    // "Buzz l'éclair"
        public string $type     // "figurine"
    ) {}

    public function play(): string
    {
        return "Tu joues avec {$this->name} !";
    }
}

// Créer des jouets
$buzz = new Toy("Buzz l'éclair", "figurine");
$lego = new Toy("Château fort", "lego");

echo $buzz->name;    // "Buzz l'éclair"
echo $buzz->play();  // "Tu joues avec Buzz l'éclair !"
```

### 2. La classe ToyBox (collection de jouets)

```php
<?php
// 📦 Une boîte à jouets contient plusieurs jouets
class ToyBox
{
    private array $toys = [];  // Collection vide au départ

    // Ajouter un jouet dans la boîte
    public function add(Toy $toy): void
    {
        $this->toys[] = $toy;
    }

    // Compter les jouets
    public function count(): int
    {
        return count($this->toys);
    }

    // Lister tous les jouets
    public function listAll(): array
    {
        return $this->toys;
    }

    // Trouver un jouet par son nom
    public function find(string $name): ?Toy
    {
        foreach ($this->toys as $toy) {
            if ($toy->name === $name) {
                return $toy;
            }
        }
        return null;  // Pas trouvé
    }
}

// Utilisation
$box = new ToyBox();
$box->add(new Toy("Buzz", "figurine"));
$box->add(new Toy("Woody", "figurine"));
$box->add(new Toy("Château", "lego"));

echo $box->count();  // 3

$woody = $box->find("Woody");
echo $woody->play();  // "Tu joues avec Woody !"
```

### 3. La classe Child (composition : a une boîte)

```php
<?php
// 👶 Un enfant A UNE boîte à jouets (composition)
class Child
{
    private ToyBox $toyBox;  // Composition !

    public function __construct(
        public string $name
    ) {
        $this->toyBox = new ToyBox();  // Chaque enfant a sa boîte
    }

    // L'enfant range un jouet
    public function store(Toy $toy): void
    {
        $this->toyBox->add($toy);
    }

    // L'enfant joue avec un jouet
    public function playWith(string $toyName): string
    {
        $toy = $this->toyBox->find($toyName);

        if ($toy === null) {
            return "{$this->name} n'a pas de jouet nommé {$toyName}";
        }

        return "{$this->name} : " . $toy->play();
    }

    // Combien de jouets a l'enfant ?
    public function countToys(): int
    {
        return $this->toyBox->count();
    }
}

// Utilisation
$emma = new Child("Emma");
$emma->store(new Toy("Buzz", "figurine"));
$emma->store(new Toy("Poupée", "poupée"));

echo $emma->countToys();           // 2
echo $emma->playWith("Buzz");      // "Emma : Tu joues avec Buzz !"
echo $emma->playWith("Robot");     // "Emma n'a pas de jouet nommé Robot"
```

### 4. Héritage vs Composition illustré

```php
<?php
// ❌ HÉRITAGE : Robot EST UN Toy (trop rigide)
class Robot extends Toy
{
    public function __construct(string $name)
    {
        parent::__construct($name, "robot");
    }

    public function dance(): string
    {
        return "{$this->name} danse !";
    }
}

// Problème : et si on veut un robot qui est aussi télécommandé ?
// On ne peut pas hériter de 2 classes en PHP !
```

```php
<?php
// ✅ COMPOSITION : Robot A DES capacités (flexible)
class RobotToy
{
    public function __construct(
        private Toy $toy,           // A un jouet de base
        private bool $canDance,     // Peut danser ?
        private bool $canTalk       // Peut parler ?
    ) {}

    public function play(): string
    {
        $actions = [$this->toy->play()];

        if ($this->canDance) {
            $actions[] = "Il danse !";
        }
        if ($this->canTalk) {
            $actions[] = "Il parle !";
        }

        return implode(" ", $actions);
    }
}

// Flexible : on compose les capacités qu'on veut !
$robot1 = new RobotToy(new Toy("R2D2", "robot"), canDance: false, canTalk: true);
$robot2 = new RobotToy(new Toy("Wall-E", "robot"), canDance: true, canTalk: false);

echo $robot1->play();  // "Tu joues avec R2D2 ! Il parle !"
echo $robot2->play();  // "Tu joues avec Wall-E ! Il danse !"
```

### Récapitulatif visuel

```mermaid
flowchart TB
    subgraph CONCEPTS["Ce qu'on a appris"]
        C1["🧸 Classe Toy<br/>= Encapsulation<br/>(données + comportements)"]
        C2["📦 Classe ToyBox<br/>= Collection<br/>(gérer plusieurs objets)"]
        C3["👶 Classe Child<br/>= Composition<br/>(a une ToyBox)"]
        C4["🤖 RobotToy<br/>= Composition flexible<br/>(a un Toy + capacités)"]
    end

    C1 --> C2
    C2 --> C3
    C3 --> C4

    MORAL["💡 Morale :<br/>Préférez 'a un' (composition)<br/>plutôt que 'est un' (héritage)"]
    CONCEPTS --> MORAL
```
