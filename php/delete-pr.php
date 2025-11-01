<?php
session_start();
include_once("config.php");

if (isset($_SESSION['user']) && isset($_POST['id'])) {
    $idUsuario = $_SESSION['user'];
    $idProduto = $_POST['id'];

    try {
        $pdo = db_connect();

        $sql = "DELETE FROM produtos WHERE codigo = ? AND codUsuario = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idProduto, $idUsuario]);
    } catch (PDOException $e) {
    }

    header("Location: ../pages/register-pr.php");
    exit;

} else {
    header("Location: ../pages/register-pr.php");
    exit;
}
