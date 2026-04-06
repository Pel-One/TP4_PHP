<?php
class Auteur
{
    private $num;
    private $nom;
    private $prenom;
    private $numNationalite;

    public function getNum()
    {
        return $this->num;
    }

    public function setNum(int $num): self
    {
        $this->num = $num;
        return $this;
    }

    public function getNom(): string
    {
        return $this->nom ?? '';
    }

    public function getPrenom(): string
    {
        return $this->prenom ?? '';
    }

    public function getNumNationalite(): ?int
    {
        return $this->numNationalite;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function setPrenom(?string $prenom): self
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function setNumNationalite(?int $numNationalite): self
    {
        $this->numNationalite = $numNationalite;
        return $this;
    }

    public static function findAll(string $motClef = '', ?int $numNationalite = null): array
    {
        $sql = "SELECT a.num AS numero, a.nom, a.prenom, n.libelle AS nationalite FROM auteur a LEFT JOIN nationalite n ON a.numNationalite = n.num";
        $conditions = [];

        if ($motClef !== '') {
            $conditions[] = "(a.nom LIKE :motClef OR a.prenom LIKE :motClef)";
        }
        if ($numNationalite !== null && $numNationalite > 0) {
            $conditions[] = "a.numNationalite = :numNationalite";
        }
        if (!empty($conditions)) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY a.nom, a.prenom';

        $req = MonPdo::getInstance()->prepare($sql);
        if ($motClef !== '') {
            $search = '%' . $motClef . '%';
            $req->bindParam(':motClef', $search);
        }
        if ($numNationalite !== null && $numNationalite > 0) {
            $req->bindParam(':numNationalite', $numNationalite, PDO::PARAM_INT);
        }
        $req->execute();
        return $req->fetchAll(PDO::FETCH_OBJ);
    }

    public static function findById(int $id): Auteur
    {
        $req = MonPdo::getInstance()->prepare("SELECT * FROM auteur WHERE num = :id");
        $req->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Auteur');
        $req->bindParam(':id', $id, PDO::PARAM_INT);
        $req->execute();
        return $req->fetch();
    }

    public static function add(Auteur $auteur): int
    {
        $req = MonPdo::getInstance()->prepare("INSERT INTO auteur(nom, prenom, numNationalite) VALUES(:nom, :prenom, :numNationalite)");
        $req->bindParam(':nom', $auteur->getNom());
        $req->bindParam(':prenom', $auteur->getPrenom());
        $numNationalite = $auteur->getNumNationalite();
        $req->bindValue(':numNationalite', $numNationalite, $numNationalite === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        return $req->execute();
    }

    public static function update(Auteur $auteur): int
    {
        $req = MonPdo::getInstance()->prepare("UPDATE auteur SET nom = :nom, prenom = :prenom, numNationalite = :numNationalite WHERE num = :id");
        $req->bindParam(':id', $auteur->getNum(), PDO::PARAM_INT);
        $req->bindParam(':nom', $auteur->getNom());
        $req->bindParam(':prenom', $auteur->getPrenom());
        $numNationalite = $auteur->getNumNationalite();
        $req->bindValue(':numNationalite', $numNationalite, $numNationalite === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        return $req->execute();
    }

    public static function delete(Auteur $auteur): int
    {
        $req = MonPdo::getInstance()->prepare("DELETE FROM auteur WHERE num = :id");
        $req->bindParam(':id', $auteur->getNum(), PDO::PARAM_INT);
        return $req->execute();
    }
}
?>
