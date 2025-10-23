<?php


require_once 'conexao.php';




function cadastrarUsuario($nome, $email, $senha, $conn) {

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);  // Criptografa a senha, utilizando o algoritmo BCRYPT 


    $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
    

    $stmt->bind_param("sss", $nome, $email, $senhaHash);
    

    return $stmt->execute();
}



function fazerLogin($email, $senha, $conn) {

    $stmt = $conn->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email); 
    $stmt->execute(); 
    $result = $stmt->get_result(); 
    $usuario = $result->fetch_assoc(); 

    if ($usuario && password_verify($senha, $usuario['senha'])) {    // password_verify utilizado para verificar a senha do usuário
    
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        return true; 
    }
    return false; 
}



function cadastrarVeiculo($usuario_id, $marca, $modelo, $ano, $imagemFile, $conn) {

    if (!isset($imagemFile) || $imagemFile['error'] !== UPLOAD_ERR_OK) {
        return false;
    }  


    $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
    if (!in_array($imagemFile['type'], $allowed)) {  // in_array($imagemFile['type'], ) aceita apenas tipos de imagem permitidos
        return false; 
    }


    $pasta = "uploads/";
 
    if (!is_dir($pasta)) mkdir($pasta, 0755, true);


    $ext = pathinfo($imagemFile['name'], PATHINFO_EXTENSION);
    

    $nomeImagem = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $caminho = $pasta . $nomeImagem;


    if (move_uploaded_file($imagemFile['tmp_name'], $caminho)) {

        $stmt = $conn->prepare("INSERT INTO veiculos (usuario_id, marca, modelo, ano, imagem) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issis", $usuario_id, $marca, $modelo, $ano, $nomeImagem);
        return $stmt->execute();
    }
    return false; 
}



function listarVeiculos($usuario_id, $conn) {

    $stmt = $conn->prepare("SELECT * FROM veiculos WHERE usuario_id = ? ORDER BY criado_em DESC");
    $stmt->bind_param("i", $usuario_id); 
    $stmt->execute();
    $result = $stmt->get_result();

    return $result->fetch_all(MYSQLI_ASSOC);
}



function buscarVeiculo($id, $usuario_id, $conn) {
    $stmt = $conn->prepare("SELECT * FROM veiculos WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $id, $usuario_id); 
    $stmt->execute();
    $res = $stmt->get_result();

    return $res->fetch_assoc();
}



function editarVeiculo($id, $usuario_id, $marca, $modelo, $ano, $imagemFile, $conn) {
    $veiculo = buscarVeiculo($id, $usuario_id, $conn);
    if (!$veiculo) return false; 

    $nomeImagem = $veiculo['imagem']; 


    if ($imagemFile && $imagemFile['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
        if (!in_array($imagemFile['type'], $allowed)) {
            return false;
        }

        $pasta = "uploads/";
        $ext = pathinfo($imagemFile['name'], PATHINFO_EXTENSION);
        $novoNome = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $caminho = $pasta . $novoNome;


        if (move_uploaded_file($imagemFile['tmp_name'], $caminho)) {
    
            if (!empty($nomeImagem) && file_exists($pasta.$nomeImagem)) {
                @unlink($pasta.$nomeImagem);
            }
      
            $nomeImagem = $novoNome;
        }
    }

    $stmt = $conn->prepare("UPDATE veiculos SET marca = ?, modelo = ?, ano = ?, imagem = ? WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ssisii", $marca, $modelo, $ano, $nomeImagem, $id, $usuario_id);
    return $stmt->execute();
}

function removerVeiculo($id, $usuario_id, $conn) {
 
    $veiculo = buscarVeiculo($id, $usuario_id, $conn);
    if (!$veiculo) return false; 


    if (!empty($veiculo['imagem']) && file_exists('uploads/'.$veiculo['imagem'])) {
        @unlink('uploads/'.$veiculo['imagem']);
    }


    $stmt = $conn->prepare("DELETE FROM veiculos WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $id, $usuario_id);
    return $stmt->execute(); 
}

?>
