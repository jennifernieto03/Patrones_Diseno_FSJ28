<?php

//Crear una interfaz que va a permitir conectarse a las clases que vas a instanciar (Esqueleto y Zombie serna dos clases que van a depender una interfaz)
//Va a tener dos metodos Velocidad() y Ataque()

interface Personaje {
    public function velocidad();
    public function ataque();
}

#clases concretas
class Esqueleto implements Personaje{
    public function velocidad()
    {
        echo "El esqueleto corre rápido";
    }

    public function ataque()
    {
        echo "El esqueleto ataca con un hueso";
    }
}

class Zombie implements Personaje{
    public function velocidad()
    {
        echo "El zombie corre lento";
    }

    public function ataque()
    {
        echo "El zombie ataca con bola y un cuchillo";
    }
}

#FABRICA (va a entender la logica de los productos)
class PersonajeFactory{
    public static function crearPersonaje($nivel): Personaje{
        if ($nivel == "facil"){
            return new Esqueleto();
        } else if($nivel == "dificil"){
            return new Zombie();
        }else {
            throw new Exception("Escoge un grado de dificultad");
        }
    }
}

$esqueleto = PersonajeFactory::crearPersonaje('facil');
$esqueleto->velocidad();