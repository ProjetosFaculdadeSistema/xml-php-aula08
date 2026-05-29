<?php
$xml = simplexml_load_file("cardapio.xml");

foreach ($xml->item as $item) {
    echo "Codigo: " . $item->codigo . "<br>";
    echo "Nome: " . $item->nome . "<br>";
    echo "Descricao: " . $item->descricao . "<br>";
    echo "Valor: R$" . $item->valor . "<br>";
    echo "<hr>";
}
?>