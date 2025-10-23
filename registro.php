<?php
require_once 'conexao.php';
require_once 'funcoes.php';
$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    if (cadastrarUsuario($nome, $email, $senha, $conn)) {
        $mensagem = 'Cadastro realizado! Você já pode fazer login.';
    } else {
        $mensagem = 'Erro ao cadastrar (e-mail pode já estar em uso).';
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Registrar - CRUDPHP_Senac</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <header class="topo"> Agência de Veículos Senac</header>
    <main class="container">
        <div class="card form-card">
            <h2>Registrar Usuário</h2>
            <?php if($mensagem): ?><p class="aviso"><?php echo htmlspecialchars($mensagem); ?></p><?php endif; ?>
            <form method="POST">
                <label>Nome</label>
                <input type="text" name="nome" required>
                <label>Email</label>
                <input type="email" name="email" required>
                <label>Senha</label>
                <input type="password" name="senha" required>
                <button type="submit">Cadastrar</button>
            </form>
            <p>Já tem conta? <a href="index.php">Entrar</a></p>
        </div>
    </main>
</body>
</html>
