
<?php

session_start();

require_once 'conexao.php';


require_once 'funcoes.php';


$erro = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'login') {
   
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if (fazerLogin($email, $senha, $conn)) {
      
        header('Location: listar.php');
        exit; 
    } else {
       
        $erro = 'E-mail ou senha incorretos.';
    }
}
?>

<!doctype html>
<html lang="pt-BR">
<head>

    <meta charset="utf-8"> 
    <meta name="viewport" content="width=device-width,initial-scale=1"> 
    <title>CRUDPHP_Senac - Login</title> 
    <link rel="stylesheet" href="css/estilo.css"> 
</head>

<body>
 
    <header class="topo"> Agência de Veículos Senac</header>


    <main class="container">


        <div class="card form-card">
            <h2>Entrar</h2>

            <?php if($erro): ?>
                <p class="aviso"><?php echo htmlspecialchars($erro); ?></p>
            <?php endif; ?>

            <form method="POST">
         
                <input type="hidden" name="acao" value="login">

            
                <label>Email</label>
                <input type="email" name="email" required>

 
                <label>Senha</label>
                <input type="password" name="senha" required>

                <button type="submit">Entrar</button>
            </form>

    
            <p>Não tem conta? <a href="registro.php">Cadastre-se</a></p>
        </div>
    </main>
</body>
</html>
