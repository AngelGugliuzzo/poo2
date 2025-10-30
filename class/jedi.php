<?php

//3)un metodo llamado dialogo que muestre un mensaje con la intencion del personaje (aplicar polimorfismo).
//°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°
//4)Un metodo adicional que no tenga polimorfismo en cada una de de las clases.
//°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°°

class Jedi extends StarWars {
public string $clase="Jedi";

    public function dialogo() {
        $texto="soy un " . $this->clase . " y me acompaña el lado bueno de la fuerza  ✨✨✨✨";
         return $texto;
    }  
    
    public function pertenencia(){
        $texto= "soy un : $this->clase y pertenezco a la República 🏳‍🌈🏳‍🌈🏳‍🌈🏳‍🌈";
        return $texto;
    }
}







?>