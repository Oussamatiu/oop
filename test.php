<?php

echo require_once __DIR__ . "/autoload.php";
require_once __DIR__ . "/autoload.php";
// CLIENTS
$client1 = new Client("Ahmed", "ahmed@gmail.com");
$client2 = new Client("Sara", "sara@gmail.com");
// COMMANDES
$commande1 = new Commande();
$commande2 = new Commande();
// PRODUITS (COMPOSITION)
$commande1->ajouterProduit("PC Gamer", 1200);
$commande1->ajouterProduit("Souris", 50);
$commande1->ajouterProduit("Clavier", 150);
$commande2->ajouterProduit("Téléphone", 800);
$commande2->ajouterProduit("Chargeur", 30);
$commande2->ajouterProduit("Câble USB", 10);
// AGRÉGATION
$client1->ajouterCommande($commande1);
$client2->ajouterCommande($commande2);

// AFFICHAGE
echo "===== CLIENT 1 =====\n";
$client1->afficherCommandes();
echo "\n===== CLIENT 2 =====\n";
$client2->afficherCommandes();


