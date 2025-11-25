<?php

class Personnes
{

    private $id;
    private $nom;
    private $prenom;

    public function __construct($id, $nom, $prenom)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
    }

    // GETTERS

    public function getId()
    {
        return $this->id;
    }

    public function getNom()
    {
        return $this->nom;
    }

     public function getPrenom()
    {
        return $this->prenom;
    }

    // SETTERS

    public function setNom()
    {
        return $this->nom;
    }

     public function setPrenom()
    {
        return $this->prenom;
    }
}
