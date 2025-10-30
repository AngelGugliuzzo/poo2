<?php

//3)un metodo llamado dialogo que muestre un mensaje con la intencion del personaje (aplicar polimorfismo).
//°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°
//4)Un metodo adicional que no tenga polimorfismo en cada una de de las clases.
//°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°

class Mandalorian extends StarWars {
public string $clase="Mandalorian";

    public function dialogo (){
        $texto="soy un " . $this->clase . " y no uso sable de luz y la fuerza no me interesa  😛😛😛😛😁😁😁";
        return $texto;
    }

    public function vuelo(){
        $texto="soy un $this->clase, y vuelo mi nave espacial 🚀🚀🚀🚀";
        return $texto;
    }

}









?>