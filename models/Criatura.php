<?php

abstract class Criatura
{
    protected $nombre;
    protected $especie;
    protected $peligrosidad;
    protected $salud;

    public function __construct($nombre, $especie, $peligrosidad, $salud)
    {
        $this->nombre = $nombre;
        $this->especie = $especie;
        $this->peligrosidad = $peligrosidad;
        $this->salud = $salud;
    }

    public function getNombre() { return $this->nombre; }
    public function getEspecie() { return $this->especie; }
    public function getPeligrosidad() { return $this->peligrosidad; }
    public function getSalud() { return $this->salud; }

    abstract public function hacerSonido();
}