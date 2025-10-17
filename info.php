<?php
$signos = simplexml_load_file("signos.xml");

foreach ($signos->signo as $signo) {
    echo "Signo: " . $signo->signoNome . "<br>";
    echo "Data início: " . $signo->dataInicio . "<br>";
    echo "Data fim: " . $signo->dataFim . "<br>";
    echo "Descrição: " . $signo->descricao . "<hr>";
}
?>
