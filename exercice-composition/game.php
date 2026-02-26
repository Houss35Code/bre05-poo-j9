<?php
require 'Character.php';

$character = new Character('Ragnar');
$character->setWeapon(new Weapon('Sword', 10));

echo $character->getName() . '<br>';
echo $character->getWeapon()->getName() . '<br>';
echo $character->getWeapon()->getDamages() . '<br>';
echo $character->fight();
/*
Ragnar
Sword
10
Mais aïeuh!
*/