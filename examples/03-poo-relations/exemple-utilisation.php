<?php
/**
 * ╔════════════════════════════════════════════════════════════════╗
 * ║           EXEMPLE COMPLET - RELATIONS POO                       ║
 * ╠════════════════════════════════════════════════════════════════╣
 * ║                                                                 ║
 * ║  Ce fichier demontre TOUS les concepts POO en action :         ║
 * ║                                                                 ║
 * ║  1. CLASSE SIMPLE      : ToyType                               ║
 * ║  2. ASSOCIATION        : Toy -> ToyType                        ║
 * ║  3. AGREGATION         : ToyBoxItem -> Toy                     ║
 * ║  4. COMPOSITION        : ToyBox -> ToyBoxItem                  ║
 * ║  5. COLLECTION         : array<ToyBoxItem>                     ║
 * ║  6. ENCAPSULATION      : private + getters/setters             ║
 * ║  7. TYPE HINTS         : parametres et retours types           ║
 * ║  8. NAVIGATION         : $toy->getType()->getName()            ║
 * ║                                                                 ║
 * ╚════════════════════════════════════════════════════════════════╝
 *
 * DIAGRAMME DES RELATIONS :
 *
 * ┌─────────┐         ┌─────────────┐         ┌───────┐         ┌──────────┐
 * │ ToyBox  │◆───────>│ ToyBoxItem  │◇───────>│  Toy  │────────>│ ToyType  │
 * └─────────┘         └─────────────┘         └───────┘         └──────────┘
 *   COMPOSITION         AGREGATION            ASSOCIATION
 *   (cree les items)    (reference)           (reference)
 *
 * LEGENDE :
 * ◆ Losange plein  = COMPOSITION (le parent cree l'enfant)
 * ◇ Losange vide   = AGREGATION (reference un objet existant)
 * → Fleche simple  = ASSOCIATION (relation "a un")
 */

require_once __DIR__ . '/ToyBox.php';

echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║           DEMONSTRATION DES RELATIONS POO                       ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

// ┌─────────────────────────────────────────────────────────────────────┐
// │ 1. CLASSE SIMPLE - ToyType                                          │
// │                                                                     │
// │ Une classe basique avec encapsulation (private + getters/setters)   │
// └─────────────────────────────────────────────────────────────────────┘

echo "┌─────────────────────────────────────────────────────────────────┐\n";
echo "│ 1. CLASSE SIMPLE - Creation des types de jouets                 │\n";
echo "└─────────────────────────────────────────────────────────────────┘\n\n";

$figurine = new ToyType(1, "Figurine", "Personnages a collectionner");
$lego = new ToyType(2, "Lego", "Briques de construction");
$peluche = new ToyType(3, "Peluche", "Animaux en peluche tout doux");

echo "  Types crees (ENCAPSULATION - on utilise getName()) :\n";
echo "  - " . $figurine->getName() . " : " . $figurine->getDescription() . "\n";
echo "  - " . $lego->getName() . " : " . $lego->getDescription() . "\n";
echo "  - " . $peluche->getName() . " : " . $peluche->getDescription() . "\n";

// ┌─────────────────────────────────────────────────────────────────────┐
// │ 2. ASSOCIATION - Toy "a un" ToyType                                 │
// │                                                                     │
// │ Le Toy contient une REFERENCE vers un ToyType existant              │
// │ Le ToyType peut etre partage par plusieurs Toys                     │
// └─────────────────────────────────────────────────────────────────────┘

echo "\n┌─────────────────────────────────────────────────────────────────┐\n";
echo "│ 2. ASSOCIATION - Toy 'a un' ToyType                             │\n";
echo "└─────────────────────────────────────────────────────────────────┘\n\n";

$buzz = new Toy(1, "Buzz l'eclair", $figurine);       // Buzz A UN type Figurine
$woody = new Toy(2, "Woody", $figurine);              // Woody A UN type Figurine (meme type!)
$chateau = new Toy(3, "Chateau fort", $lego);         // Chateau A UN type Lego
$rex = new Toy(4, "Rex le dinosaure", $peluche, true); // Rex est casse

$buzzName = $buzz->display();


echo "  Jouets crees (chaque jouet A UN type) :\n";
echo "  - " . $buzz->display() . "\n";
echo "  - " . $woody->display() . "\n";
echo "  - " . $chateau->display() . "\n";
echo "  - " . $rex->display() . "\n";

echo "\n  Note : Buzz et Woody partagent le MEME objet \$figurine\n";
echo "  C'est une ASSOCIATION : le type existe independamment\n";

// ┌─────────────────────────────────────────────────────────────────────┐
// │ 3. NAVIGATION dans les relations                                    │
// │                                                                     │
// │ On peut "naviguer" d'un objet a l'autre via les getters             │
// │ $toy->getType()->getName() = chainer les appels                     │
// └─────────────────────────────────────────────────────────────────────┘

echo "\n┌─────────────────────────────────────────────────────────────────┐\n";
echo "│ 3. NAVIGATION - Traverser les relations                         │\n";
echo "└─────────────────────────────────────────────────────────────────┘\n\n";

echo "  NAVIGATION : \$toy->getType()->getName()\n\n";
echo "  - Buzz -> Type = " . $buzz->getType()->getName() . "\n";
echo "  - Woody -> Type = " . $woody->getType()->getName() . "\n";
echo "  - Chateau -> Type = " . $chateau->getType()->getName() . "\n";

echo "\n  Meme type ? " . ($buzz->getType() === $woody->getType() ? "OUI" : "NON") . "\n";
echo "  (Buzz et Woody pointent vers le meme objet ToyType)\n";

// ┌─────────────────────────────────────────────────────────────────────┐
// │ 4. COMPOSITION + COLLECTION - ToyBox contient des ToyBoxItem        │
// │                                                                     │
// │ COMPOSITION : la ToyBox CREE ses ToyBoxItem (new ToyBoxItem)        │
// │ COLLECTION  : stocke plusieurs objets dans un tableau               │
// └─────────────────────────────────────────────────────────────────────┘

echo "\n┌─────────────────────────────────────────────────────────────────┐\n";
echo "│ 4. COMPOSITION + COLLECTION - La boite a jouets                 │\n";
echo "└─────────────────────────────────────────────────────────────────┘\n\n";

$toyBox = new ToyBox();

echo "  Boite creee (COLLECTION vide au depart)\n";
echo "  isEmpty() ? " . ($toyBox->isEmpty() ? "Oui" : "Non") . "\n\n";

// COMPOSITION : addToy() CREE un ToyBoxItem en interne
$toyBox->addToy($buzz, 2);       // 2 Buzz
$toyBox->addToy($woody, 1);      // 1 Woody
$toyBox->addToy($chateau, 1);    // 1 Chateau
$toyBox->addToy($buzz);          // +1 Buzz (AGREGATION : meme Toy, quantite augmentee)

echo "  Apres ajouts (COMPOSITION : ToyBoxItem crees par ToyBox) :\n";
echo "  - Types differents : " . $toyBox->count() . "\n";
echo "  - Total jouets     : " . $toyBox->getTotalQuantity() . "\n";

// ┌─────────────────────────────────────────────────────────────────────┐
// │ 5. ITERATION sur une COLLECTION                                     │
// │                                                                     │
// │ On parcourt la collection avec foreach                              │
// │ Chaque element est un ToyBoxItem                                    │
// └─────────────────────────────────────────────────────────────────────┘

echo "\n┌─────────────────────────────────────────────────────────────────┐\n";
echo "│ 5. ITERATION - Parcourir la collection                          │\n";
echo "└─────────────────────────────────────────────────────────────────┘\n\n";

echo "  foreach (\$toyBox->getItems() as \$item) :\n\n";

foreach ($toyBox->getItems() as $item) {
    // NAVIGATION a travers les relations :
    // $item (ToyBoxItem) -> getToy() (Toy) -> getType() (ToyType) -> getName()
    $toyName = $item->getToy()->getName();
    $typeName = $item->getToy()->getType()->getName();
    $quantity = $item->getQuantity();

    echo "    - {$toyName} x{$quantity} (Type: {$typeName})\n";
}

// ┌─────────────────────────────────────────────────────────────────────┐
// │ 6. DELEGATION - Les methodes appellent d'autres methodes            │
// │                                                                     │
// │ ToyBoxItem->playAll() appelle Toy->play()                           │
// │ C'est un principe cle de la COMPOSITION                             │
// └─────────────────────────────────────────────────────────────────────┘

echo "\n┌─────────────────────────────────────────────────────────────────┐\n";
echo "│ 6. DELEGATION - Appeler les methodes des objets contenus        │\n";
echo "└─────────────────────────────────────────────────────────────────┘\n\n";

echo "  \$item->playAll() DELEGUE vers \$toy->play() :\n\n";

foreach ($toyBox->getItems() as $item) {
    echo "    " . $item->playAll() . "\n";
}

// ┌─────────────────────────────────────────────────────────────────────┐
// │ 7. METHODES METIER - Logique encapsulee                             │
// │                                                                     │
// │ getBrokenToys() : filtre la collection                              │
// │ repairAll() : modifie les objets contenus                           │
// └─────────────────────────────────────────────────────────────────────┘

echo "\n┌─────────────────────────────────────────────────────────────────┐\n";
echo "│ 7. METHODES METIER - Logique encapsulee                         │\n";
echo "└─────────────────────────────────────────────────────────────────┘\n\n";

// Ajouter Rex (casse)
$toyBox->addToy($rex);

echo "  FILTRER la collection : getBrokenToys()\n";
$brokenToys = $toyBox->getBrokenToys();
echo "  Jouets casses : " . count($brokenToys) . "\n";
foreach ($brokenToys as $toy) {
    echo "    - " . $toy->getName() . "\n";
}

echo "\n  ACTION sur la collection : repairAll()\n";
$repaired = $toyBox->repairAll();
echo "  Jouets repares : {$repaired}\n";

echo "\n  Verification apres reparation :\n";
echo "  Jouets casses : " . count($toyBox->getBrokenToys()) . "\n";

// ┌─────────────────────────────────────────────────────────────────────┐
// │ 8. TYPE HINTS - Securite des types                                  │
// │                                                                     │
// │ Les parametres sont types : on ne peut pas passer n'importe quoi   │
// │ Le compilateur/runtime verifie les types                            │
// └─────────────────────────────────────────────────────────────────────┘

echo "\n┌─────────────────────────────────────────────────────────────────┐\n";
echo "│ 8. TYPE HINTS - Securite des types                              │\n";
echo "└─────────────────────────────────────────────────────────────────┘\n\n";

/**
 * TYPE HINTS : les parametres et retours sont types
 *
 * @param ToyBox $box  Doit etre un ToyBox (pas un tableau!)
 * @param Toy $toy     Doit etre un Toy
 * @param int $qty     Doit etre un entier
 * @return bool        Retourne un booleen
 */
function addIfPlayable(ToyBox $box, Toy $toy, int $qty = 1): bool
{
    if ($toy->isPlayable()) {
        $box->addToy($toy, $qty);
        return true;
    }
    return false;
}

$ballon = new Toy(5, "Ballon", $peluche);
$robotCasse = new Toy(6, "Robot", $figurine, true);

echo "  Fonction typee : addIfPlayable(ToyBox \$box, Toy \$toy, int \$qty)\n\n";

$added = addIfPlayable($toyBox, $ballon, 3);
echo "  Ballon (OK) ajoute ? " . ($added ? "Oui" : "Non") . "\n";

$added = addIfPlayable($toyBox, $robotCasse);
echo "  Robot (casse) ajoute ? " . ($added ? "Oui" : "Non") . "\n";

// ┌─────────────────────────────────────────────────────────────────────┐
// │ RESUME FINAL                                                        │
// └─────────────────────────────────────────────────────────────────────┘

echo "\n╔════════════════════════════════════════════════════════════════╗\n";
echo "║                     RESUME FINAL                                ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

echo "  Boite a jouets finale :\n";
echo "  ├─ Types differents : " . $toyBox->count() . "\n";
echo "  ├─ Total jouets     : " . $toyBox->getTotalQuantity() . "\n";
echo "  └─ Jouets casses    : " . count($toyBox->getBrokenToys()) . "\n";

echo "\n  ┌─────────────────────────────────────────────────────────────┐\n";
echo "  │ CONCEPTS UTILISES DANS CET EXEMPLE                          │\n";
echo "  ├─────────────────────────────────────────────────────────────┤\n";
echo "  │ CLASSE SIMPLE    : ToyType (encapsulation basique)          │\n";
echo "  │ ASSOCIATION      : Toy -> ToyType (reference partagee)      │\n";
echo "  │ AGREGATION       : ToyBoxItem -> Toy (reference externe)    │\n";
echo "  │ COMPOSITION      : ToyBox -> ToyBoxItem (cree en interne)   │\n";
echo "  │ COLLECTION       : array<ToyBoxItem> (tableau d'objets)     │\n";
echo "  │ ENCAPSULATION    : private + getters/setters                │\n";
echo "  │ DELEGATION       : playAll() appelle play()                 │\n";
echo "  │ NAVIGATION       : \$toy->getType()->getName()               │\n";
echo "  │ TYPE HINTS       : ToyBox \$box, Toy \$toy, int \$qty          │\n";
echo "  └─────────────────────────────────────────────────────────────┘\n";
