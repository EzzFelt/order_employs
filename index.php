<?php
    session_start();
    include_once("./pages/navbar.php");
?>
<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="./css/index.css">
</head>
<body>
    <section class="hero">
        <div class="hero-text">
            <div class="frase-container">
                <h2><?= $lng['frase_dia'] ?></h2>
                <p id="frase"><?= $lng['carregando'] ?></p>
                <button id="novaFrase"><?= $lng['nova_frase'] ?></button>
            </div>
            <div class="text-part">
                <h2 class="hero-title"><?= $lng['bem_vindo'] ?></h2>
                <p class="hero-p">
                    <?= $lng['descricao_home'] ?>
                </p>
                <a class="hero-btn" href="./pages/login.php"><?= $lng['comece_agora'] ?></a>
                
                <!-- Nova seção de versículo -->
                <button id="btnVersiculo" class="hero-btn" style="margin-top: 15px; background-color: #rgba(255, 255, 255, 0.2);">
                    <?= $lng['carregar_versiculo'] ?? 'Carregar Versículo' ?>
                </button>
                <div id="versiculoContainer" style="margin-top: 20px; padding: 15px; background: rgba(255,255,255,0.1); border-radius: 8px; display: none;">
                    <p id="versiculoTexto" style="font-style: italic; margin: 0;"></p>
                </div>
            </div>
        </div>
    </section>

    <script src="./js/translateAdvice.js"></script>
    <script src="./js/versiculo.js"></script>
    <script>
        const currentLang = "<?= isset($_SESSION['idioma']) ? $_SESSION['idioma'] : 'pt'; ?>";

        // Carrega o advice inicial
        getAdviceAndTranslate(currentLang);

        // Botão para nova frase (advice)
        document.getElementById("novaFrase").addEventListener("click", function() {
            getAdviceAndTranslate(currentLang);
        });

        // Botão para carregar versículo
        document.getElementById("btnVersiculo").addEventListener("click", function() {
            carregarVersiculo();
        });
    </script>
</body>
</html>