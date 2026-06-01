<?php

class Estoque {

    private $produtos = [];

    public function adicionarProduto($nome, $quantidade) {

        $this->produtos[] = [
            'nome' => $nome,
            'qtd' => $quantidade
        ];

    }

    public function listarProdutos() {

        foreach ($this->produtos as $p) {

            echo $p['nome'] . ": " . $p['qtd'] . "<br>";

        }

    }

    public function totalItens() {

        $total = 0;

        foreach ($this->produtos as $p) {

            $total += $p['qtd'];

        }

        return $total;

    }

}

$estoque = new Estoque();

$estoque->adicionarProduto("Notebook", 4);
$estoque->adicionarProduto("Impressora", 2);
$estoque->adicionarProduto("Mouse", 10);

echo "Produtos em estoque:<br><br>";

$estoque->listarProdutos();

echo "<br>Total de itens: " . $estoque->totalItens();

?>