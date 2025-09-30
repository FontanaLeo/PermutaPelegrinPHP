<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nomes = $_POST['nome'];
    $datas = $_POST['cidade'];
    $estado = $_POST['estado'];
    $nascimento = $_POST['nascimento'];
    $idade = $_POST['idade'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];
    $formacao = $_POST['formacao'];
    $instituicao = $_POST['instituicao'];

    $nomeArquivo = fopen('cadastros.txt',"a");
    $conteudo = "Nome: $nomes\nCidade: $datas\nEstado: $estado\nData de Nascimento: $nascimento\nIdade: $idade\nE-mail: $email\nTelefone: $telefone\nEndereço: $endereco\nCurso: $formacao\nInstituição: $instituicao\n------------------------\n";
    fwrite($nomeArquivo, $conteudo);
    fclose($nomeArquivo);
    header ("Location: PaginaPri.php");
    exit();
}
?>