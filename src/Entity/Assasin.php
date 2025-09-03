<?php
namespace App\Entity;

use Exception;

class Assassin extends Character {
    // Les constantes
    public const ADDITIONNAL_DEFENSE_POINTS = 10;

     private int $agility;
    // Le constructeur
    public function __construct(string $name, int $strength, int $intelligence, int $agility)
    {
        // Utilisation du constructeur du parent
        parent::__construct($name, $strength, $intelligence);
        // Ajout de l'agilité au constructeur au moment de l'instanciation d'un personnage de type assassin
        $this->agility = $agility;
    }

    // Les getteur et setteur de l'agilité
    public function getAgility():int
    {
        return $this->agility;
    }

    public function setAgility(int $agility):void
    {
        // Validation des données entrées
        if($agility < self::MIN_STAT || $agility > self::MAX_STAT){
            throw new Exception('Quantité d\'agilité incorrecte');
        }

        $this->agility = $agility;
    }

    public function attack(Character $target): void
    {
        // Première attaque
        parent::attack($target);

        // Seconde attaque potentielle
        if($this->getAgility()< self::MIN_STAT || $this->getAgility()> self::MAX_STAT){
            throw new Exception('Quantité agilité incorrecte');
        }

        $randomNumber = intval(rand(0,100));
        // Si l'agilité dépasse le numéro aléatoire obtenure, l'attaquant peut attaquer sa cible une seconde fois
        if($this->getAgility() > $randomNumber){
            parent::attack($target);
            $this->setAgility($this->getAgility()-10); // diminuer de 10 points l'agilité
            echo 'Une seconde attaque a eu lieu';
            return;
        }
    }

    public function dodge(): bool
    {
        $chanceToDodge = $this->getAgility()/2;
        $randomNumber = rand(0,100);

        if($randomNumber < $chanceToDodge){
            echo 'L\'attaquant a esquivé l\'attaque';
            return true;
        }

        return false;
    }


    public function defend(): int
    {
        // executer la défense de base héritée du parent
        $baseDefense = parent::defend(); // stocker la valeur retournée dans la variable de défense de base

        // S'il réussit à esquiver, il gagne un bonus additionnel de 10 points dans sa défense
        if($this->dodge()){
            return $baseDefense + self::ADDITIONNAL_DEFENSE_POINTS;
        }

        // Sinon il perd de l'énergie comme d'habitude de 20 points
        return $baseDefense;
    }

    
    public function sneakAttack():void{
        echo 'Je fais un sneakAttaque';
    }

    // Implémentation de la méthode abstraite inspect() dans la classe enfant Assassin
    public function inspect():string
    {
        return "Je suis un assasin du nom de {$this->getName()}, avec {$this->getStrength()} de force, avec {$this->getIntelligence()} d'intelligence, et avec {$this->getLevelLife()} de vie, avec {$this->getEnergy()} d'énergie et avec {$this->getAgility()} d'agilité";
    }

    // Implémenter les méthodes de l'interface SpecialAbility
    public function useAbility(?Character $target):void
    {
        $this->sneakAttack();
    }

    public function getAbilityName(): string
    {
        return 'attaque du serpent';
    }
}
