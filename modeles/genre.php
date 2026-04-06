<?php
class Genre{
    /**
     * Num du genre
     *
     * @var int
     */
    private $num;

    /**
     * Libellé du genre
     *
     * @var string
     */
    private $libelle;

    /**
     * Get the value of num
     */ 
    public function getNum()
    {
        return $this->num;
    }

    /**
     * Set the value of num
     *
     * @return  self
     */ 
    public function setNum($num)
    {
        $this->num = $num;

        return $this;
    }

    /**
     * Lit le libelle
     *
     * @return string
     */
    public function getLibelle() : string
    {
        return $this->libelle ?? '';
    }

    /**
     * ecrit dans le libelle
     *
     * @param string $libelle
     * @return self
     */
    public function setLibelle(string $libelle) : self
    {
        $this->libelle = $libelle;

        return $this;
    }

    /**
     * Retourne l'ensemble des genres
     *
     * @return array
     */
    public static function findAll() : array {
        $req=MonPdo::getInstance()->prepare("select * from genre order by libelle");
        $req->setFetchMode(PDO::FETCH_CLASS, 'Genre');
        $req->execute();
        $lesGenres=$req->fetchAll();
        return $lesGenres;
    }

    /**
     * Trouve un genre par son num
     *
     * @param integer $id
     * @return Genre
     */
    public static function findById(int $id) : Genre {
        $req=MonPdo::getInstance()->prepare("select * from genre where num = :id");
        $req->setFetchMode(PDO::FETCH_CLASS, 'Genre');
        $req->bindParam(':id', $id);
        $req->execute();
        $leGenre=$req->fetch();
        return $leGenre;
    }

    /**
     * Permet d'ajouter un genre
     *
     * @param Genre $genre
     * @return integer
     */
    public static function add(Genre $genre) : int {
        $req=MonPdo::getInstance()->prepare("insert into genre (libelle) values (:libelle)");
        $req->bindParam(':libelle', $genre->getLibelle());
        $req->execute();
        return $req->rowCount();
    }

    /**
     * Permet de modifier un genre
     *
     * @param Genre $genre
     * @return integer
     */
    public static function update(Genre $genre) : int {
        $req=MonPdo::getInstance()->prepare("update genre set libelle = :libelle where num = :id");
        $req->bindParam(':id', $genre->getNum());
        $req->bindParam(':libelle', $genre->getLibelle());
        $req->execute();
        return $req->rowCount();
    }

    /**
     * Permet de supprimer un genre
     *
     * @param Genre $genre
     * @return integer
     */
    public static function delete(Genre $genre) : int {
        $req=MonPdo::getInstance()->prepare("delete from genre where num = :id");
        $req->bindParam(':id', $genre->getNum());
        $req->execute();
        return $req->rowCount();
    }
}
?>
