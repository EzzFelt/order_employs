<?php
session_start();
include_once("config.php");

if (isset($_SESSION['user']) && isset($_POST['id'])) {
    $idUsuario = $_SESSION['user'];
    $idPessoa = $_POST['id'];

    try {
        $pdo = db_connect();

        $sql = "DELETE FROM pessoa WHERE codigo = ? AND codUsuario = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idPessoa, $idUsuario]);
    } catch (PDOException $e) {
    }

    header("Location: ../pages/register-p.php");
    exit;

} else {
    header("Location: ../pages/register-p.php");
    exit;
}
