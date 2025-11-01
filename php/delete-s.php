<?php
session_start();
include_once("config.php");

if (isset($_SESSION['user']) && isset($_POST['id'])) {
    $idUsuario = $_SESSION['user'];
    $idServico = $_POST['id'];

    try {
        $pdo = db_connect();

        $sql = "DELETE FROM servicos WHERE codigo = ? AND codUsuario = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idServico, $idUsuario]);
    } catch (PDOException $e) {
    }

    header("Location: ../pages/register-s.php");
    exit;

} else {
    header("Location: ../pages/register-s.php");
    exit;
}
