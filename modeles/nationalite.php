<?php
class Nationalite{
    /**
     * numéro de la nationalité
     *
     * @var int
     */
    private $num;

    /**
     * libelle de la nationalité
     *
     * @var string
     */
    private $libelle;

    /**
     * num continent (clé étrangère) relié à num de continent
     *
     * @var int
     */
    private $numContinent;

    /**
     * Get the value of num
     */ 
    public function getNum()
    {
        return $this->num;
    }

    /**
     * Lit le libelle
     *
     * @return string
     */
    public function getLibelle() : string
    {
        return $this->libelle;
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
     * Renvoie l'objet continent associé
     */
    public function getNumContinent() : Continent
    {
        return Continent::findById($this->numContinent);
    }

    /**
     * Retourne le numéro du continent
     *
     * @return int
     */
    public function getNumContinentId() : int
    {
        return $this->numContinent;
    }

    /**
     * ecrit le num continent
     *
     * @param continent $continent
     * @return self
     */
    public function setNumContinent(continent $continent): self
    {
        $this->numContinent = $continent->getNum();

        return $this;
    }


    /**
     * Retourne l'ensemble des nationalites
     *
     * @return Nationalite[] tableau d'objet nationalite
     */
    public static function findAll() :array
    {
        $req=MonPdo::getInstance()->prepare("select n.num as numero, n.libelle as 'libNation', c.libelle as 'libContinent' from nationalite n, continent c where n.numContinent = c.num");
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->execute();
        $lesResultats=$req->fetchAll();
        return $lesResultats;
    }

    /**
     * trouve une nationalite par son num
     *
     * @param integer $id numéro de la nationalite
     * @return Nationalite objet nationalite trouvée
     */
    public static function findById(int $id) :Nationalite
    {
        $req=MonPdo::getInstance()->prepare("Select * from Nationalite where num= :id");
        $req->setFetchMode(PDO::FETCH_CLASS|PDO::FETCH_PROPS_LATE,'Nationalite');
        $req->bindParam(':id', $id);
        $req->execute();
        $leResultats=$req->fetch();
        return $leResultats;
    }

    /**
     * Permet d'ajouter une nationalite
     *
     * @param Nationalite $nationalite nationalite à ajouter
     * @return integer resultat (1 si l'opération a réussi, 0 sinon)
     */
    public static function add (Nationalite $nationalite) :int
    {
        $req=MonPdo::getInstance()->prepare("insert into nationalite(libelle,numContinent) values(:libelle, :numContinent)");
        $req->bindParam(':libelle', $nationalite->getLibelle());
        $req->bindParam(':numContinent', $nationalite->getNumContinentId());
        $nb=$req->execute();
        return $nb;
    }

    /**
     * Permet de modifier une nationalite
     *
     * @param Nationalite $nationalite nationalite à modifier
     * @return integer resultat (1 si l'opération a réussi, 0 sinon)
     */
    public static function update(Nationalite $nationalite) :int
    {
        $req=MonPdo::getInstance()->prepare("update nationalite set libelle= :libelle, numContinent= :numContinent where num= :id");
        $req->bindParam(':id', $nationalite->getNum());
        $req->bindParam(':libelle', $nationalite->getLibelle());
        $req->bindParam(':numContinent', $nationalite->getNumContinentId());
        $nb=$req->execute();
        return $nb;
    }

    /**
     * Permet de supprimer une nationalite
     *
     * @param Nationalite $nationalite nationalite à supprimer
     * @return integer resultat (1 si l'opération a réussi, 0 sinon)
     */
    public static function delete(Nationalite $nationalite) :int
    {
        $req=MonPdo::getInstance()->prepare("delete from nationalite where num= :id");
        $req->bindParam(':id', $nationalite->getNum());
        $nb=$req->execute();
        return $nb;
    }


    
}
