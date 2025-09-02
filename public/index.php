<?php

require_once "../src/Entity/Character.php";

// Importer l'entité Character
use App\Entity\Character;

 
// Créer de nouveaux personnages avec leurs caractéristiques
$godzilla = new Character(name: "Godzilla", intelligence: 70, strength: 70);
$godzilla->setName('Godzila');
$godzilla->setStrength(70);
$godzilla->setIntelligence(50);

$kong = new Character("Kong", intelligence:70,strength:70);
$kong->setName('KONG');
$kong->setLevelLife(70); // écraser la valeur par défaut
$kong->setIntelligence(80);
$kong->setStrength(80);
$kong->setEnergy(90); // écraser la valeur par défaut

// Le combat
$kong->attack($godzilla);
$godzilla->defend();
$kong->heal();
var_dump('kong guerrit');

echo '<pre>';
print_r($kong);
echo '<pre>';
