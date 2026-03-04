<?php

echo "Informe seu nome de usuário\n";
$usuário = fgets (STDIN);

echo "Faça uma breve descrição sobre si mesmo\n";
$descrição = fgets (STDIN);

echo "Cadastro finalizado!
      Username: $usuário
      Descrição: $descrição";
