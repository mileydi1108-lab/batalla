<?php
class Personaje {
    public $nombre;
    public $vida;
    public $ataqueMinimo;
    public $ataqueMaximo;
    public $probabilidadEvasion;

    function __construct($nombre, $vida, $ataqueMinimo, $ataqueMaximo, $probabilidadEvasion) {
        $this->nombre = $nombre;
        $this->vida = $vida;
        $this->ataqueMinimo = $ataqueMinimo;
        $this->ataqueMaximo = $ataqueMaximo;
        $this->probabilidadEvasion = $probabilidadEvasion;
    }

    function atacar() {
        return rand($this->ataqueMinimo, $this->ataqueMaximo);
    }

    function esquivar() {
        $numero = rand(1,100);
        return $numero <= $this->probabilidadEvasion ? true : false;
    }

    function recibirDaño($daño) {
        $this->vida = $this->vida - $daño;
        $this->vida = $this->vida < 0 ? 0 : $this->vida;
    }
}

$vidaDeadpool = (int) readline("Ingrese la vida inicial de Deadpool: ");
$vidaWolverine = (int) readline("Ingrese la vida inicial de Wolverine: ");

$deadpool = new Personaje("Deadpool", $vidaDeadpool, 10, 100, 25);
$wolverine = new Personaje("Wolverine", $vidaWolverine, 10, 120, 20);

$numeroTurno = 1;
while($deadpool->vida > 0 && $wolverine->vida > 0){
    echo "Turno ".$numeroTurno."\n";

    $daño = $deadpool->atacar();
    if($daño == $deadpool->ataqueMaximo){
        $wolverine->recibirDaño($daño);
        echo "Deadpool hizo un golpe crítico de ".$daño."\n";
    } else {
        if($wolverine->esquivar()){
            echo "Wolverine esquivó el ataque\n";
        } else {
            $wolverine->recibirDaño($daño);
            echo "Deadpool hizo ".$daño." de daño\n";
        }
    }

    if($wolverine->vida > 0){
        $daño = $wolverine->atacar();
        if($daño == $wolverine->ataqueMaximo){
            $deadpool->recibirDaño($daño);
            echo "Wolverine hizo un golpe crítico de ".$daño."\n";
        } else {
            if($deadpool->esquivar()){
                echo "Deadpool esquivó el ataque\n";
            } else {
                $deadpool->recibirDaño($daño);
                echo "Wolverine hizo ".$daño." de daño\n";
            }
        }
    }

    echo "Vida de Deadpool: ".$deadpool->vida." | Vida de Wolverine: ".$wolverine->vida."\n";
    echo "----------------------\n";
    $numeroTurno++;
    sleep(1);
}

if($deadpool->vida > 0){
    echo "El ganador es Deadpool\n";
} else {
    echo "El ganador es Wolverine\n";
}
?>
