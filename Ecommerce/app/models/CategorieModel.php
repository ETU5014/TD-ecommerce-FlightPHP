
<?php

class CategorieModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function listeCategories()
    {
        $sql = "SELECT * FROM categorie ORDER BY id ASC";
        $requete = $this->db->prepare($sql);
        $requete->execute();

        return $requete->fetchAll();
    }

    public function trouverCategorie($id)
    {
        $sql = "SELECT * FROM categorie WHERE id = ?";
        $requete = $this->db->prepare($sql);
        $requete->execute([$id]);

        return $requete->fetch();
    }
}
