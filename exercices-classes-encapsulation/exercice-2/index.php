<?php
// J'inclue la classe pour pouvoir l'utiliser
require 'Character.php';

// Instanciation de la classe avec l'id 1
$character = new Character(1);

// Le premier affichage : utilisera "Jane Doe" par défaut
echo "Nom par défaut : " . $character->getFullName() . '<br>'; 

// Modification des données via les setters
$character->setFirstName('Sarah');
$character->setLastName('Connor');

// Le Deuxième affichage : utilisera les nouvelles valeurs
echo "Nom après modification : " . $character->getFullName() . '<br>'; 
