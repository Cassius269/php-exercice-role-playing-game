<?php
/*
Méthodes à Implémenter:​
    attack():​
Méthode permettant à un personnage d'attaquer un autre personnage.​
    Le dommage infligé sera aléatoire entre 0 et 1 et sera multiplié par la force de l'attaquant.​
    Chaque attaque consomme 15 d'énergie. Si le joueur n’a pas assez d’énergie alors il ne peut attaquer.​
    Le personnage attaqué perd 3 d’intelligence a chaque attaque.​

​

    defend():​
Méthode pour réduire le dommage reçu lors d'une attaque.​
    Réduction des dégâts basée sur l’énergie de la victime.​
    Pour chaque point d’énergie au-dessus de 20, la réduction des dégâts augmente de 1%.


    */

class Character {
public function __construct(
    private string $name,
    private int $strength,
    private int $energy,
    private int $levelLife=100,
    private int $intelligence = 100,
    private ?int $damage = null)
{
  
}

public function getName(): string
{
    return $this->name;
} 

public function setName(string $name): void
{
    if(strlen($name)<3 || strlen($name)>20){
        throw new Exception('longueur incorrect du nom');
    }
    $this->name = $name;
}

public function getLevelLife():int
{
    return $this->levelLife;
}


public function setLevelLife(int $levelLife):void
{
    if($levelLife<0 || $levelLife>100){
        throw new Exception('Quantité de vie incorrecte');
    }   
    $this->levelLife = $levelLife;
}

public function getStrength():int
{
    return $this->strength;
}

public function setStrength(int $strength):void
{
    if($strength<0 || $strength>100){
        throw new Exception('Quantité de force incorrecte');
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
        throw new Exception('Quantité d\'intelligence incorrecte');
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

public function getDamage():int
{
    return $this->damage;
}

public function setDamage(float $damage):void
{
   $this->damage = $damage;
}


public function defend(Character $attacker)
{
            // Diminuer
                if($this->energy >= 20){
                    $minimizeAttaque = round($attacker->getDamage() * 0.01)
;

                    // $this->levelLife+=(int) $minimizeAttaque;
                    $this->setLevelLife($this->getLevelLife()+$minimizeAttaque);
                }
}

    public function attack(Character $ennemy): static // avec le mot-clé pouvoir accéder à l'objet courant à la fin de l'execution de la méthode
    {
        $damage = rand(0, 100) / 100 * $this->strength;
        $this->damage =$damage;

        try {
            if($this->getEnergy()>=15){
                // $this->energy-=15;
                $this->setEnergy($this->getEnergy()-15);
                echo 'Il te reste ' . $this->energy . ' d\'énergie';
                // $ennemy->intelligence-=3;
                $ennemy->setIntelligence($ennemy->getIntelligence()-3);
                // $ennemy->levelLife-= (int) $damage;
                $ennemy->setLevelLife( ($ennemy->getLevelLife()-$damage));
            }else {
                echo 'Tu ne peux pas attaquer';
            }
        }catch(Exception $e){
            throw $e->getMessage();
        }

        return $this;
    }

    public function heal(): void
    {
    //    $this->levelLife+= round(10 + ($this->intelligence/100));
    $this->setLevelLife($this->getLevelLife() + round(10 + ($this->intelligence/100)));
    }
}