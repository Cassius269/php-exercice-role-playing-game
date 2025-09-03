<?php

namespace App\Entity;

use Exception;

/*
    Créez une classe Arena avec une méthode :​
    public function playRound(Character $attacker, Character $defender): void​
    Elle doit :​
    Avant de commencer, vérifier que les deux personnages ont encore des points de vie (health > 0). Si l’un d’eux est à 0, afficher un message et ne pas exécuter le round.​
    Faire attaquer l’attaquant (attack()).​
    Si l’attaquant implémente la méthode utilisée useAbility() (par ex. 40 % de chances).​
    Faire se soigner le défenseur (heal()).​
*/


class Arena {
    public function playRound(Assassin $attacker, Warrior $defender):void
    {
        if($attacker->getLevelLife()<=0 || $defender->getLevelLife()<=0){
            throw new Exception('Les deux personnages doivent être en vie pour commencer un combat');
        }

        $attacker->attack($defender);

        $defender->heal();
    }
}