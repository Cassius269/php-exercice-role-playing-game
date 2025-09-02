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
    private string $name;
    private int $levelLife = 100;
    private int $strength;
    private int $intelligence;
    private int $energy = 100;
    private float $damage;


public function __construct($name, $levelLife, $strength, $intelligence, $energy)
{
    $this->name = $name;
    $this->levelLife = $levelLife;
    $this->strength = $strength;
    $this->intelligence = $intelligence;
    $this->energy = $energy;
}

public function getName(): string
{
    return $this->name;
} 

public function setName(string $name): void
{
    $this->name = $name;
}

public function getLevelLife():int
{
    return $this->levelLife;
}


public function setLevelLife(int $levelLife):void
{
    $this->levelLife = $levelLife;
}

public function getStrength():int
{
    return $this->strength;
}

public function setStrength(int $strength):void
{
    $this->strength = $strength; 
}

public function getIntelligence():int
{
    return $this->intelligence;
} 

public function setIntelligence(int $intelligence): void
{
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

public function setDamage(int $damage):void
{
    $this->damage = $damage;
}


public function defend(Character $attacker)
{
            // Diminuer
                if($this->energy >= 20){
                    $minimizeAttaque =  ($attacker->damage)*(1/100) ;

                    $this->levelLife+=(int) $minimizeAttaque;
                }
}

    public function attack(Character $ennemy): static // avec le mot-clé pouvoir accéder à l'objet courant à la fin de l'execution de la méthode
    {
        $damage = (rand(0, 100) / 100) * $this->strength;
        $this->damage =$damage;

        try {
            if($this->energy>=15){
                $this->energy-=15;
                echo 'Il te reste ' . $this->energy . ' d\'énergie';
                $ennemy->intelligence-=3;

                $ennemy->levelLife-= (int) $damage;

              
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
       $this->levelLife+= round(10 + ($this->intelligence/100));
    }
}