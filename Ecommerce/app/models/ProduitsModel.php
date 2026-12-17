
<?php

class ProduitsModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // Retrieve all products with their category names
    public function tousLesProduits()
    {
        $sql = "SELECT produit.*, categorie.nom AS nom_categorie
                FROM produit
                JOIN categorie ON produit.categorie_id = categorie.id
                ORDER BY produit.id DESC";

        $requete = $this->db->prepare($sql);
        $requete->execute();

        return $requete->fetchAll();
    }

    // Retrieve products from one category
    public function produitsParCategorie($idCategorie)
    {
        $sql = "SELECT produit.*, categorie.nom AS nom_categorie
                FROM produit
                JOIN categorie ON produit.categorie_id = categorie.id
                WHERE produit.categorie_id = ?
                ORDER BY produit.id DESC";

        $requete = $this->db->prepare($sql);
        $requete->execute([$idCategorie]);

        return $requete->fetchAll();
    }

    // Retrieve the latest products in a category
    public function derniersProduits($idCategorie, $limite)
    {
        $sql = "SELECT * FROM produit
                WHERE categorie_id = ?
                ORDER BY id DESC
                LIMIT ?";

        $requete = $this->db->prepare($sql);
        $requete->bindValue(1, $idCategorie, PDO::PARAM_INT);
        $requete->bindValue(2, $limite, PDO::PARAM_INT);
        $requete->execute();

        return $requete->fetchAll();
    }

    // Retrieve one product and its category name
    public function ficheProduit($id)
    {
        $sql = "SELECT produit.*, categorie.nom AS nom_categorie
                FROM produit
                JOIN categorie ON produit.categorie_id = categorie.id
                WHERE produit.id = ?";

        $requete = $this->db->prepare($sql);
        $requete->execute([$id]);

        return $requete->fetch();
    }

    // Retrieve similar products, same category first
    public function produitsSimilaires($id, $categorieId, $limite)
    {
        $sql = "SELECT * FROM produit
                WHERE id != ?
                ORDER BY (categorie_id = ?) DESC, id DESC
                LIMIT ?";

        $requete = $this->db->prepare($sql);
        $requete->bindValue(1, $id, PDO::PARAM_INT);
        $requete->bindValue(2, $categorieId, PDO::PARAM_INT);
        $requete->bindValue(3, $limite, PDO::PARAM_INT);
        $requete->execute();

        return $requete->fetchAll();
    }
}
