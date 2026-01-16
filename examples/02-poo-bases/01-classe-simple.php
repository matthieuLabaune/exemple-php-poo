<?php
/**
 * Classe simple - Les bases
 *
 * Une classe = un moule pour créer des objets
 * - Propriétés = les données
 * - Méthodes = les comportements
 */

class Toy
{
    // Propriétés (les données de l'objet)
    public string $name;
    public string $type;
    public bool $isBroken;

    // Méthode (le comportement de l'objet)
    public function display(): void
    {
        $status = $this->isBroken ? "cassé" : "en bon état";
        echo "{$this->name} ({$this->type}) - {$status}";
    }

    public function play(): string
    {
        if ($this->isBroken) {
            return "Oh non, {$this->name} est cassé !";
        }
        return "Tu joues avec {$this->name} !";
    }

    public function isPlayable(): bool
    {
        return !$this->isBroken;
    }
}

// ============================================
// UTILISATION
// ============================================

echo "=== Création de jouets ===\n\n";

// Instancier = créer un objet à partir de la classe
$buzz = new Toy();
$buzz->name = "Buzz l'éclair";
$buzz->type = "figurine";
$buzz->isBroken = false;

$woody = new Toy();
$woody->name = "Woody";
$woody->type = "figurine";
$woody->isBroken = true;

// Utiliser les méthodes
echo "Jouet 1 : ";
$buzz->display();
echo "\n";

echo "Jouet 2 : ";
$woody->display();
echo "\n\n";

// Accéder aux propriétés
echo "=== Accès aux propriétés ===\n";
echo "Nom : " . $buzz->name . "\n";
echo "Type : " . $buzz->type . "\n";
echo "Cassé ? " . ($buzz->isBroken ? "Oui" : "Non") . "\n\n";

// Modifier une propriété
echo "=== Modification ===\n";
$buzz->type = "figurine parlante";
echo "Nouveau type : " . $buzz->type . "\n\n";

// Utiliser une méthode qui retourne une valeur
echo "=== Jouer avec les jouets ===\n";
echo $buzz->play() . "\n";
echo $woody->play() . "\n\n";

echo "=== Vérification si on peut jouer ===\n";
echo "Buzz jouable ? " . ($buzz->isPlayable() ? "Oui" : "Non") . "\n";
echo "Woody jouable ? " . ($woody->isPlayable() ? "Oui" : "Non") . "\n";
