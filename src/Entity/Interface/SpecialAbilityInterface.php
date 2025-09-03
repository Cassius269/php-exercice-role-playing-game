<?php
namespace App\Entity\Interface;

use App\Entity\Character;

interface SpecialAbilityInterface{
    public function useAbility(?Character $target):void;
    public function getAbilityName():string;
}
