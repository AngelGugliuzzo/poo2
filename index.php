<?php

/* Ejercicio para marcar asistencia el vienes
//armarlo con carpetas, con clases atributos, polimorfismos, herencias,

Crear una gerarquia de clases que represente os diferentes personajes del universo star Wars,
 la gerarquia debe tener una clase llamada starWars, y al menos 3 clases hijas:sith, jedi,
 y mandalorian.

requisitos:
°°°°°°°°°°
1)Realizar diagramas de clases.
2)Un constructor que reciba el nombre del personaje.
3)Un metodo llamado dialogo que muestre un mensaje con la intencion del personaje (aplicar polimorfismo).
4)Un metodo adicional que no tenga polimorfismo en cada una de de las clases.
5)Atributos(nombres) tiene que estar protegido.*/

require_once "class/StarWars.php";
require_once "class/jedi.php";
require_once "class/Sith.php";
require_once "class/Mandalorian.php";

$sith= new Sith("sith","jedi","mandalorian"," ");//----->si no pongo nombre, y lo pongo en blanco
echo $sith->setNombre("Dart Vader");//------>y lo agrego en un setter,
echo $sith->getNombre(); //------->el getter muestra el nombre,
echo "<br>";
echo $sith->dialogo();
echo "<br>";
echo $sith->manejo();
echo "<br>";
echo $sith->setnombre("lord sidius");
echo "<br>";
echo $sith->getNombre();
echo "<br>";
echo "<br>";


$jedi= new Jedi("sith","jedi","mandalorian","Luke Skywaker");//------>si lo agrego en el objeto, 
echo $jedi->getNombre();//-------->el nombre protegido no lo muestra
echo "<br>";
echo $jedi->setnombre("obi wan");
echo "<br>";
echo $jedi->getNombre();//--------->solo lo muestra despues del setter
echo "<br>";
echo $jedi->dialogo();
echo "<br>";
echo $jedi->pertenencia();
echo "<br>";
echo "<br>";



$mandalorian= new Mandalorian("sith","jedi","mandalorian","");
echo $mandalorian->setNombre("soy un clon 😢");
echo $mandalorian->getNombre();
echo "<br>";
echo $mandalorian->dialogo();
echo "<br>";
echo $mandalorian->vuelo();
echo "<br>";
echo $mandalorian->setNombre("me bautizaron pero no recuerdo 😁😁😁😁");
echo "<br>";
echo $mandalorian->getNombre();
echo "<br>";
echo "<br>";

?>




