<?php

include_once("../php/config.php");
include("../lang/lang.php");
include_once "navbar.php"; 

$pdo = db_connect();
$lng = getIdioma();

if (!isset($_SESSION['user'])) {
    $_SESSION['mensagem_key'] = 'precisa_login';
    header("Location: ../pages/register-p.php");
    exit;
}

$idUsuario = $_SESSION['user'];
$pessoa = ['codigo' => '', 'nome' => '', 'email' => '', 'cpf' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idPessoa = $_POST['id'] ?? null;
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $cpf = $_POST['cpf'] ?? '';

    try {
        $sql = "UPDATE pessoa SET nome = ?, cpf = ?, email = ? WHERE codigo = ? AND codUsuario = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $cpf, $email, $idPessoa, $idUsuario]);

        header("Location: ../pages/register-p.php");
        exit;

    } catch (PDOException $e) {
        header("Location: ../pages/register-p.php");
        exit;
    }
}

if (isset($_GET['id'])) {
    $idPessoa = $_GET['id'];

    try {
        $sql = "SELECT * FROM pessoa WHERE codigo = ? AND codUsuario = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idPessoa, $idUsuario]);
        $pessoa = $stmt->fetch(PDO::FETCH_ASSOC);



    } catch (PDOException $e) {
        header("Location: ../pages/register-p.php");
        exit;
    }
} else if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/register-p.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="../css/register.css" />
    <title><?= htmlspecialchars($lng['editar']) ?></title>
</head>
<body>
    <section class="register-search">
        <h1 class="register-type"><?= htmlspecialchars($lng['editar']) ?></h1>
        <div class="form-part">
            <form action="edit-p.php" method="post">
                <input type="hidden" name="id" value="<?= htmlspecialchars($pessoa['codigo']) ?>" />
                <input type="text" name="nome" value="<?= htmlspecialchars($pessoa['nome']) ?>" required />
                <input type="text" name="cpf" value="<?= htmlspecialchars($pessoa['cpf']) ?>" required />
                <input type="text" name="email" value="<?= htmlspecialchars($pessoa['email']) ?>" required />
                <button type="submit"><?= htmlspecialchars($lng['atualizar']) ?></button>
            </form>
        </div>
    </section>
</body>
</html>
