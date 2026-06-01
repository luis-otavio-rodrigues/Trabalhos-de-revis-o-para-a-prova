<?php

class Produto {

    private $nome;
    private $preco;

    public function __construct($nome, $preco) {

        $this->nome = $nome;
        $this->preco = $preco;

    }

    // Foi criado um metodo getNome()
    // para permitir o acesso ao atributo private
    public function getNome() {

        return $this->nome;

    }

}

$p = new Produto("Teclado", 150.00);

// Antes estava assim:
// echo $p->nome;

// O erro acontecia porque $nome é private
// e nao pode ser acessado diretamente fora da classe

// Correção:
// Agora o acesso é feito pelo metodo getNome()

echo $p->getNome();

?>