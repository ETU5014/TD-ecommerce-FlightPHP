
<?php

class ProduitsController
{
    private $categorieModel;
    private $produitsModel;

    public function __construct($categorieModel, $produitsModel)
    {
        $this->categorieModel = $categorieModel;
        $this->produitsModel = $produitsModel;
    }

    // Display all products
    public function index()
    {
        $categories = $this->categorieModel->listeCategories();
        $produits = $this->produitsModel->tousLesProduits();

        page('produits', [
            'titre' => 'Tous les produits',
            'categories' => $categories,
            'produits' => $produits,
            'active' => null,
            'nomCategorie' => 'Tous les produits'
        ]);
    }

    // Display products from a category
    public function parCategorie($id)
    {
        $categorie = $this->categorieModel->trouverCategorie($id);

        if (!$categorie) {
            Flight::notFound();
            return;
        }

        $categories = $this->categorieModel->listeCategories();
        $produits = $this->produitsModel->produitsParCategorie($id);

        page('produits', [
            'titre' => $categorie['nom'],
            'categories' => $categories,
            'produits' => $produits,
            'active' => (int) $id,
            'nomCategorie' => $categorie['nom']
        ]);
    }

    // Display one product
    public function fiche($id)
    {
        $produit = $this->produitsModel->ficheProduit($id);

        if (!$produit) {
            Flight::notFound();
            return;
        }

        $categories = $this->categorieModel->listeCategories();

        $autres = $this->produitsModel->produitsSimilaires(
            $id,
            $produit['categorie_id'],
            3
        );

        page('fiche', [
            'titre' => $produit['nom'],
            'categories' => $categories,
            'produit' => $produit,
            'autres' => $autres
        ]);
    }
}