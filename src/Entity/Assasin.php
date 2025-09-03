<?php
namespace App\Entity;

require_once 'Interface/SpecialAbilityInterface.php';

use App\Entity\Interface\SpecialAbilityInterface;
use Exception;

class Assassin extends Character implements SpecialAbilityInterface {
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

    
    /*
        Assurez-vous que l'assassin a assez d'endurance (au moins 20 points) pour effectuer une attaque furtive.​

    Si l'attaque est possible, déduisez 40 points d'endurance.​

    Calculer le bonus en divisant l’agilité par 100.​

    Calculez les dégâts de l'attaque furtive en multipliant la force par le bonus.​

    Réduisez les dégâts infligés par la défense de la cible.​

    Soustrayez les dégâts de la santé de la cible et mettez à jour sa santé.​

    Affichez un message décrivant l'attaque, les dégâts infligés, et la santé restante de la cible.
    */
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
