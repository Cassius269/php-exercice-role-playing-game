<?php
namespace App\Entity;

require_once 'Interface/SpecialAbilityInterface.php';

use App\Entity\Interface\SpecialAbilityInterface;
use Exception;

class Arena  {
    public function playRound(Assassin $attacker, Warrior $defender):void
    {
        if($attacker->getLevelLife()<=0 || $defender->getLevelLife()<=0){
            throw new Exception('Les deux personnages doivent être en vie pour commencer un combat');
        }

        $attacker->attack($defender);
        if($attacker instanceof SpecialAbilityInterface && rand(0,100) <= 40){
            $$attacker->useAbility($defender);
        }

        $defender->heal();
    }
}