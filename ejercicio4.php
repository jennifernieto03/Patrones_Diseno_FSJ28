<?php

interface Mensaje {
    public function formatoSalida();
}

class consolaStrategyA implements Mensaje {
    public function formatoSalida() {
        echo "Mostrando mensaje en formato consola\n";
    }
}

class JSONStrategyB implements Mensaje {
    public function formatoSalida() {
        echo "Mostrando mensaje en formato JSON\n";
    }
}

class txtStrategyB implements Mensaje {
    public function formatoSalida() {
        echo "Mostrando mensaje en formato txt\n";
    }
}

class EnvioMensaje {
    private Mensaje $estrategia;

    public function __construct(Mensaje $estrategia) {
        $this->estrategia = $estrategia;
    }

    public function enviarMensaje() {
        echo "Mensaje enviándose...\n";
        $this->estrategia->formatoSalida();
    }
}

$envioConsola = new EnvioMensaje(new consolaStrategyA());
$envioConsola->EnviarMensaje();
echo "<br>";
$envioJSON = new EnvioMensaje(new JSONStrategyB());
$envioJSON->EnviarMensaje();
echo "<br>";
$envioTxt = new EnvioMensaje(new txtStrategyB());
$envioTxt->EnviarMensaje();

