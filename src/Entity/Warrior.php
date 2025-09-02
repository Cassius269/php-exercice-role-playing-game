<?php
namespace App\Entity; // Nommage de l'espace de nom

Class Warrior extends Character {
    // Les constantes
    public const COST_LOSE_ENERGY_STRIKE = 30; 
    public const MIN_ENERGY_STRIKE = 30; 

    // Le constructeur
    public function __construct(string $name,  string $strength,  int $intelligence, private int $armory)
    {
        parent::__construct($name, $strength,$intelligence);
    }

    // Le getteur et setteur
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
        // avec peu d'énergie, la défense est nulle
        if ($this->getEnergy() <= 20) {
            return 0;
        }
        // Sinon l'armure et de l'energie supérieur à 20 augmente la défense
        return $this->getEnergy() - 20 + $this->getArmory();
    }

    /*
        Assurez-vous que le guerrier a suffisamment d'endurance (30 points) pour effectuer l'attaque. powerStrike(), dépense 30 points d’endurance à chaque utilisation.​
        Multipliez la force du guerrier par 1.5 fois pour obtenir les dégâts.​
        Réduisez les dégâts en tenant compte de la défense de la cible.​
        Soustrayez les dégâts calculés de la santé de la cible. Assurez-vous que la santé ne tombe pas en dessous de zéro.​
    */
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
}