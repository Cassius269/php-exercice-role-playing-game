<?php

// Importer l'entité Character
require_once '../src/Entity/Character.php';

// Créer de nouveaux personnages avec leurs caractéristiques
$godzilla =  new Character;
$godzilla->name='Godzila';
$godzilla->strength = 70;
$godzilla->intelligence = 50;

$kong = new Character;
$kong->name = 'Kong';
$kong->levelLife = 70; // écraser la valeur par défaut
$kong->intelligence = 80;
$kong->strength = 80;
$kong->energy = 100; // écraser la valeur par défaut

// Afficher les personnages

// var_dump($godzilla, $kong);
// echo '<pre>';
// print_r($godzilla);
// echo '</pre>';

echo '<pre>';
print_r($kong);
echo '<pre>';

// Le combat
$kong->attack($godzilla);
$godzilla->defend($kong);
$kong->heal();
var_dump('kong guerrit');
// echo '<pre>';
// print_r($godzilla);
// echo '</pre>';

echo '<pre>';
print_r($kong);
echo '<pre>';
