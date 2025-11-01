<?php
include_once "navbar.php";

if (isset($_SESSION['mensagem_key'])) {
    echo "<div style='padding: 10px; background-color: #536756; margin-bottom: 10px; text-align: center; color: white;'>";
    echo htmlspecialchars($lng[$_SESSION['mensagem_key']] ?? 'Mensagem não encontrada');
    echo "</div>";
    unset($_SESSION['mensagem_key']);
}

try {
    $pdo = db_connect();

    $id = $_SESSION['user'];

    $sql = "SELECT codigo, nome, preco, descricao FROM servicos WHERE codUsuario = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    $servicos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $servicos = [];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="../css/register.css" />
    <title><?= htmlspecialchars($lng['registers_title']) ?></title>
</head>
<body>
    <section class="register-search">
        <h1 class="register-type"><?= htmlspecialchars($lng['services_register']) ?></h1>
        <div class="form-part">
            <form action="../php/register-services.php" method="post">
                <input type="text" name="nome" placeholder="<?= htmlspecialchars($lng['name']) ?>" required />
                <input type="number" step="0.01" name="preco" placeholder="<?= htmlspecialchars($lng['price']) ?>" required />
                <textarea name="descricao" placeholder="<?= htmlspecialchars($lng['description']) ?>" required></textarea>
                <button type="submit"><?= htmlspecialchars($lng['send']) ?></button>
            </form>
        </div>
        <div class="divider"></div>
        <div class="search-part">
            <input
                class="search"
                type="text"
                placeholder="<?= htmlspecialchars($lng['search_name']) ?>"
                autocomplete="off"
            />
            <table class="results" id="results-table">
                <thead>
                    <tr>
                        <th><?= htmlspecialchars($lng['name']) ?></th>
                        <th><?= htmlspecialchars($lng['price']) ?></th>
                        <th><?= htmlspecialchars($lng['description']) ?></th>
                        <th><?= htmlspecialchars($lng['acao']) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($servicos) === 0): ?>
                        <tr id="no-results-row">
                            <td colspan="4" style="text-align:center;"><?= htmlspecialchars($lng['no_results']) ?></td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($servicos as $servico): ?>
                            <tr>
                                <td><?= htmlspecialchars($servico['nome']) ?></td>
                                <td><?= number_format($servico['preco'], 2, ',', '.') ?></td>
                                <td><?= nl2br(htmlspecialchars($servico['descricao'])) ?></td>
                                <td style="text-align: center;">
                                    <a href="edit-s.php?id=<?= $servico['codigo'] ?>" class="btn-edit">
                                        <img src="../images/edit-icn.png" alt="edit_icon">
                                    </a>
                                    <form action="../php/delete-s.php" method="POST" style="display:inline;" onsubmit="return confirm('<?= htmlspecialchars($lng['confirmar']) ?>');">
                                        <input type="hidden" name="id" value="<?= $servico['codigo'] ?>">
                                        <button type="submit" class="btn-delete"><img src="../images/delete-icn.png" alt="delete_icon"></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <script>
        const searchInput = document.querySelector('.search');

        searchInput.addEventListener('input', function () {
            const filtro = this.value.toLowerCase();
            const tabela = document.getElementById('results-table');
            const linhas = tabela.querySelectorAll('tbody tr:not(#no-results-row)');
            let achou = false;

            linhas.forEach(linha => {
                const textoLinha = linha.textContent.toLowerCase();
                if (textoLinha.includes(filtro)) {
                    linha.style.display = '';
                    achou = true;
                } else {
                    linha.style.display = 'none';
                }
            });

            let mensagemLinha = document.getElementById('no-results-row');

            if (!achou) {
                if (!mensagemLinha) {
                    mensagemLinha = document.createElement('tr');
                    mensagemLinha.id = 'no-results-row';
                    mensagemLinha.innerHTML = `<td colspan="4" style="text-align:center;"><?= htmlspecialchars($lng['no_results']) ?></td>`;
                    tabela.querySelector('tbody').appendChild(mensagemLinha);
                }
            } else if (mensagemLinha) {
                mensagemLinha.remove();
            }
        });

        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
