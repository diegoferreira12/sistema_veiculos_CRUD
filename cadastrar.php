<?php

require_once 'conexao.php';


require_once 'funcoes.php';


session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php'); 
    exit; 
}

$mensagem = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {  // Metodo POST metodo mais seguro para armazenar as informações fornecidas pelo usuario 
    
    $marca = $_POST['marca'] ?? '';           
    $modelo = $_POST['modelo'] ?? '';         
    $ano = intval($_POST['ano'] ?? 0);        

    
    if (cadastrarVeiculo($_SESSION['usuario_id'], $marca, $modelo, $ano, $_FILES['imagem'] ?? null, $conn)) {

        $mensagem = 'Veículo cadastrado com sucesso!';
    } else {
      
        $mensagem = 'Erro ao cadastrar veículo. Verifique a imagem (jpg, png, gif, webp).';
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>

    <meta charset="utf-8"> 
    <meta name="viewport" content="width=device-width,initial-scale=1"> 
    <title>Cadastrar Veículo - CRUDPHP_Senac</title> 
    <link rel="stylesheet" href="css/estilo.css"> 
</head>

<body>
   
    <header class="topo"> Agência de Veículos Senac</header>


    <main class="container">
     
        <div class="card form-card">
            <h2>Cadastrar Veículo</h2>

     
            <?php if($mensagem): ?>
                <p class="aviso"><?php echo htmlspecialchars($mensagem); ?></p>
            <?php endif; ?>

       
            <form method="POST" enctype="multipart/form-data">
               

                <label>Marca</label>
                <input type="text" name="marca" required> 

                <label>Modelo</label>
                <input type="text" name="modelo" required> 

                <label>Ano</label>
           
                <input type="number" name="ano" required min="1900" max="2100">

                <label>Imagem do veículo</label>
             
                <input type="file" name="imagem" accept="image/*" required>


                <button type="submit">Cadastrar</button>
            </form>


            <p>
                <a href="listar.php">Voltar à lista</a> • 
                <a href="logout.php">Sair</a>
            </p>
        </div>
    </main>
</body>
</html>
