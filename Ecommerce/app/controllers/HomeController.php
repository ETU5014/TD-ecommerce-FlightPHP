
<?php

class HomeController
{
    private $categorieModel;
    private $produitsModel;

    public function __construct($categorieModel, $produitsModel)
    {
        $this->categorieModel = $categorieModel;
        $this->produitsModel = $produitsModel;
    }

    public function index()
    {
        $categories = $this->categorieModel->listeCategories();

        $nouveautes = [];

        foreach ($categories as $categorie) {
            $nouveautes[$categorie['id']] =
                $this->produitsModel->derniersProduits($categorie['id'], 3);
        }

        page('home', [
            'titre' => 'Accueil',
            'categories' => $categories,
            'nouveautes' => $nouveautes
        ]);
    }
}