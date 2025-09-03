<?php
namespace App\Entity;

require_once 'Interface/SpecialAbilityInterface.php';

use App\Entity\Interface\SpecialAbilityInterface;
use Exception;

class Assassin extends Character implements SpecialAbilityInterface {
    // Les constantes
    public const ADDITIONNAL_DEFENSE_POINTS = 10;
    public const ENERGY_COST_BY_SNEAK_ATTAQUE = 40;

    // La propriété additionnelle par rapport au parent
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


    // Méthode de l'attaque furtive
    public function sneakAttack(Character $target):void{
        echo 'Je fais une attaque furtive';
        if($this->getEnergy()<= self::LIMIT_ENERGY_DEFENSE){
            throw new Exception('Attaque furtive impossible car énergie insufisante');
        }

        $this->setEnergy($this->getEnergy()- self::ENERGY_COST_BY_SNEAK_ATTAQUE); // diminution de l'énergie
        $bonus = $this->getAgility()/100;
        $brutDamage = $this->getStrength()*$bonus;
        $netDamage= $brutDamage - $target->defend(); // calcul des dommages nets
        
        if ($netDamage < 0) {
            $netDamage = 0; // Aucun soin si le dommage net est négatif
        }
        $target->setLevelLife($this->getLevelLife() - $netDamage); // diminution de la vie de la cible

        echo "{$target} a subi une attaque furtive avec {$netDamage} de dommages nets et il reste à {$target->getName()} {$target->getLevelLife()} de vie";

    }

    // Implémentation de la méthode abstraite inspect() dans la classe enfant Assassin
    public function inspect():string
    {
        return "Je suis un assasin du nom de {$this->getName()}, avec {$this->getStrength()} de force, avec {$this->getIntelligence()} d'intelligence, et avec {$this->getLevelLife()} de vie, avec {$this->getEnergy()} d'énergie et avec {$this->getAgility()} d'agilité";
    }

    // Implémenter les méthodes de l'interface SpecialAbility
    public function useAbility(?Character $target):void
    {
        $this->sneakAttack($target);
    }

    public function getAbilityName(): string
    {
        return 'sneak attaque';
    }
}
