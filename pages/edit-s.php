<?php

include_once("../php/config.php");
include("../lang/lang.php");
include_once "navbar.php"; 

$pdo = db_connect();
$lng = getIdioma();

if (!isset($_SESSION['user'])) {
    $_SESSION['mensagem_key'] = 'precisa_login';
    header("Location: ../pages/register-s.php");
    exit;
}

$idUsuario = $_SESSION['user'];
$servico = ['codigo' => '', 'nome' => '', 'preco' => '', 'descricao' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idServico = $_POST['id'] ?? null;
    $nome = $_POST['nome'] ?? '';
    $preco = $_POST['preco'] ?? '';
    $descricao = $_POST['descricao'] ?? '';

    try {
        $sql = "UPDATE servicos SET nome = ?, preco = ?, descricao = ? WHERE codigo = ? AND codUsuario = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $preco, $descricao, $idServico, $idUsuario]);

        header("Location: ../pages/register-s.php");
        exit;

    } catch (PDOException $e) {
        header("Location: ../pages/register-s.php");
        exit;
    }
}


if (isset($_GET['id'])) {
    $idServico = $_GET['id'];

    try {
        $sql = "SELECT * FROM servicos WHERE codigo = ? AND codUsuario = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idServico, $idUsuario]);
        $servico = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$servico) {
            header("Location: ../pages/register-s.php");
            exit;
        }

    } catch (PDOException $e) {
        header("Location: ../pages/register-s.php");
        exit;
    }
} else if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/register-s.php");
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
            <form action="edit-s.php" method="post">
                <input type="hidden" name="id" value="<?= htmlspecialchars($servico['codigo']) ?>" />
                <input type="text" name="nome" value="<?= htmlspecialchars($servico['nome']) ?>" required />
                <input type="number" step="0.01" name="preco" value="<?= htmlspecialchars($servico['preco']) ?>" required />
                <textarea name="descricao" required><?= htmlspecialchars($servico['descricao']) ?></textarea>
                <button type="submit"><?= htmlspecialchars($lng['atualizar']) ?></button>
            </form>
        </div>
    </section>
</body>
</html>
