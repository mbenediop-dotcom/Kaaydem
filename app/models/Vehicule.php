<?php

class Vehicule
{
    private $id;
    private $marque;
    private $modele;
    private $immatriculation;

    public function __construct($id, $marque, $modele, $immatriculation)
    {
        $this->id = $id;
        $this->marque = $marque;
        $this->modele = $modele;
        $this->immatriculation = $immatriculation;
    }
}

?>