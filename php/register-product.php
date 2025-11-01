<?php
session_start();

include_once("config.php");
include("../lang/lang.php");

if (isset($_SESSION['user'])) {

    $id = $_SESSION['user'];
    $lng = getIdioma();

    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $estoque = $_POST['estoque'];

    try {
        $pdo = db_connect();

        $sql = "INSERT INTO produtos (nome, preco, qtdEstoque, codUsuario) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $preco, $estoque, $id]);

        $_SESSION['mensagem_key'] = 'cadastro_realizado';
        header("Location: ../pages/register-pr.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['mensagem_key'] = 'register_erro';
        header("Location: ../pages/register-pr.php");
        exit;
    }

} else {
    $_SESSION['mensagem_key'] = 'precisa_login';
    header("Location: ../pages/register-pr.php");
    exit;
}
