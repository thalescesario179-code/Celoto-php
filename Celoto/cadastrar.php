<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nome = $_POST["nome"];
    $sobrenome = $_POST["sobrenome"];
    $sexo = $_POST["sexo"];
    $ano_matricula = $_POST["ano_matricula"];
    $curso = $_POST["curso"];

    $servidor = "localhost";
    $usuario = "root";
    $senha = "";
    $banco = "mini-nsa";

    $conexao = new mysqli($servidor, $usuario, $senha, $banco);

    if ($conexao->connect_error) {
        die("Conexão falhou: " . $conexao->connect_error);
    }

    $sql = "INSERT INTO alunos (nome, sobrenome, sexo, ano_matricula, curso) VALUES ( '$nome', '$sobrenome', '$sexo', '$ano_matricula', '$curso')";

    if ($conexao->query($sql) === TRUE) {
        echo "Cadastro realizado com sucesso!";
    } else {
        echo "Erro ao cadastrar: " . $conexao->error;
    }

    $conexao->close();
}
?>