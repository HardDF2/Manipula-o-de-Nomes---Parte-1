

<?php

$nome = readline("Informe seu nome: ");

$nomeSemEspaco = str_replace(" ", "", $nome);
print("O nome possui "  . mb_strlen($nome) . " caracteres\n\n");

print("Minúsculo: " . strtolower($nome) . "\n\n");

$NomeExplodido = explode(" ", $nome);

print_r($NomeExplodido); 
