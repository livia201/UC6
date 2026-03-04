<?php

echo "Qual é eu nome? \n";
$usuario = fgets(STDIN);

echo "Olá" . $usuario . ", tudo bem?";

echo  "Em qual UC você está? Me responda apenas com números";

$uc = fgets(STDIN);

echo "certo, então você está na UC" . $uc . PHP_EOL;