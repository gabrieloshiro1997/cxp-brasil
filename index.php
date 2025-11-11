<?php
require_once 'Elevador.php';

echo "Iniciando simulador de Elevador...\n";
$capacidade = (int) readline("Informe a capacidade máxima do elevador: ");
$elevador = new Elevador($capacidade);

do {
    echo "\n-----------------------------\n";
    echo "Andar atual: {$elevador->getAndarAtual()}\n";
    echo "Escolha uma opção:\n";
    echo "1 - Chamar elevador\n";
    echo "2 - Mover elevador\n";
    echo "3 - Mostrar chamados pendentes\n";
    echo "0 - Sair\n";
    echo "-----------------------------\n\n";

    $opcao = readline("Opção: ");

    switch ($opcao) {
        case '1':
            $andar = (int) readline("Digite o andar para chamar o elevador: ");
            $elevador->chamar($andar);
            break;

        case '2':
            $elevador->mover();
            break;
        case '3':
            $elevador->mostrarChamadosPendentes();
            break;

        case '0':
            echo "Encerrando o sistema...\n";
            break;

        default:
            echo "Opção inválida!\n";
    }

} while ($opcao !== '0');

echo "Programa finalizado.\n";