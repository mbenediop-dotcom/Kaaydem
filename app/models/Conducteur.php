<?php

require_once "Utilisateur.php";

class Conducteur extends Utilisateur
{
    private $permis;

    public function __construct($id, $nom, $prenom, $email, $permis)
    {
        parent::__construct($id, $nom, $prenom, $email);
        $this->permis = $permis;
    }

    public function getPermis()
    {
        return $this->permis;
    }

    public function setPermis($permis)
    {
        $this->permis = $permis;
    }
}

?>