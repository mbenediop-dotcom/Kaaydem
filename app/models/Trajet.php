<?php

class Trajet
{
    private $id;
    private $depart;
    private $arrivee;
    private $dateHeure;
    private $places;
    private $prix;

    public function __construct($id, $depart, $arrivee, $dateHeure, $places, $prix)
    {
        $this->id = $id;
        $this->depart = $depart;
        $this->arrivee = $arrivee;
        $this->dateHeure = $dateHeure;
        $this->places = $places;
        $this->prix = $prix;
    }

    public function getDepart()
    {
        return $this->depart;
    }

    public function getArrivee()
    {
        return $this->arrivee;
    }

    public function getPrix()
    {
        return $this->prix;
    }
}
?>