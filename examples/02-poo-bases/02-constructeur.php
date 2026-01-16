<?php
/**
 * Le Constructeur __construct()
 *
 * Methode speciale appelee automatiquement lors du "new"
 * Permet d'initialiser l'objet avec des valeurs
 */

// ============================================
// VERSION CLASSIQUE
// ============================================

class ToyClassique
{
    public string $name;
    public string $type;
    public bool $isBroken;

    // Le constructeur recoit les parametres et initialise les proprietes
    public function __construct(string $name, string $type, bool $isBroken = false)
    {
        $this->name = $name;
        $this->type = $type;
        $this->isBroken = $isBroken;
    }

    public function play(): string
    {
        if ($this->isBroken) {
            return "Oh non, {$this->name} est casse !";
        }
        return "Tu joues avec {$this->name} !";
    }
}

// ============================================
// VERSION PHP 8+ (Constructor Promotion)
// ============================================

class ToyModerne
{
    // Les proprietes sont declarees ET initialisees dans le constructeur !
    public function __construct(
        public string $name,
        public string $type,
        public bool $isBroken = false
    ) {
        // Le corps peut rester vide ou contenir de la logique
    }

    public function play(): string
    {
        if ($this->isBroken) {
            return "Oh non, {$this->name} est casse !";
        }
        return "Tu joues avec {$this->name} !";
    }
}

// ============================================
// UTILISATION
// ============================================

echo "=== Version Classique ===\n";
$buzz = new ToyClassique("Buzz l'eclair", "figurine");
echo $buzz->play() . "\n";

$woody = new ToyClassique("Woody", "figurine", true); // casse
echo $woody->play() . "\n";

echo "\n=== Version PHP 8+ (Recommandee) ===\n";
$rex = new ToyModerne("Rex", "dinosaure");
echo $rex->play() . "\n";

$lego = new ToyModerne("Chateau fort", "lego", false);
echo $lego->play() . "\n";

echo "\n=== Avantages du constructeur ===\n";
echo "1. L'objet est toujours cree avec toutes ses donnees\n";
echo "2. Une seule ligne au lieu de plusieurs affectations\n";
echo "3. Peut valider les donnees a la creation\n";
echo "4. Peut definir des valeurs par defaut (isBroken = false)\n";
