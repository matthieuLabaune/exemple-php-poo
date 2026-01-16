<?php
/**
 * ╔════════════════════════════════════════════════════════════════╗
 * ║                    CLASSE SIMPLE                               ║
 * ╠════════════════════════════════════════════════════════════════╣
 * ║  ToyType = Type de jouet (Figurine, Lego, Peluche...)          ║
 * ║                                                                 ║
 * ║  CONCEPTS ILLUSTRES :                                          ║
 * ║  - Encapsulation : proprietes private + getters/setters        ║
 * ║  - Constructor Promotion (PHP 8+)                              ║
 * ║  - Type nullable (?string)                                     ║
 * ╚════════════════════════════════════════════════════════════════╝
 */

class ToyType
{
    // ┌─────────────────────────────────────────────────────────────┐
    // │ ENCAPSULATION                                               │
    // │ Les proprietes sont PRIVATE = protegees de l'exterieur      │
    // │ On y accede uniquement via les getters/setters              │
    // └─────────────────────────────────────────────────────────────┘

    /**
     * CONSTRUCTOR PROMOTION (PHP 8+)
     *
     * Au lieu d'ecrire :
     *   private int $id;
     *   public function __construct(int $id) { $this->id = $id; }
     *
     * On ecrit directement les proprietes dans les parametres :
     *   public function __construct(private int $id) {}
     *
     * @param int $id           Identifiant unique du type
     * @param string $name      Nom du type (ex: "Figurine")
     * @param string|null $description  Description optionnelle (nullable)
     */
    public function __construct(
        private int $id,
        private string $name,
        private ?string $description = null  // TYPE NULLABLE : peut etre null
    ) {}

    // ┌─────────────────────────────────────────────────────────────┐
    // │ GETTERS                                                     │
    // │ Methodes pour LIRE les proprietes privees                   │
    // │ Convention : getXxx() pour les valeurs, isXxx() pour bool   │
    // └─────────────────────────────────────────────────────────────┘

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Retourne la description ou null si non definie
     * Le type de retour ?string indique que la valeur peut etre null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    // ┌─────────────────────────────────────────────────────────────┐
    // │ SETTERS                                                     │
    // │ Methodes pour MODIFIER les proprietes privees               │
    // │ Avantage : on peut ajouter de la VALIDATION                 │
    // └─────────────────────────────────────────────────────────────┘

    public function setName(string $name): void
    {
        // On pourrait ajouter une validation ici
        // if (empty($name)) throw new InvalidArgumentException("...");
        $this->name = $name;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    // ┌─────────────────────────────────────────────────────────────┐
    // │ Note : pas de setId() !                                     │
    // │ L'ID ne doit pas etre modifiable apres creation             │
    // │ C'est un choix de conception (immutabilite partielle)       │
    // └─────────────────────────────────────────────────────────────┘
}
