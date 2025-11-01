<?php

include_once("../php/config.php");
include("../lang/lang.php");
include_once "navbar.php"; 

$pdo = db_connect();
$lng = getIdioma();

if (!isset($_SESSION['user'])) {
    $_SESSION['mensagem_key'] = 'precisa_login';
    header("Location: ../pages/register-pr.php");
    exit;
}

$idUsuario = $_SESSION['user'];
$produto = ['codigo' => '', 'nome' => '', 'preco' => '', 'qtdEstoque' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idProduto = $_POST['id'] ?? null;
    $nome = $_POST['nome'] ?? '';
    $preco = $_POST['preco'] ?? '';
    $estoque = $_POST['estoque'] ?? '';

    try {
        $sql = "UPDATE produtos SET nome = ?, preco = ?, qtdEstoque = ? WHERE codigo = ? AND codUsuario = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $preco, $estoque, $idProduto, $idUsuario]);

        header("Location: ../pages/register-pr.php");
        exit;

    } catch (PDOException $e) {
        header("Location: ../pages/register-pr.php");
        exit;
    }
}

if (isset($_GET['id'])) {
    $idProduto = $_GET['id'];

    try {
        $sql = "SELECT * FROM produtos WHERE codigo = ? AND codUsuario = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idProduto, $idUsuario]);
        $produto = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$produto) {
            header("Location: ../pages/register-pr.php");
            exit;
        }

    } catch (PDOException $e) {
        header("Location: ../pages/register-pr.php");
        exit;
    }
} else if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/register-pr.php");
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
            <form action="edit-pr.php" method="post">
                <input type="hidden" name="id" value="<?= htmlspecialchars($produto['codigo']) ?>" />
                <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required />
                <input type="number" step="0.01" name="preco" value="<?= htmlspecialchars($produto['preco']) ?>" required />
                <input type="number" step="0.01" name="estoque" value="<?= htmlspecialchars($produto['qtdEstoque']) ?>" required />
                <button type="submit"><?= htmlspecialchars($lng['atualizar']) ?></button>
            </form>
        </div>
    </section>
</body>
</html>
