<?php

require_once "Utilisateur.php";

class Passager extends Utilisateur
{
    public function __construct($id, $nom, $prenom, $email)
    {
        parent::__construct($id, $nom, $prenom, $email);
    }
}

?>