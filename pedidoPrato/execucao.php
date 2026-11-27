2<?php

require_once("modelo/Pedido.php");
require_once("modelo/Prato.php");

$pratos = [
    new Prato(1, "Camarão à Milanesa", 110.00),
    new Prato(2, "Pizza Margherita", 80.00),
    new Prato(3, "Macarrão à Carbonara", 60.00),
    new Prato(4, "Bife à Parmegiana", 75.00),
    new Prato(5, "Risoto ao Funghi", 70.00),
];

$pedidos = [];
function lerLinha(string $mensagem)
{
    echo $mensagem;
    return trim(fgets(STDIN));
}

function buscarPratoPorNumero(array $pratos, int $numero)
{
    foreach ($pratos as $prato) {
        if ($prato->getNumero() === $numero) {
            return $prato;
        }
    }

    return null;
}

function cadastrarPedido(array &$pedidos, array $pratos)
{
    $nomeCliente = lerLinha("Nome do cliente: ");
    $nomeGarcom = lerLinha("Nome do garçom: ");

    echo "Pratos disponíveis:\n";
    foreach ($pratos as $prato) {
        echo $prato->getNumero() . "-" . $prato->getNome() . "R$: " . number_format($prato->getValor(), 2, ',', '.') . "\n";
    }

    $prato = null;
    while ($prato === null) {
        $numero = (int) lerLinha("Número do prato (1 a 5): ");
        $prato = buscarPratoPorNumero($pratos, $numero);

        if ($prato === null) {
            echo "Prato não encontrado. Tente novamente.\n";
        }
    }

    $pedido = new Pedido($nomeCliente, $nomeGarcom, $prato);
    $pedidos[] = $pedido;

    echo "Pedido cadastrado com sucesso!\n";
}

function cancelarPedido(array &$pedidos)
{
    if (empty($pedidos)) {
        echo "Não há pedidos cadastrados.\n";
        return;
    }

    listarPedidos($pedidos);

    $indice = (int) lerLinha("Índice do pedido a cancelar: ");

    if (!isset($pedidos[$indice])) {
        echo "Índice inválido.\n";
        return;
    }

    array_splice($pedidos, $indice, 1);
    echo "Pedido cancelado com sucesso!\n";
}

function listarPedidos(array $pedidos)
{
    if (empty($pedidos)) {
        echo "Não há pedidos cadastrados.\n";
        return;
    }

    foreach ($pedidos as $indice => $pedido) {
        $prato = $pedido->getPrato();
        $valorFormatado = number_format($prato->getValor(), 2, ',', '.');

        echo $indice . ": O cliente " . $pedido->getNomeCliente() . " foi atendido pelo garçom " . $pedido->getNomeGarcom() . " pediu um prato de " . $prato->getNome()
                . " no valor de R$ " . $valorFormatado . "\n";
    }
}

function totalVendas(array $pedidos)
{
    $total = 0.0;

    foreach ($pedidos as $pedido) {
        $total += $pedido->getPrato()->getValor();
    }

    echo "Total de vendas: R\$ " . number_format($total, 2, ',', '.') . "\n";
}

do {
    echo "\n===== MENU =====\n";
    echo "1 - Cadastrar\n";
    echo "2 - Cancelar\n";
    echo "3 - Listar\n";
    echo "4 - Total de vendas\n";
    echo "0 - Sair\n";

    $opcao = lerLinha("Escolha uma opção: ");
    system("clear");

    switch ($opcao) {
        case "1":
            system("clear");
            cadastrarPedido($pedidos, $pratos);
            break;
        case "2":
            system("clear");
            cancelarPedido($pedidos);
            break;
        case "3":
            system("clear");
            listarPedidos($pedidos);
            break;
        case "4":
            system("clear");
            totalVendas($pedidos);
            break;
        case "0":
            echo "Encerrando o programa...\n";
            break;
        default:
            echo "Opção inválida.\n";
    }
} while ($opcao !== "0");