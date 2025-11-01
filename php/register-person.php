<?php
session_start();

include_once("config.php");
include("../lang/lang.php");

$lng = getIdioma(); 

if (!empty($_SESSION['user'])) {

    $id = $_SESSION['user'];

    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];
    $email = $_POST['email'];

    try {
        $pdo = db_connect();

        $sql = "INSERT INTO pessoa (nome, cpf, email, codUsuario) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $cpf, $email, $id]);

        $_SESSION['mensagem_key'] = 'cadastro_realizado';
        header("Location: ../pages/register-p.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['mensagem_key'] = 'register_erro';
        header("Location: ../pages/register-p.php");
        exit;
    }

} 

else
{
    $_SESSION['mensagem_key'] = 'precisa_login';
    header("Location: ../pages/register-p.php");
    exit;
}
?>
