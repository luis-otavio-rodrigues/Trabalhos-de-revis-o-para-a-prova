<?php

class Retangulo {

    private $largura;
    private $altura;

    public function __construct($largura, $altura) {

        if ($largura > 0 && $altura > 0) {

            $this->largura = $largura;
            $this->altura = $altura;

        }

    }

    public function getLargura() {

        return $this->largura;

    }

    public function setLargura($largura) {

        if ($largura > 0) {

            $this->largura = $largura;

        }

    }

    public function getAltura() {

        return $this->altura;

    }

    public function setAltura($altura) {

        if ($altura > 0) {

            $this->altura = $altura;

        }

    }

    public function calcularArea() {

        return $this->largura * $this->altura;

    }

    public function calcularPerimetro() {

        return 2 * ($this->largura + $this->altura);

    }

}

$r1 = new Retangulo(8, 6);
$r2 = new Retangulo(5, 4);

echo "Área do Retângulo 1: " . $r1->calcularArea() . "<br>";
echo "Perímetro do Retângulo 1: " . $r1->calcularPerimetro() . "<br><br>";

echo "Área do Retângulo 2: " . $r2->calcularArea() . "<br>";
echo "Perímetro do Retângulo 2: " . $r2->calcularPerimetro() . "<br><br>";

if ($r1->calcularArea() > $r2->calcularArea()) {

    echo "O Retângulo 1 possui a maior área";

} else {

    echo "O Retângulo 2 possui a maior área";

}

?>