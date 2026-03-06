<?php
session_start();

// Defina suas credenciais aqui
$usuario_correto = "aline"; 
$senha_correta = "aline123"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_digitado = $_POST['usuario'];
    $senha_digitada = $_POST['senha'];

    // Verifica se ambos estão corretos
    if ($usuario_digitado === $usuario_correto && $senha_digitada === $senha_correta) {
        $_SESSION['logado'] = true;
        $_SESSION['nome_usuario'] = $usuario_digitado;
        header("Location: admin.php");
        exit();
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login Administrativo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-center text-[#b89166]">Acesso Restrito</h2>
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Usuário:</label>
                <input type="text" name="usuario" required class="w-full p-2 border rounded focus:outline-none focus:border-[#b89166]">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Senha:</label>
                <input type="password" name="senha" required class="w-full p-2 border rounded focus:outline-none focus:border-[#b89166]">
            </div>
            <button type="submit" class="w-full bg-[#b89166] text-white py-2 rounded font-bold hover:bg-[#a37f58] transition">Entrar</button>
        </form>
        <?php if(isset($erro)) echo "<p class='text-red-500 mt-4 text-sm text-center'>$erro</p>"; ?>
    </div>
</body>
</html>