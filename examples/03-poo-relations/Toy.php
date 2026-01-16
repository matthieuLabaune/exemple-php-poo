<?php
/**
 * ╔════════════════════════════════════════════════════════════════╗
 * ║                    ASSOCIATION                                  ║
 * ╠════════════════════════════════════════════════════════════════╣
 * ║  Toy = Un jouet (Buzz, Woody, Rex...)                          ║
 * ║                                                                 ║
 * ║  CONCEPTS ILLUSTRES :                                          ║
 * ║  - ASSOCIATION : Toy "a un" ToyType (relation has-a)           ║
 * ║  - Encapsulation : proprietes privees                          ║
 * ║  - Type Hints : parametres et retours types                    ║
 * ║  - Methodes metier : play(), repair(), isPlayable()            ║
 * ╚════════════════════════════════════════════════════════════════╝
 *
 * RELATION :
 * ┌─────────┐         ┌──────────┐
 * │   Toy   │────────>│ ToyType  │
 * └─────────┘  "a un" └──────────┘
 *
 * Un jouet A UN type (Figurine, Lego, Peluche...)
 * Mais un type peut etre partage par plusieurs jouets
 */

require_once __DIR__ . '/ToyType.php';

class Toy
{
    // ┌─────────────────────────────────────────────────────────────┐
    // │ ASSOCIATION                                                 │
    // │ La propriete $type contient une REFERENCE vers un ToyType   │
    // │ C'est une relation "a un" (has-a)                           │
    // │                                                             │
    // │ Difference avec la COMPOSITION :                            │
    // │ - Association : le ToyType existe independamment du Toy     │
    // │ - Composition : l'objet enfant n'existe pas sans le parent  │
    // └─────────────────────────────────────────────────────────────┘

    /**
     * @param int $id          Identifiant unique du jouet
     * @param string $name     Nom du jouet (ex: "Buzz l'eclair")
     * @param ToyType $type    TYPE HINT : doit etre un objet ToyType !
     * @param bool $isBroken   Est-ce que le jouet est casse ?
     */
    public function __construct(
        private int $id,
        private string $name,
        private ToyType $type,      // ASSOCIATION : reference vers ToyType
        private bool $isBroken = false
    ) {}

    // ┌─────────────────────────────────────────────────────────────┐
    // │ GETTERS                                                     │
    // │ Permettent de lire les proprietes encapsulees               │
    // └─────────────────────────────────────────────────────────────┘

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function isBroken(): bool
    {
        return $this->isBroken;
    }

    /**
     * NAVIGATION DANS L'ASSOCIATION
     *
     * Retourne l'objet ToyType associe
     * Permet de "naviguer" vers l'objet lie :
     *   $toy->getType()->getName()  // "Figurine"
     *
     * @return ToyType L'objet type associe
     */
    public function getType(): ToyType
    {
        return $this->type;
    }

    // ┌─────────────────────────────────────────────────────────────┐
    // │ SETTERS                                                     │
    // │ Permettent de modifier les proprietes de maniere controlee  │
    // └─────────────────────────────────────────────────────────────┘

    public function setBroken(bool $isBroken): void
    {
        $this->isBroken = $isBroken;
    }

    /**
     * Permet de changer le type du jouet
     * Le TYPE HINT garantit qu'on recoit bien un ToyType
     */
    public function setType(ToyType $type): void
    {
        $this->type = $type;
    }

    // ┌─────────────────────────────────────────────────────────────┐
    // │ METHODES METIER                                             │
    // │ Comportements specifiques au "metier" du jouet              │
    // │ Ces methodes encapsulent la LOGIQUE de l'objet              │
    // └─────────────────────────────────────────────────────────────┘

    /**
     * Verifie si on peut jouer avec le jouet
     * Encapsule la logique : jouable = pas casse
     */
    public function isPlayable(): bool
    {
        return !$this->isBroken;
    }

    /**
     * Repare le jouet
     * Change l'etat interne de l'objet
     */
    public function repair(): void
    {
        $this->isBroken = false;
    }

    /**
     * Jouer avec le jouet
     * Retourne un message different selon l'etat
     */
    public function play(): string
    {
        if ($this->isBroken) {
            return "Oh non, {$this->name} est casse !";
        }
        return "Tu joues avec {$this->name} !";
    }

    /**
     * Affiche le jouet avec son type
     * Utilise la NAVIGATION : $this->type->getName()
     */
    public function display(): string
    {
        $status = $this->isBroken ? "casse" : "OK";
        return sprintf(
            "[%s] %s (%s)",
            $this->type->getName(),  // Navigation vers ToyType
            $this->name,
            $status
        );
    }
}
