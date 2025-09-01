<?php

// Importer l'entité Character
require_once '../src/Entity/Character.php';

// Créer de nouveaux objets Character
$godzilla =  new Character;
$kong = new Character;

var_dump($godzilla, $kong);