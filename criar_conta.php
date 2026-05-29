<?php
$agencia     = $_POST['agencia'];
$conta       = $_POST['conta'];
$nome        = $_POST['nome'];
$saldo       = $_POST['saldo'];
$movimentacao = $_POST['movimentacao'];

$xml = new SimpleXMLElement('<contas/>');

$conta_node = $xml->addChild('conta');
$conta_node->addChild('agencia', $agencia);
$conta_node->addChild('conta', $conta);
$conta_node->addChild('nome', $nome);
$conta_node->addChild('saldo', $saldo);
$conta_node->addChild('movimentacao', $movimentacao);

$xml->asXML('contas.xml');

echo "Arquivo XML criado com sucesso!";
?>