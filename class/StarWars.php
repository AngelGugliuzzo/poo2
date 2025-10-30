<?php

//2)un constructor que reciba el nombre del personaje.
//°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°
//5)Atributos(nombres) tiene que estar protegido.*/
//°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°

class StarWars{
    //al menos 3 clases hijas:sith, jedi,y mandalorian

    //atributos
     public $sith;
     public $jedi;
     public $mandalorian;
     protected $nombre;
    
    //modelo constructor
    public function __construct($sith, $jedi, $mandalorian,$nombre){
        $this->sith = $sith;
        $this->jedi = $jedi;
        $this->mandalorian= $mandalorian;
    }

    /*Getter and <seeter*/


    public function getNombre(){
        return $this->nombre;
    }


    public function setNombre($nombre){ // permite modificar el nombre
         $this->nombre = $nombre;
    }


}

?>