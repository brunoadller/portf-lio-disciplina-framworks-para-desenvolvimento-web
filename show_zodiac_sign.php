<?php include('layouts/header.php')?>
<?php 
    $data_nascimento = $_POST['data_nascimento'];
    $signos = simplexml_load_file("signos.xml");
   
    if ($data_nascimento) {
    // Recebe o valor do formulário
    $data_nascimento = $_POST['data_nascimento'];

    // Carrega o XML
    $signos = simplexml_load_file("signos.xml");

    // Converte a data recebida para um objeto DateTime (sem o ano)
    $dataNascimento = DateTime::createFromFormat('Y-m-d', $data_nascimento);

    // Converte para formato dia/mês (sem ano)
    $diaMesNascimento = $dataNascimento->format('d/m');

    $signoEncontrado = null;

    // Percorre todos os signos do XML
    foreach ($signos->signo as $signo) {
        list($diaInicio, $mesInicio) = explode('/', (string)$signo->dataInicio);
        list($diaFim, $mesFim) = explode('/', (string)$signo->dataFim);

        $inicio = DateTime::createFromFormat('d/m', "$diaInicio/$mesInicio");
        $fim = DateTime::createFromFormat('d/m', "$diaFim/$mesFim");

        $dataComparada = DateTime::createFromFormat('d/m', $diaMesNascimento);

        // Caso normal (signos no mesmo ano)
        if ($inicio <= $fim) {
            if ($dataComparada >= $inicio && $dataComparada <= $fim) {
                $signoEncontrado = $signo;
                break;
            }
        } 
        // Caso do signo que cruza o ano (ex: Capricórnio: 22/12 a 19/01)
        else {
            if ($dataComparada >= $inicio || $dataComparada <= $fim) {
                $signoEncontrado = $signo;
                break;
            }
        }
    }

    // Exibe o resultado
    if ($signoEncontrado) {
        echo "<h2 class='text-center text-primary mb-3'>{$signoEncontrado->signoNome}</h2>";
        echo "<p class='text-center'>{$signoEncontrado->descricao}</p>";
        echo '<a href="index.php" class="btn btn-secondary mt-3">⬅ Voltar à página inicial</a>';

    } else {
        echo "<p class='text-center text-danger'>Não foi possível determinar o signo.</p>";
        echo '<a href="index.php" class="btn btn-secondary mt-3">⬅ Voltar à página inicial</a>';


    }
}
?>