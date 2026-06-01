<?php

class Pessoa {

    private $idade;

    public function setIdade($idade) {

        // Antes estava assim:
        // if ($idade < 0) {
        //     echo 'Idade invalida!';
        // }
        // $this->idade = $idade;

        // O erro acontecia porque mesmo mostrando
        // a mensagem de erro, o valor negativo
        // ainda era salvo no atributo

        if ($idade < 0) {

            echo 'Idade invalida!';

            // Foi adicionado o return
            // para impedir a atribuicao

            return;

        }

        // Agora a idade so sera salva
        // se o valor for valido

        $this->idade = $idade;

    }

    public function getIdade() {

        return $this->idade;

    }

}

$p = new Pessoa();

$p->setIdade(-5);

echo $p->getIdade();

?>