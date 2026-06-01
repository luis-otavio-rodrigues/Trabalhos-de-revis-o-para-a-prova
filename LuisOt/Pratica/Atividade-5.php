<?php

class Aluno {

    private $nome;
    private $nota;

    public function __construct($nome, $nota) {

        $this->nome = $nome;
        $this->nota = $nota;

    }

    public function exibir() {

        // Antes estava assim:
        // echo 'Aluno: ' . $nome . ' - Nota: ' . $nota;

        // O erro acontecia porque $nome e $nota
        // nao existem como variaveis locais dentro do metodo

        // Para acessar atributos da classe,
        // precisamos usar $this->

        echo 'Aluno: ' . $this->nome . ' - Nota: ' . $this->nota;

    }

}

$a = new Aluno('Carlos', 8.5);

$a->exibir();

?>