<?php

class Evaluation
{
    private $id;
    private $note;
    private $commentaire;

    public function __construct($id, $note, $commentaire)
    {
        $this->id = $id;
        $this->note = $note;
        $this->commentaire = $commentaire;
    }

    public function getNote()
    {
        return $this->note;
    }

    public function getCommentaire()
    {
        return $this->commentaire;
    }
}

?>