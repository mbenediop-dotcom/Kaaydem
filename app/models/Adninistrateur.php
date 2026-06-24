<?php

require_once "Utilisateur.php";

class Administrateur extends Utilisateur
{
    public function __construct($id, $nom, $prenom, $email)
    {
        parent::__construct($id, $nom, $prenom, $email);
    }
}

?>