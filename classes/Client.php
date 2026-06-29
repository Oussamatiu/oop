<?

class Client extends Personne {
    private $commandes = [];

  
    public function __construct($nom, $email)
    {
     parent::__construct($nom, $email);
    }
    public function ajouterCommande(Commande $commande){
        $this->commandes[] = $commande;
    }
    
    public function afficherCommandes(){
        foreach($this->commandes as $commande){
           $commande->afficherCommande();
        }
    }

}