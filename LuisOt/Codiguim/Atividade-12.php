<?php

class Funcionario {

    private $nome;
    private $cargo;
    private $salario;

    public function __construct($nome, $cargo, $salario) {

        $this->nome = $nome;
        $this->cargo = $cargo;
        $this->salario = $salario;

    }

    public function getNome() {

        return $this->nome;

    }

    public function getCargo() {

        return $this->cargo;

    }

    public function getSalario() {

        return $this->salario;

    }

    public function aumentarSalario($percentual) {

        $this->salario = $this->salario * (1 + $percentual / 100);

    }

    public function exibir() {

        echo "Nome: " . $this->getNome() . "<br>";
        echo "Cargo: " . $this->getCargo() . "<br>";
        echo "Salário: R$ " . number_format($this->getSalario(), 2, ',', '.') . "<br><br>";

    }

}

$f = new Funcionario("Ricardo", "Supervisor", 2500);

echo "Antes do aumento:<br>";

$f->exibir();

$f->aumentarSalario(15);

echo "Depois do aumento:<br>";

$f->exibir();

?>