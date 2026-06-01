<?php

class Carro {

    private $modelo;

    public function __construct($modelo) {

        $this->modelo = $modelo;

    }

    public function getModelo() {

        return $this->modelo;

    }

}

// Antes estava assim:
// $c = Carro('Fusca');

// O erro acontecia porque faltou a palavra-chave new

// Sem o new, o PHP entende Carro()
// como uma funcao comum e nao como um objeto

// Correção:
// Foi adicionado o new para criar
// corretamente a instancia da classe

$c = new Carro('Fusca');

echo $c->getModelo();

?>