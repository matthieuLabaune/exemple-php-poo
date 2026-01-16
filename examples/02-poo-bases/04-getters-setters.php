<?php
/**
 * Getters et Setters
 *
 * - Getter : methode pour LIRE une propriete private
 * - Setter : methode pour ECRIRE une propriete private (avec validation)
 */

class Child
{
    private string $name;
    private int $age;
    private string $favoriteToy;
    private bool $isHappy = true;

    public function __construct(string $name, int $age, string $favoriteToy)
    {
        // On utilise les setters dans le constructeur pour la validation
        $this->setName($name);
        $this->setAge($age);
        $this->setFavoriteToy($favoriteToy);
    }

    // ============================================
    // GETTERS (lecture)
    // ============================================

    public function getName(): string
    {
        return $this->name;
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function getFavoriteToy(): string
    {
        return $this->favoriteToy;
    }

    public function isHappy(): bool  // Pour les booleens : isXxx() ou hasXxx()
    {
        return $this->isHappy;
    }

    // ============================================
    // SETTERS (ecriture avec validation)
    // ============================================

    public function setName(string $name): void
    {
        // Validation : le nom ne doit pas etre vide
        if (empty(trim($name))) {
            throw new InvalidArgumentException("Le nom ne peut pas etre vide");
        }
        $this->name = trim($name);
    }

    public function setAge(int $age): void
    {
        // Validation : age entre 0 et 18
        if ($age < 0 || $age > 18) {
            throw new InvalidArgumentException("L'age doit etre entre 0 et 18 ans");
        }
        $this->age = $age;
    }

    public function setFavoriteToy(string $toy): void
    {
        // Validation : le jouet ne doit pas etre vide
        if (empty(trim($toy))) {
            throw new InvalidArgumentException("Le jouet prefere ne peut pas etre vide");
        }
        $this->favoriteToy = trim($toy);
    }

    public function setHappy(bool $isHappy): void
    {
        $this->isHappy = $isHappy;
    }

    // ============================================
    // Methodes metier
    // ============================================

    public function birthday(): void
    {
        if ($this->age < 18) {
            $this->age++;
            echo "Joyeux anniversaire {$this->name} ! Tu as maintenant {$this->age} ans !\n";
        }
    }

    public function describe(): string
    {
        $mood = $this->isHappy ? "content(e)" : "triste";
        return "{$this->name}, {$this->age} ans, adore son jouet '{$this->favoriteToy}' et est {$mood}";
    }
}

// ============================================
// UTILISATION
// ============================================

echo "=== Creation d'un enfant ===\n";
$emma = new Child("Emma", 5, "Buzz l'eclair");

echo "Nom : " . $emma->getName() . "\n";
echo "Age : " . $emma->getAge() . " ans\n";
echo "Jouet prefere : " . $emma->getFavoriteToy() . "\n";
echo "Content(e) : " . ($emma->isHappy() ? "Oui" : "Non") . "\n";

echo "\n=== Description complete ===\n";
echo $emma->describe() . "\n";

echo "\n=== Modification via setters ===\n";
$emma->setFavoriteToy("Woody");
$emma->birthday();
echo "Nouveau jouet prefere : " . $emma->getFavoriteToy() . "\n";
echo "Nouvel age : " . $emma->getAge() . " ans\n";

echo "\n=== Changement d'humeur ===\n";
$emma->setHappy(false);
echo $emma->describe() . "\n";
$emma->setHappy(true);
echo $emma->describe() . "\n";

echo "\n=== Validation (erreurs attrapees) ===\n";

try {
    $emma->setName("");
} catch (InvalidArgumentException $e) {
    echo "Erreur nom : " . $e->getMessage() . "\n";
}

try {
    $emma->setAge(25);
} catch (InvalidArgumentException $e) {
    echo "Erreur age : " . $e->getMessage() . "\n";
}

try {
    $emma->setFavoriteToy("   ");
} catch (InvalidArgumentException $e) {
    echo "Erreur jouet : " . $e->getMessage() . "\n";
}

echo "\n=== Conventions de nommage ===\n";
echo "- getXxx() : pour lire une valeur (getName, getAge...)\n";
echo "- setXxx() : pour modifier une valeur (setName, setAge...)\n";
echo "- isXxx() : pour les booleens (isHappy, isReady...)\n";
echo "- hasXxx() : pour verifier la presence (hasToy, hasFriend...)\n";
