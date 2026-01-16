<?php
/**
 * ╔════════════════════════════════════════════════════════════════╗
 * ║              COMPOSITION + COLLECTION                           ║
 * ╠════════════════════════════════════════════════════════════════╣
 * ║  ToyBox = Boite a jouets (contient plusieurs ToyBoxItem)       ║
 * ║                                                                 ║
 * ║  CONCEPTS ILLUSTRES :                                          ║
 * ║  - COMPOSITION : ToyBox cree et gere ses ToyBoxItem            ║
 * ║  - COLLECTION : tableau d'objets (array<ToyBoxItem>)           ║
 * ║  - Encapsulation : la collection est privee                    ║
 * ║  - Methodes de gestion : add, remove, find, count...           ║
 * ╚════════════════════════════════════════════════════════════════╝
 *
 * RELATION :
 * ┌─────────┐         ┌─────────────┐         ┌───────┐
 * │ ToyBox  │◆───────>│ ToyBoxItem  │◇───────>│  Toy  │
 * └─────────┘ contient└─────────────┘ contient└───────┘
 *
 * Le losange plein (◆) indique une COMPOSITION :
 * - Les ToyBoxItem sont crees PAR la ToyBox
 * - Si la ToyBox est detruite, ses items le sont aussi
 *
 * POURQUOI COMPOSITION > HERITAGE ?
 * - Heritage : "ToyBox EST UN tableau" -> Rigide, herite de tout
 * - Composition : "ToyBox A UN tableau" -> Flexible, expose ce qu'on veut
 */

require_once __DIR__ . '/ToyBoxItem.php';

class ToyBox
{
    // ┌─────────────────────────────────────────────────────────────┐
    // │ COLLECTION                                                  │
    // │ Un tableau qui stocke plusieurs objets du meme type         │
    // │ @var ToyBoxItem[] = tableau de ToyBoxItem                   │
    // │                                                             │
    // │ La collection est ENCAPSULEE (private)                      │
    // │ On ne peut pas faire $toyBox->items = [] de l'exterieur     │
    // │ On passe par les methodes : addToy(), removeToy(), etc.     │
    // └─────────────────────────────────────────────────────────────┘

    /** @var ToyBoxItem[] Collection d'items indexes par ID du jouet */
    private array $items = [];

    // ┌─────────────────────────────────────────────────────────────┐
    // │ OPERATIONS SUR LA COLLECTION                                │
    // │ CRUD : Create, Read, Update, Delete                         │
    // └─────────────────────────────────────────────────────────────┘

    /**
     * AJOUTER un jouet dans la boite
     *
     * COMPOSITION : c'est ici que le ToyBoxItem est CREE
     * La ToyBox est responsable de la creation de ses items
     *
     * @param Toy $toy      Le jouet a ajouter
     * @param int $quantity Nombre d'exemplaires
     */
    public function addToy(Toy $toy, int $quantity = 1): void
    {
        $id = $toy->getId();

        if (isset($this->items[$id])) {
            // Le jouet existe deja -> augmenter la quantite
            $this->items[$id]->increaseQuantity($quantity);
        } else {
            // COMPOSITION : on CREE le ToyBoxItem ici
            // Il n'existe pas en dehors de la ToyBox
            $this->items[$id] = new ToyBoxItem($toy, $quantity);
        }
    }

    /**
     * RETIRER un jouet de la boite
     *
     * @param int $toyId L'ID du jouet a retirer
     */
    public function removeToy(int $toyId): void
    {
        unset($this->items[$toyId]);
    }

    /**
     * MODIFIER la quantite d'un jouet
     *
     * @param int $toyId   L'ID du jouet
     * @param int $quantity Nouvelle quantite (0 = retirer)
     */
    public function updateQuantity(int $toyId, int $quantity): void
    {
        if (isset($this->items[$toyId])) {
            if ($quantity <= 0) {
                $this->removeToy($toyId);
            } else {
                $this->items[$toyId]->setQuantity($quantity);
            }
        }
    }

    // ┌─────────────────────────────────────────────────────────────┐
    // │ LECTURE DE LA COLLECTION                                    │
    // │ Methodes pour acceder aux elements                          │
    // └─────────────────────────────────────────────────────────────┘

    /**
     * Retourne TOUS les items de la boite
     *
     * Utilisation typique avec foreach :
     *   foreach ($toyBox->getItems() as $item) {
     *       echo $item->display();
     *   }
     *
     * @return ToyBoxItem[] Tableau d'items
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * Retourne UN item specifique par ID
     *
     * TYPE NULLABLE : retourne null si non trouve
     * Le ? devant ToyBoxItem indique que ca peut etre null
     *
     * @param int $toyId L'ID du jouet recherche
     * @return ToyBoxItem|null L'item ou null
     */
    public function getItem(int $toyId): ?ToyBoxItem
    {
        return $this->items[$toyId] ?? null;  // Null coalescing operator
    }

    /**
     * RECHERCHER un jouet par son nom
     *
     * Parcourt la collection pour trouver une correspondance
     *
     * @param string $name Nom du jouet a chercher
     * @return Toy|null Le jouet trouve ou null
     */
    public function findByName(string $name): ?Toy
    {
        foreach ($this->items as $item) {
            if ($item->getToy()->getName() === $name) {
                return $item->getToy();
            }
        }
        return null;
    }

    // ┌─────────────────────────────────────────────────────────────┐
    // │ STATISTIQUES SUR LA COLLECTION                              │
    // │ Methodes pour obtenir des infos sur l'ensemble              │
    // └─────────────────────────────────────────────────────────────┘

    /**
     * Compte le nombre de TYPES de jouets differents
     * Ex: 2 Buzz + 3 Woody = 2 types
     */
    public function count(): int
    {
        return count($this->items);
    }

    /**
     * Compte le nombre TOTAL de jouets
     * Ex: 2 Buzz + 3 Woody = 5 jouets
     *
     * ITERATION : on parcourt la collection pour calculer
     */
    public function getTotalQuantity(): int
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->getQuantity();
        }
        return $total;
    }

    /**
     * Verifie si la boite est vide
     * Convention : isXxx() pour les booleens
     */
    public function isEmpty(): bool
    {
        return empty($this->items);
    }

    /**
     * Vide completement la boite
     */
    public function clear(): void
    {
        $this->items = [];
    }

    /**
     * Verifie si un jouet est dans la boite
     * Convention : hasXxx() pour verifier la presence
     */
    public function hasToy(int $toyId): bool
    {
        return isset($this->items[$toyId]);
    }

    // ┌─────────────────────────────────────────────────────────────┐
    // │ METHODES METIER                                             │
    // │ Logique specifique a la gestion des jouets                  │
    // └─────────────────────────────────────────────────────────────┘

    /**
     * FILTRER la collection : retourne les jouets casses
     *
     * Parcourt et filtre selon un critere
     * Retourne un nouveau tableau (ne modifie pas la collection)
     *
     * @return Toy[] Tableau des jouets casses
     */
    public function getBrokenToys(): array
    {
        $broken = [];
        foreach ($this->items as $item) {
            if ($item->getToy()->isBroken()) {
                $broken[] = $item->getToy();
            }
        }
        return $broken;
    }

    /**
     * ACTION SUR LA COLLECTION : repare tous les jouets
     *
     * Modifie les objets contenus dans la collection
     *
     * @return int Nombre de jouets repares
     */
    public function repairAll(): int
    {
        $repaired = 0;
        foreach ($this->items as $item) {
            if ($item->getToy()->isBroken()) {
                $item->getToy()->repair();
                $repaired++;
            }
        }
        return $repaired;
    }

    // ┌─────────────────────────────────────────────────────────────┐
    // │ POURQUOI COMPOSITION PLUTOT QU'HERITAGE ?                   │
    // │                                                             │
    // │ On aurait pu faire : class ToyBox extends ArrayObject       │
    // │ Mais c'est une mauvaise idee car :                          │
    // │                                                             │
    // │ 1. On herite de TOUT (meme ce qu'on ne veut pas)           │
    // │ 2. On ne peut pas changer l'implementation facilement       │
    // │ 3. On expose des methodes dangereuses (offsetSet...)        │
    // │                                                             │
    // │ Avec la COMPOSITION :                                       │
    // │ - On encapsule le tableau (private $items)                  │
    // │ - On expose UNIQUEMENT les methodes qu'on veut              │
    // │ - On peut ajouter de la validation (addToy verifie...)      │
    // │ - On peut changer l'implementation sans casser le code      │
    // └─────────────────────────────────────────────────────────────┘
}
