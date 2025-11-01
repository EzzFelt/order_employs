<?php

include_once("config.php");

session_start();

$pdo = db_connect(); 

$sql = "UPDATE usuario SET estado = 'Inativo' WHERE codigo = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user']]);

$_SESSION['user'] = NULL;

header('Location: ../index.php');
exit;

?>
