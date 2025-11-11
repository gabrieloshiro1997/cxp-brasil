<?php

class Elevador
{

    private SplQueue $filaChamados;

    private int $andarAtual;

    private int $capacidade;

    public function __construct(int $capacidade)
    {
        $this->filaChamados = new SplQueue();
        $this->andarAtual = 0;
        $this->capacidade = $capacidade;
    }

    // Chama o elevador para um determinado andar
    public function chamar(int $andar): void
    {
        if ($andar < 0) {
            echo "O andar deve ser maior ou igual a 0\n";
            return;
        }

        //Verifica se o último andar na fila é o mesmo que foi solicitado. Caso seja verdade, a chamada é ignorada
        if (!$this->filaChamados->isEmpty() && $this->filaChamados->top() == $andar) {
            echo "Chamada ignorada. O último andar na fila é o mesmo andar solicitado.\n";
            return;
        }

        $this->filaChamados->enqueue($andar);
        echo "Chamado para o andar $andar solicitado.\n";
    }

    // Move o elevador para o próximo andar da fila
    public function mover(): void
    {
        if ($this->filaChamados->isEmpty()) {
            echo "Não há chamados pendentes.\n";
            return;
        }

        $proximoAndar = $this->filaChamados->dequeue();

        echo "Indo do andar {$this->andarAtual} para o andar {$proximoAndar}...\n";
        sleep(1);

        $this->andarAtual = $proximoAndar;
        echo "Elevador chegou ao andar {$this->andarAtual}.\n";
    }

    //Retorna o andar atual do elevador.
    public function getAndarAtual(): int
    {
        return $this->andarAtual;
    }


    //Retorna uma cópia da fila de chamados pendentes.
    public function getChamadosPendentes(): SplQueue
    {
        return clone $this->filaChamados;
    }

    //Exibe os andares pendentes na fila.
    public function mostrarChamadosPendentes(): void
    {
        $filaChamados = $this->getChamadosPendentes();
        if ($filaChamados->isEmpty()) {
            echo "Nenhum chamado pendente.\n";
            return;
        }

        //Converte o objeto para ser manipulado como array
        $andares = iterator_to_array($this->filaChamados);

        //Concatena os valores do array em uma string, separando por vírgula
        echo "Chamados pendentes: " . implode(', ', $andares) . "\n";
    }
}
