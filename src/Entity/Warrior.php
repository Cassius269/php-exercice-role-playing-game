<?php
namespace App\Entity; // déclaration de l'espace de nom

use App\Entity\Interface\SpecialAbilityInterface;

Class Warrior extends Character  implements SpecialAbilityInterface {
    // Les constantes
    public const COST_LOSE_ENERGY_STRIKE = 30; 
    public const MIN_ENERGY_STRIKE = 30; 

    // Le constructeur
    public function __construct(string $name,  string $strength,  int $intelligence, private int $armory)
    {
        parent::__construct($name, $strength,$intelligence);
    }

    // Le getteur et setteur de l'armure
    public function getArmory(): int
    {
        return $this->armory;
    }

    public function setArmory(int $armory)
    {
        $this->armory = $armory;
    }

    public function defend()
    {
        $baseDefense = parent::defend(); // Stocker la défense de base dans une variable

        // Ajouter à la défense de base la protection apportée par l'armure
        return $baseDefense + $this->getArmory();
    }

    public function powerstrike(Character $target):void
    {
        if($this->getEnergy() >= self::MIN_ENERGY_STRIKE){
            $this->setEnergy($this->getEnergy()-self::COST_LOSE_ENERGY_STRIKE);
        
            // Calcul des dommages en points de vie
            $brutDamage= $this->getStrength()*1.5;
            $netDamage = $brutDamage-$target->defend();

            // Enlever la vie de l'adversaire
            if($target->getLevelLife()- $netDamage <0 ){
                $target->setLevelLife(0);
            }else {
                $target->setLevelLife($target->getLevelLife()- $netDamage );
            }
        }
    }

    // Implémentation de la méthode abstraite inspect() dans la classe enfant Warrior
    public function inspect():string
    {
        return "Je suis un warrior du nom de {$this->getName()}, avec {$this->getStrength()} de force, avec {$this->getIntelligence()} d'intelligence, avec {$this->getEnergy()} d'énergie, avec {$this->getLevelLife()} de vie et avec {$this->getArmory()} d'armure";
    }

    // Implémenter les méthodes de l'interface SpecialAbilityInterface
    public function useAbility($target): void
    {
        $this->powerstrike($target);
    }

    public function getAbilityName(): string
    {
        return 'attaque surpuissante';
    }
    
}