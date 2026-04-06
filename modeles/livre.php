<?php
class Livre{
    /**
     * Num du livre
     *
     * @var int
     */
    private $num;

    /**
     * ISBN du livre
     *
     * @var string
     */
    private $isbn;

    /**
     * Titre du livre
     *
     * @var string
     */
    private $titre;

    /**
     * Prix du livre
     *
     * @var float
     */
    private $prix;

    /**
     * Éditeur du livre
     *
     * @var string
     */
    private $editeur;

    /**
     * Année de publication
     *
     * @var int
     */
    private $annee;

    /**
     * Langue du livre
     *
     * @var string
     */
    private $langue;

    /**
     * Num de l'auteur
     *
     * @var int
     */
    private $numAuteur;

    /**
     * Num du genre
     *
     * @var int
     */
    private $numGenre;

    // Getters et setters
    public function getNum() {
        return $this->num;
    }

    public function setNum($num) {
        $this->num = $num;
        return $this;
    }

    public function getIsbn() {
        return $this->isbn ?? '';
    }

    public function setIsbn($isbn) {
        $this->isbn = $isbn;
        return $this;
    }

    public function getTitre() {
        return $this->titre ?? '';
    }

    public function setTitre($titre) {
        $this->titre = $titre;
        return $this;
    }

    public function getPrix() {
        return $this->prix;
    }

    public function setPrix($prix) {
        $this->prix = $prix;
        return $this;
    }

    public function getEditeur() {
        return $this->editeur ?? '';
    }

    public function setEditeur($editeur) {
        $this->editeur = $editeur;
        return $this;
    }

    public function getAnnee() {
        return $this->annee;
    }

    public function setAnnee($annee) {
        $this->annee = $annee;
        return $this;
    }

    public function getLangue() {
        return $this->langue ?? '';
    }

    public function setLangue($langue) {
        $this->langue = $langue;
        return $this;
    }

    public function getNumAuteur() {
        return $this->numAuteur;
    }

    public function setNumAuteur($numAuteur) {
        $this->numAuteur = $numAuteur;
        return $this;
    }

    public function getNumGenre() {
        return $this->numGenre;
    }

    public function setNumGenre($numGenre) {
        $this->numGenre = $numGenre;
        return $this;
    }

    /**
     * Retourne l'ensemble des livres
     *
     * @return array
     */
    public static function findAll() : array {
        $req=MonPdo::getInstance()->prepare("select * from livre order by titre");
        $req->setFetchMode(PDO::FETCH_CLASS, 'Livre');
        $req->execute();
        $lesLivres=$req->fetchAll();
        return $lesLivres;
    }

    /**
     * Trouve un livre par son num
     *
     * @param integer $id
     * @return Livre
     */
    public static function findById(int $id) : Livre {
        $req=MonPdo::getInstance()->prepare("select * from livre where num = :id");
        $req->setFetchMode(PDO::FETCH_CLASS, 'Livre');
        $req->bindParam(':id', $id);
        $req->execute();
        $leLivre=$req->fetch();
        return $leLivre;
    }

    /**
     * Permet d'ajouter un livre
     *
     * @param Livre $livre
     * @return integer
     */
    public static function add(Livre $livre) : int {
        $req=MonPdo::getInstance()->prepare("insert into livre (isbn, titre, prix, editeur, annee, langue, numAuteur, numGenre) values (:isbn, :titre, :prix, :editeur, :annee, :langue, :numAuteur, :numGenre)");
        $req->bindParam(':isbn', $livre->getIsbn());
        $req->bindParam(':titre', $livre->getTitre());
        $req->bindParam(':prix', $livre->getPrix());
        $req->bindParam(':editeur', $livre->getEditeur());
        $req->bindParam(':annee', $livre->getAnnee());
        $req->bindParam(':langue', $livre->getLangue());
        $req->bindParam(':numAuteur', $livre->getNumAuteur());
        $req->bindParam(':numGenre', $livre->getNumGenre());
        $req->execute();
        return $req->rowCount();
    }

    /**
     * Permet de modifier un livre
     *
     * @param Livre $livre
     * @return integer
     */
    public static function update(Livre $livre) : int {
        $req=MonPdo::getInstance()->prepare("update livre set isbn = :isbn, titre = :titre, prix = :prix, editeur = :editeur, annee = :annee, langue = :langue, numAuteur = :numAuteur, numGenre = :numGenre where num = :id");
        $req->bindParam(':id', $livre->getNum());
        $req->bindParam(':isbn', $livre->getIsbn());
        $req->bindParam(':titre', $livre->getTitre());
        $req->bindParam(':prix', $livre->getPrix());
        $req->bindParam(':editeur', $livre->getEditeur());
        $req->bindParam(':annee', $livre->getAnnee());
        $req->bindParam(':langue', $livre->getLangue());
        $req->bindParam(':numAuteur', $livre->getNumAuteur());
        $req->bindParam(':numGenre', $livre->getNumGenre());
        $req->execute();
        return $req->rowCount();
    }

    /**
     * Permet de supprimer un livre
     *
     * @param Livre $livre
     * @return integer
     */
    public static function delete(Livre $livre) : int {
        $req=MonPdo::getInstance()->prepare("delete from livre where num = :id");
        $req->bindParam(':id', $livre->getNum());
        $req->execute();
        return $req->rowCount();
    }
}
?>
