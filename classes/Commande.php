<?php

class Commande implements Payable {
    private $total ;
    private $products = [];

    public function ajouterProduit($nom ,$prix ){
       $product = new Produit($nom , $prix);
       $this->products[]= $product;
    }

    public function calculerTotal(){
        if(empty($this->products)){
            return 0.0;
        }
         foreach($this->products as $product){
            $total += $product->prix;
         }
         return $total;
    }

    public function getTotal(){
        return $this->total;
    }
    public function getProducts(){
        return $this->products;
    }
    public function afficherCommande(){
         
        foreach($this->products as $product){
            $product->afficherProduit();
        }
        echo $this->calculerTotal();

    }

}