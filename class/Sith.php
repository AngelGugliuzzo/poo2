<?php

//3)un metodo llamado dialogo que muestre un mensaje con la intencion del personaje (aplicar polimorfismo).
//°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°
//4)Un metodo adicional que no tenga polimorfismo en cada una de de las clases.
//°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°

class Sith extends StarWars {
public string $clase="Sith";

    public function dialogo() {
        $texto= "soy un " . $this->clase . "y me acompaña el lado oscuro de la fuerza 👿👿👹👿👹😈😈👺👺" ;
         return $texto;
    } 
    
    public function manejo(){
        $texto="soy un $this->clase y manejo un sable de luz roja 🤬🤬👿👿👿😡😡😈😈😈👹👹👹";
        return $texto; 
    }
}

?>
