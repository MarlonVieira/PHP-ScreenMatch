<?php

echo "Bem-vindo(a) ao screen-match!\n";

$nomeFime = "Top gun - Maverick\n";
$anoLancamento = 2022;
$genero = "Ação";
$duracao = 130;
$notaDoFilme = (8.9 + 6 + 5 + 4.5)/4;
$planoPrime = True;
$incluidoNoPlano = $planoPrime && $anoLancamento < 2023;

echo $nomeFime;
echo $notaDoFilme . "\n";
echo $incluidoNoPlano;