<?php
namespace App\Entity; // déclaration de l'espace de nom

use App\Entity\Interface\SpecialAbilityInterface;

// Rendre la classe abstraite, le rendant non instanciable directement
abstract class Character implements SpecialAbilityInterface {
    // Les constantes
    public const MIN_NAME = 3;
    public const MAX_NAME = 20;  
    public const MIN_STAT = 0;
    public const MAX_STAT = 100;
    public const COST_LOSE_INTELLIGENCE = 3;
    public const COST_LOSE_ENERGY = 15;
    public const BASE_HEAL = 10;
    public const LIMIT_ENERGY_DEFENSE = 20;


    protected int $energy=100;
    protected int $levelLife=100;
    
    // Le constructeur
public function __construct(
    protected string $name,
    protected int $strength,
    protected int $intelligence)
{
  
}

// Les getteurs et les setteurs
public function getName(): string
{
    return $this->name;
} 

public function setName(string $name): void
{
    if(strlen($name)< self::MIN_NAME || strlen($name)> self::MAX_NAME){
        throw new \Exception('longueur incorrect du nom');
    }
    $this->name = $name;
}

public function getLevelLife():int
{
    return $this->levelLife;
}


public function setLevelLife(int $levelLife):void
{
    if($levelLife< self::MIN_STAT || $levelLife> self::MAX_STAT){
        throw new \Exception('Quantité de vie incorrecte');
    }   
    $this->levelLife = (int) round($levelLife);
}

public function getStrength():int
{
    return $this->strength;
}

public function setStrength(int $strength):void
{
    if($strength<self::MIN_STAT || $strength> self::MAX_STAT){
        throw new \Exception('Quantité de force incorrecte');
    }   
    $this->strength = $strength; 
}

public function getIntelligence():int
{
 
    return $this->intelligence;
} 

public function setIntelligence(int $intelligence): void
{    
    if($intelligence<0 || $intelligence>100){
        throw new \Exception('Quantité d\'intelligence incorrecte');
    }  
    $this->intelligence = $intelligence;
}

public function getEnergy():int
{
    return $this->energy;
}

public function setEnergy(int $energy):void
{
    $this->energy =  $energy;
}

// La méthode de défense
public function defend()
{
        if ($this->getEnergy() <= self::LIMIT_ENERGY_DEFENSE) {
            return 0;
        }
        return $this->getEnergy() - self::LIMIT_ENERGY_DEFENSE;
}

// La méthode d'attaque
    public function attack(Character $ennemy): void // avec le mot-clé pouvoir accéder à l'objet courant à la fin de l'execution de la méthode
    {
        if($this->getEnergy() < 15) {
            throw new \Exception("{$this->getName()} does not have enough stamina");
            return;
        }

        $randomFactor = rand(0, 100) / 100;
        $damage = $randomFactor * $this->getStrength();

        $this->setEnergy($this->getEnergy() - 15);
        $damageFinal = $damage * (1 - $ennemy->defend() / 100);
        $levelLife = $ennemy->getLevelLife() - $damageFinal;

        if ($levelLife < 0){
            $ennemy->setLevelLife(0);
        } else {
            $ennemy->setLevelLife((int) $levelLife);
        }

        $ennemy->setIntelligence($ennemy->getIntelligence() - 3);
    }

    // La méthode de guérison
    public function heal(): void
    {
    //    $this->levelLife+= round(10 + ($this->intelligence/100));
    $this->setLevelLife($this->getLevelLife() + round(self::BASE_HEAL + ($this->intelligence/100)));
    }

    // Ajout d'une nouvelle méthode abstraite avec sa signature
    abstract public function inspect():string;
}