<?php

$nome = readline("Digite seu nome completo: ");

$nomeSemEspacos = str_replace(" ", "", $nome);

echo "Quantidade de caracteres: " . mb_strlen($nomeSemEspacos);

?>
