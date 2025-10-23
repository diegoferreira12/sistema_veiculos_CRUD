<?php
require_once 'conexao.php'; // Importando o arquivo de conexão com o banco de dados

function cadastrarUsuario($nome,$email,$senha,$conn){
    //cria hash segura usando o algoritimo padrão (bcrypt)
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    // preparando a consulta SQL para evitar SQL injection
    
    $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
    // Associando os valores das variáveis da consulta SQL 
    // "SSS" significa que será enviada 3 parametros do tipo String
    $stmt->bind_param("SSS", $nome, $email, $senhaHash);
    // Excutando a consulta SQL

    return $stmt->execute();
}

function fazerLogin($email,$senha,$conn){
    // preparando a consulta SQL para evitar SQL injection
    $stmt = $conn->prepare("SELECT id, nome, email, senha FROM usuarios WHERE email = ?");
    // Associando os valores das variáveis da consulta SQL 
    // "S" significa que será enviado 1 parametro do tipo String
    $stmt->bind_param("S", $email);
    // Excutando a consulta SQL
    $stmt->execute();
    // Obtendo o resultado da consulta SQL
    $result = $stmt->get_result(); // pega o resultado da consulta SQL 
    $usuario = $result->fetch_aassoc(); // transforma o resultado em um array associativo

// Verificando se o usuário existe e se a senha está correta
    
if($usuario && password_verify($senha,$usuario['senha'])){
    // Criando variáveis de sessão para manter o usuário logado 

    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];
    return true; // login bem-sucedido 
}
return false; // falha no login

}
// funções de veículos 

function cadastrarveiculo($usuario_id,$marca, $modelo, $ano,$imagemFile,$conn) {
    // verifica se o aqrquivo de imagem foi enviado coretamente
 if(!isset($imagemFile) || $imagemFile['error'] !== UPLOAD_ERR_OK) {
    return false; // erro no upload da imagem
 }
 // Tipos de arquivos de imagem permitidos 
 
 $allowed = ['imagem/jpeg','image/png','imagem/gif','image/webp'];
 if(!in_array($imagemFile['type'],$allowed)) {
    return false;
 }
 
$pasta = "upload/";//pasta vai armazenar as imagens

 //criando a pasta caso ainda não exista (0755 - Permissão segura)
if(!is_dir($pasta)) mkdir($pasta, 0755, true);

//extraindo a extensão do arquivo

$ext = pathinfo($imagemFile['name'], PATHINFO_EXTENSION);

// gerando um único nome para a imagem gerando timestamp e bytes aleatórios 

$nomeImagem = time() . '_'. bin2hex(random_bytes(6)) . '.' . $ext;
$caminho = $pasta . $nomeImagem;

//move arquivo enviado para a pasta 
if(move_uploaded_file($imagemFile['tmp_name'],$caminho)){
    //prepara e executa a consulta SQL para inserir os dados do veículo
    $stmt = $conn->prepare("INSERT INTO veiculos (usuario_id, marca, modelo, ano, imagem) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $usuario_id, $marca, $modelo, $ano, $nomeImagem);
    return $stmt->execute();

}
return false; // se o upload da imagem falhar
}
//função para Listar todos os veiculos de um usuario 

function listarVeiculos($usuario_id, $conn) {
    $stmt = $conn->prepare("SELECT * FROM veiculos WHERE usuario_id = ? ORDER BY criado_em DESC");
    $stmt->bind_parm("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);

}

// FUNÇÃO para buscar o veículo específico
function buscarVeiculo($id,$usuario_id,$conn) {
    $stmt = $conn->prepare("SELECT * FROM veiculos WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii",$id,$usuario_id);
    $stmt->execute();
    $res = $stmt->get_result();

    return $res->fetch_assoc();


}

// função de editar o veículo 

function editarVeiculo($id,$usuario_id,$marca,$modelo,$ano,$imagemFile,$conn){

    $nomeImagem = $veiculo['imagem'];


if($imagemFile && $imagemFile['error'] === UPLOAD_ERR_OK) {
    // Tipos de arquivos de imagem permitidos 
    $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
     if(in_array($imagemFile['type'],$allowed)){
        return false;
     }
$pasta = "uploads/";
$ext = pathinfo($imagemFile['nome'], PATHINFO_EXTENSION);
$novoNome = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
$caminho = $pasta . $novoNome;

if(move_uploaded_file($imagemFile['tmp_name'], $caminho)){
    // excluindo a imagem antiga se existir
    if(!empty($nomeImagem) && file_exists($pasta . $nomeImagem)){
        @unlink($pasta.$nomeImagem);
    }
    $nomeImagem = $novoNome;
}
}
$stmt = $conn->prepare("UPDATE veiculos SET marca = ?, modelo = ?, ano = ?, imagem = ? WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ssssii", $marca, $modelo, $ano, $nomeImagem, $id, $usuario_id);
return $stmt->execute();
}
// função para excluir o veículo
function removerVeiculo($id, $usuario_id, $conn) {
    $veiculo = buscarVeiculo($id, $usuario_id, $conn);
    if(!$veiculo) return false;

    if(!empty($veiculo['imagem']) && file_exists("uploads/" . $veiculo['imagem'])) {
        @unlink("uploads/" . $veiculo['imagem']);
    
}
$stmt = $conn->prepare("DELETE FROM veiculos WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $id, $usuario_id);
$stmt->execute();
}
?>