<?php

require_once("modelo/Cartas.php");

$carta = new Cartas();

do {
    echo "\n-----------MENU PRINCIPAL-----------\n";
    echo "1- Adivinhar \n";
    echo "0- Sair\n";

    $opcaoPrincipal = readline("Informe a opção: ");
    echo "\n";

    switch ($opcaoPrincipal) {
        case 1:
            system("clear");
            $cat = new Cartas();
            $cat->adivinhar($carta);

            break;

        case 0:
            system("clear");
            echo "Programa encerrado!\n";
            break;

        default:
            echo "Opção Inválida!\n";
            break;
    }
} while ($opcaoPrincipal != 0);
