<?php

class Produit {
    private $nom ;
    private $prix;
    private $statut;

   public function __construct($nom , $prix )

   {
    $this->nom = $nom;
    $this->prix = $prix;
    if($prix >= 100){
        $this->statut = StatutProduit::PREMIUM ;
    } elseif ( 20 <= $prix < 100) {
        $this->statut = StatutProduit::STANDARD ;
        
    }else {
        $this->statut = StatutProduit::BASIQUE ;

    }
   }

   public function __get($name)
   {
    return $this->$name;
   }

   public function afficherProduit(){
     foreach($this->products as $product){
            echo $product->nom . " : " . $product->prix . " " . "(" .$product->statut->name . ") \n";
        }
   }

}