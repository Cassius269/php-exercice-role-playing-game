<?php

require_once "../src/Entity/Character.php";
require_once "../src/Entity/Assasin.php";
require_once "../src/Entity/Warrior.php";

// use App\Entity\Character;
use App\Entity\Warrior;
use App\Entity\Assassin;

// // Créer de nouveaux personnages avec leurs caractéristiques
// $godzilla = new Character(name: "Godzilla", intelligence: 70, strength: 70);
// $godzilla->setName('Godzila');
// $godzilla->setStrength(70);
// $godzilla->setIntelligence(50);

// $kong = new Character("Kong", intelligence:70,strength:70);
// $kong->setName('KONG');
// $kong->setLevelLife(70); // écraser la valeur par défaut
// $kong->setIntelligence(80);
// $kong->setStrength(80);
// $kong->setEnergy(90); // écraser la valeur par défaut

// // Le combat
// $kong->attack($godzilla);
// $godzilla->defend();
// $kong->heal();
// var_dump('kong guerrit');

// echo '<pre>';
// print_r($kong);
// echo '<pre>';

// Création de personnages de types assassin et warrior
$john = new Assassin('John', 100, 60, 60);

$duponty = new Warrior('Duponty', 100, 80, 40);

// Inspection des caractéristiques des personnages
echo $john->inspect();
echo '<br>';
echo $duponty->inspect();

// Tester l'interface
$duponty->useAbility($john);