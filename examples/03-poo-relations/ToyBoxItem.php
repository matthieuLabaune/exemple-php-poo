<?php
/**
 * ╔════════════════════════════════════════════════════════════════╗
 * ║                    AGREGATION                                   ║
 * ╠════════════════════════════════════════════════════════════════╣
 * ║  ToyBoxItem = Un jouet dans la boite (avec sa quantite)        ║
 * ║                                                                 ║
 * ║  CONCEPTS ILLUSTRES :                                          ║
 * ║  - AGREGATION : ToyBoxItem "contient" un Toy                   ║
 * ║  - Encapsulation avec validation (quantite >= 1)               ║
 * ║  - Delegation : appelle les methodes du Toy                    ║
 * ╚════════════════════════════════════════════════════════════════╝
 *
 * RELATION :
 * ┌─────────────┐         ┌───────┐
 * │ ToyBoxItem  │◇───────>│  Toy  │
 * └─────────────┘ contient└───────┘
 *
 * Le losange vide (◇) indique une AGREGATION :
 * - Le Toy peut exister sans le ToyBoxItem
 * - Le ToyBoxItem reference un Toy existant
 */

require_once __DIR__ . '/Toy.php';

class ToyBoxItem
{
    // ┌─────────────────────────────────────────────────────────────┐
    // │ AGREGATION                                                  │
    // │ Le ToyBoxItem "contient" une reference vers un Toy          │
    // │ Mais le Toy existe independamment (il n'est pas cree ici)   │
    // │                                                             │
    // │ Difference avec COMPOSITION :                               │
    // │ - Agregation : l'objet contenu existe independamment        │
    // │ - Composition : l'objet contenu est cree PAR le conteneur   │
    // └─────────────────────────────────────────────────────────────┘

    /**
     * @param Toy $toy       Le jouet (passe en parametre, existe deja)
     * @param int $quantity  Nombre d'exemplaires (ex: 3 Legos identiques)
     */
    public function __construct(
        private Toy $toy,         // AGREGATION : reference un Toy existant
        private int $quantity = 1
    ) {
        // Validation dans le constructeur via le setter
        $this->setQuantity($quantity);
    }

    // ┌─────────────────────────────────────────────────────────────┐
    // │ GETTERS                                                     │
    // └─────────────────────────────────────────────────────────────┘

    /**
     * Retourne le jouet contenu
     * Permet la navigation : $item->getToy()->getName()
     */
    public function getToy(): Toy
    {
        return $this->toy;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    // ┌─────────────────────────────────────────────────────────────┐
    // │ SETTERS AVEC VALIDATION                                     │
    // │ La quantite ne peut pas etre inferieure a 1                 │
    // │ C'est l'ENCAPSULATION qui protege les donnees               │
    // └─────────────────────────────────────────────────────────────┘

    /**
     * Modifie la quantite avec validation
     * Minimum 1 : on ne peut pas avoir 0 exemplaire dans la boite
     * (si on veut 0, on retire l'item de la boite)
     */
    public function setQuantity(int $quantity): void
    {
        $this->quantity = max(1, $quantity);  // Minimum 1
    }

    /**
     * Augmente la quantite
     * Ex: on ajoute 2 autres Buzz dans la boite
     */
    public function increaseQuantity(int $amount = 1): void
    {
        $this->quantity += $amount;
    }

    /**
     * Diminue la quantite (minimum 1)
     * Ex: on prete 1 Woody a un ami
     */
    public function decreaseQuantity(int $amount = 1): void
    {
        $this->quantity = max(1, $this->quantity - $amount);
    }

    // ┌─────────────────────────────────────────────────────────────┐
    // │ DELEGATION                                                  │
    // │ Les methodes appellent les methodes du Toy contenu          │
    // │ C'est un principe de la COMPOSITION : deleguer le travail   │
    // └─────────────────────────────────────────────────────────────┘

    /**
     * Joue avec tous les exemplaires de ce jouet
     * DELEGATION : utilise $this->toy->play() et $this->toy->isPlayable()
     */
    public function playAll(): string
    {
        // Delegation vers le Toy pour verifier s'il est jouable
        if (!$this->toy->isPlayable()) {
            return "Impossible de jouer avec {$this->toy->getName()} (casse)";
        }

        if ($this->quantity === 1) {
            // Delegation vers le Toy pour jouer
            return $this->toy->play();
        }

        return "Tu joues avec tes {$this->quantity} {$this->toy->getName()} !";
    }

    /**
     * Affiche l'item avec sa quantite
     * DELEGATION : utilise $this->toy->getName()
     */
    public function display(): string
    {
        return sprintf(
            "%s x%d",
            $this->toy->getName(),  // Delegation
            $this->quantity
        );
    }
}
