<?php

// Importer l'entité Character
require_once '../src/Entity/Character.php';

// Créer de nouveaux personnages avec leurs caractéristiques
$godzilla =  new Character("Godzila",intelligence:70,strength:70,energy:40, levelLife:100);
$godzilla->setName('Godzila');
$godzilla->setStrength(70);
$godzilla->setIntelligence(50);

$kong = new Character("Kong", intelligence:70,strength:70,energy:40, levelLife:100);
$kong->setName('Kong');
$kong->setLevelLife(70); // écraser la valeur par défaut
$kong->setIntelligence(80);
$kong->setStrength(80);
$kong->setEnergy(90); // écraser la valeur par défaut

// Le combat
$kong->attack($godzilla);
$godzilla->defend($kong);
$kong->heal();
var_dump('kong guerrit');

echo '<pre>';
print_r($kong);
echo '<pre>';
