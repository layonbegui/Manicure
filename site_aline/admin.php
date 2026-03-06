<?php

session_start();

// Se não estiver logado, manda de volta para o login
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit();
}

// ... resto do seu código de conexão e HTML que já está lá ...
// Conexão com o banco de dados
$host = "sql112.infinityfree.com";
$usuario = "if0_40953614";
$senha = "TtJvlbESiGt";
$banco = "if0_40953614_agendamentos";

$conn = new mysqli($host, $usuario, $senha, $banco);

// Verifica a conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Busca os contatos no banco
$sql = "SELECT * FROM contatos ORDER BY data_envio DESC";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Administrativo | Aline Raquel Marins</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<div class="max-w-5xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Agendamentos Recebidos</h1>
        <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">Sair do Painel</a>
    </div>
<body class="bg-gray-100 p-8">
    <div class="max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold mb-8 text-center text-gray-800">Agendamentos Recebidos</h1>
        
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-[#b89166] text-white">
                    <tr>
                        <th class="p-4">Nome</th>
                        <th class="p-4">Telefone</th>
                        <th class="p-4">Serviço</th>
                        <th class="p-4">Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado->num_rows > 0): ?>
                        <?php while($row = $resultado->fetch_assoc()): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-4"><?php echo $row['nome']; ?></td>
                                <td class="p-4"><?php echo $row['telefone']; ?></td>
                                <td class="p-4"><?php echo $row['servico']; ?></td>
                                <td class="p-4"><?php echo date('d/m/Y H:i', strtotime($row['data_envio'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="p-4 text-center text-gray-500">Nenhum agendamento encontrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-6 text-center">
            <a href="index.php" class="text-[#b89166] hover:underline font-semibold">← Voltar para o Site</a>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>