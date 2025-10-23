<?php

require_once 'conexao.php';
require_once 'funcoes.php';
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php'); exit;
}
$mensagem = '';
$id = intval($_GET['id'] ?? 0);
$veiculo = buscarVeiculo($id, $_SESSION['usuario_id'], $conn);
if (!$veiculo) {
    header('Location: listar.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $marca = $_POST['marca'] ?? '';
    $modelo = $_POST['modelo'] ?? '';
    $ano = intval($_POST['ano'] ?? 0);
    if (editarVeiculo($id, $_SESSION['usuario_id'], $marca, $modelo, $ano, $_FILES['imagem'] ?? null, $conn)) {
        $mensagem = 'Veículo atualizado com sucesso!';
        $veiculo = buscarVeiculo($id, $_SESSION['usuario_id'], $conn);
    } else {
        $mensagem = 'Erro ao atualizar veículo.';
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Editar Veículo - CRUDPHP_Senac</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <header class="topo"> Agência de Veículos Senac</header>
    <main class="container">
        <div class="card form-card">
            <h2>Editar Veículo</h2>
            <?php if($mensagem): ?><p class="aviso"><?php echo htmlspecialchars($mensagem); ?></p><?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <label>Marca</label>
                <input type="text" name="marca" value="<?php echo htmlspecialchars($veiculo['marca']); ?>" required>
                <label>Modelo</label>
                <input type="text" name="modelo" value="<?php echo htmlspecialchars($veiculo['modelo']); ?>" required>
                <label>Ano</label>
                <input type="number" name="ano" value="<?php echo htmlspecialchars($veiculo['ano']); ?>" required min="1900" max="2100">
                <label>Imagem (deixe em branco para manter)</label>
                <input type="file" name="imagem" accept="image/*">
                <button type="submit">Salvar</button>
            </form>
            <p><a href="listar.php">Voltar à lista</a></p>
        </div>
    </main>
</body>
</html>
