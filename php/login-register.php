<?php

session_start();
include_once("config.php");
include("../lang/lang.php");

$type = $_POST['type'];


function login() {

    $lng = getIdioma();

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $pdo = db_connect();
    $sql = "SELECT * FROM usuario WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['senha_hash'])) {
        $_SESSION['user'] = $usuario['codigo'];
        $sql = "UPDATE usuario SET estado = 'Ativo' WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        
        header("Location: ../index.php");
    } else {
                $_SESSION['mensagem_key'] = 'login_erro';
        header("Location: ../pages/login.php");
    }
    exit;
}

function register() {

    $lng = getIdioma();

    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $pdo = db_connect();
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO usuario (nome, cpf, email, senha_hash, estado) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $cpf, $email, $senhaHash, 'Ativo']);

        $ultimoID = $pdo->lastInsertId();
        $_SESSION['user'] = $ultimoID;

        header("Location: ../index.php");

    } catch (PDOException $e) {
        $_SESSION['mensagem_key'] = 'register_erro';
        header("Location: ../pages/login.php");
    }

    exit;
}

if ($type === 'login') {
    login();
} else {
    register();
}
?>
