<?php
/**
 * $this - Reference a l'objet courant
 *
 * $this permet d'acceder aux proprietes et methodes
 * de l'objet sur lequel on travaille
 */

class Toy
{
    public function __construct(
        private string $name,
        private string $type,
        private int $batteryLevel = 100
    ) {}

    public function getName(): string
    {
        // $this->name = la propriete "name" de CET objet
        return $this->name;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getBatteryLevel(): int
    {
        return $this->batteryLevel;
    }

    public function play(): string
    {
        // $this->name = le nom de CE jouet
        // $this->batteryLevel = la batterie de CE jouet
        if ($this->batteryLevel <= 0) {
            return "{$this->name} n'a plus de batterie !";
        }
        $this->batteryLevel -= 10;
        return "Tu joues avec {$this->name} ! (Batterie: {$this->batteryLevel}%)";
    }

    public function describe(): string
    {
        // $this->getName() = appeler la methode getName() de CET objet
        // $this->getBatteryLevel() = appeler la methode de CET objet
        return sprintf(
            "%s (%s) - Batterie: %d%%",
            $this->getName(),
            $this->getType(),
            $this->getBatteryLevel()
        );
    }

    // Methode qui modifie l'objet et retourne $this (fluent interface)
    public function recharge(int $amount = 50): self
    {
        $this->batteryLevel = min(100, $this->batteryLevel + $amount);
        return $this;  // Retourne l'objet lui-meme
    }

    public function rename(string $newName): self
    {
        $this->name = $newName;
        return $this;
    }
}

// ============================================
// UTILISATION
// ============================================

echo "=== Deux objets differents ===\n\n";

$buzz = new Toy("Buzz l'eclair", "figurine");
$rex = new Toy("Rex", "dinosaure", 50);  // Batterie a 50%

// Chaque objet a ses propres valeurs
// $this fait reference a l'objet sur lequel on appelle la methode

echo "Buzz :\n";
echo "  " . $buzz->describe() . "\n";
echo "  " . $buzz->play() . "\n";
// Ici $this = $buzz

echo "\nRex :\n";
echo "  " . $rex->describe() . "\n";
echo "  " . $rex->play() . "\n";
// Ici $this = $rex

echo "\n=== Fluent Interface (chainage) ===\n\n";

$robot = new Toy("R2D2", "robot", 20);
echo "Avant : " . $robot->describe() . "\n";

// Grace au return $this, on peut chainer les appels
$robot
    ->recharge(50)          // +50% batterie
    ->rename("R2-D2");      // Renommer

echo "Apres : " . $robot->describe() . "\n";

echo "\n=== Jouer plusieurs fois ===\n\n";

$woody = new Toy("Woody", "cowboy");
for ($i = 1; $i <= 12; $i++) {
    echo "$i. " . $woody->play() . "\n";
}

echo "\n=== Resume \$this ===\n";
echo "- \$this->propriete : accede a une propriete de l'objet courant\n";
echo "- \$this->methode() : appelle une methode de l'objet courant\n";
echo "- return \$this : permet le chainage de methodes\n";
echo "- Chaque objet a son propre \$this\n";
