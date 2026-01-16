<?php
/**
 * Encapsulation : public vs private
 *
 * - public : accessible partout (dans et hors de la classe)
 * - private : accessible uniquement dans la classe
 */

class Toy
{
    // Propriete publique : accessible partout
    public string $name;

    // Proprietes privees : accessibles uniquement dans la classe
    private string $type;
    private int $batteryLevel;

    public function __construct(string $name, string $type, int $batteryLevel = 100)
    {
        $this->name = $name;
        $this->type = $type;  // OK : on est dans la classe
        $this->batteryLevel = $batteryLevel;
    }

    // Methode publique pour lire le niveau de batterie
    public function getBatteryLevel(): int
    {
        return $this->batteryLevel;  // OK : on est dans la classe
    }

    // Methode publique pour lire le type
    public function getType(): string
    {
        return $this->type;
    }

    // Methode publique pour recharger avec validation
    public function recharge(int $amount): void
    {
        if ($amount < 0) {
            throw new InvalidArgumentException("La quantite ne peut pas etre negative");
        }
        // Maximum 100%
        $this->batteryLevel = min(100, $this->batteryLevel + $amount);
    }

    // Methode privee : utilisable uniquement dans la classe
    private function consumeBattery(int $amount): void
    {
        $this->batteryLevel = max(0, $this->batteryLevel - $amount);
    }

    // Methode publique qui utilise la methode privee
    public function play(): string
    {
        if ($this->batteryLevel <= 0) {
            return "{$this->name} n'a plus de batterie !";
        }

        $this->consumeBattery(10);  // Consomme 10% de batterie
        return "Tu joues avec {$this->name} ! (Batterie: {$this->batteryLevel}%)";
    }
}

// ============================================
// UTILISATION
// ============================================

$robot = new Toy("R2D2", "robot", 50);

echo "=== Acces aux proprietes ===\n";

// Public : accessible directement
echo "Nom (public) : " . $robot->name . "\n";

// Private : NON accessible directement
// echo $robot->type;  // ERREUR : Cannot access private property
// echo $robot->batteryLevel;  // ERREUR : Cannot access private property

// On passe par les getters
echo "Type (via getter) : " . $robot->getType() . "\n";
echo "Batterie (via getter) : " . $robot->getBatteryLevel() . "%\n";

echo "\n=== Jouer avec le jouet ===\n";

echo $robot->play() . "\n";
echo $robot->play() . "\n";
echo $robot->play() . "\n";

echo "\n=== Recharger le jouet ===\n";

$robot->recharge(50);
echo "Apres recharge : " . $robot->getBatteryLevel() . "%\n";

// Le setter empeche les valeurs invalides
echo "\n=== Tentative de recharge negative ===\n";
try {
    $robot->recharge(-20);
} catch (InvalidArgumentException $e) {
    echo "Erreur attrapee : " . $e->getMessage() . "\n";
}

echo "\n=== Methodes privees ===\n";
// $robot->consumeBattery(10);  // ERREUR : methode private
echo "On ne peut pas appeler consumeBattery() directement !\n";
echo "Elle est utilisee en interne par play()\n";

echo "\n=== Pourquoi private ? ===\n";
echo "1. Protection des donnees (pas de modification directe)\n";
echo "2. Validation des valeurs (via setters)\n";
echo "3. Cacher la logique interne (consumeBattery est prive)\n";
echo "4. Pouvoir changer l'implementation sans casser le code externe\n";
