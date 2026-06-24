<?php

class Reservation
{
    private $id;
    private $dateReservation;
    private $statut;

    public function __construct($id, $dateReservation, $statut)
    {
        $this->id = $id;
        $this->dateReservation = $dateReservation;
        $this->statut = $statut;
    }
}
?>