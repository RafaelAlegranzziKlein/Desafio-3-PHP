<?php

$frutas = ["Maçã", "Banana", "Laranja"];
echo count($frutas)."<br>";
// Saída: 3

$lista = ["Arroz", "Feijão"];
array_push($lista, "Macarrão", "Óleo");
// $lista agora é: ["Arroz", "Feijão", "Macarrão", "Óleo"]
print_r($lista);

$lista = ["Arroz", "Feijão", "Macarrão"];
$ultimo_item = array_pop($lista);

echo $ultimo_item."<br>";
// Saída: Macarrão
// $lista agora é: ["Arroz", "Feijão"]

$lista = ["Arroz", "Feijão", "Macarrão"];
$primeiro_item = array_shift($lista);

echo $primeiro_item."<br>";
// Saída: Arroz
// $lista agora é: ["Feijão", "Macarrão"]

$config = [
    'usuario' => 'admin',
    'senha'   => '123'
];

if (array_key_exists('usuario', $config)) {
    echo "A chave 'usuario' existe."."<br>";
}
// Saída: A chave 'usuario' existe.

$permissoes = ['ler', 'escrever', 'executar'];

if (in_array('escrever', $permissoes)) {
    echo "O usuário pode escrever."."<br>";
}
// Saída: O usuário pode escrever.

$array1 = ["a", "b"];
$array2 = ["c", "d"];
$resultado = array_merge($array1, $array2);
// $resultado é: ["a", "b", "c", "d"]
print_r($resultado);

$capitais = [
    'Brasil'  => 'Brasília',
    'Portugal' => 'Lisboa'
];
$paises = array_keys($capitais);
// $paises é: ["Brasil", "Portugal"]
print_r($paises);

$capitais = [
    'Brasil'  => 'Brasília',
    'Portugal' => 'Lisboa'
];
$cidades = array_values($capitais);
// $cidades é: ["Brasília", "Lisboa"]
print_r($cidades);


?>