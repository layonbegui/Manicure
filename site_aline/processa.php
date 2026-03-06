<?php
$host = "sql112.infinityfree.com"; 
$usuario = "if0_40953614"; 
$senha = "TtJvlbESiGt"; // Senha do seu painel conforme a imagem
$banco = "if0_40953614_agendamentos";

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $conn->real_escape_string($_POST['nome']);
    $telefone = $conn->real_escape_string($_POST['telefone']);
    $servico = $conn->real_escape_string($_POST['servico']);

    $sql = "INSERT INTO agendamentos (nome, telefone, servico) VALUES ('$nome', '$telefone', '$servico')";

    if ($conn->query($sql) === TRUE) {
        $mensagem = "Olá Aline! Sou $nome e quero agendar: $servico.";
        $url_whatsapp = "https://wa.me/5544999350767?text=" . urlencode($mensagem);
        header("Location: $url_whatsapp");
        exit();
    } else {
        echo "Erro: " . $conn->error;
    }
}
$conn->close();
?>