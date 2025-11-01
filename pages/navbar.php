<?php
$page = basename($_SERVER['PHP_SELF']);


if ($page != 'index.php') {
    

    include_once("../php/config.php");

    include_once("../lang/lang.php"); 

    $lng = getIdioma();

    session_start();
    $user = $_SESSION['user'] ?? null;

    $idioma = $_SESSION['idioma'] ?? 'pt'; 

    include_once("../lang/lang.php");


    $pdo = db_connect();
    $sql = "SELECT nome FROM usuario WHERE codigo = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    ?>
    <!DOCTYPE html>
    <html lang="PT-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/navbar.css">
    </head>
    <body>
   <nav>
            <div class="navbar">
                <div class="logo">
                    <h1>Order Employs</h1> 
                </div>

                <button id="hamburger-btn" onclick="toggleMobileMenu()">
                    <div class="hamburguer-style"></div>
                    <div class="hamburguer-style"></div>
                    <div class="hamburguer-style"></div>
                </button>

                <div class="nav-content">
                    <ul class="nav-content-style">
                        <li><a href="../index.php"><?= $lng['home'] ?></a></li>

                        <li class="dropdown">
                            <a href="#" class="dropbtn"><?= $lng['cadastro'] ?></a>
                            <div class="dropdown-content">
                                <a href="register-p.php"><?= $lng['pessoa'] ?></a>
                                <a href="register-pr.php"><?= $lng['produtos'] ?></a>
                                <a href="register-s.php"><?= $lng['servicos'] ?></a>
                            </div>
                        </li>

                        <li>
                            <?php if ($usuario): ?>
                                <a href="#"><?= 
                                     $nome = explode(" ", htmlspecialchars($usuario['nome']))[0];    
                                    $nome ?></a>
                            <?php else: ?>
                                <a href="login.php"><?= $lng['login'] ?></a>
                            <?php endif; ?>
                            <img class="perfil-icon" src="../images/perfil-icn.png" alt="perfil_icon">
                        </li>

                        <li class="settings-container">
                            <button class="settings-btn" onclick="toggleSettingsMenu()">
                                <img src="../images/settings-icn.png" alt="settings_icon" width="45">
                            </button>
                            <div class="settings-menu" id="settingsMenu">
                                <ul>
                                    <li><p><?= $lng['linguas'] ?></p>
                                        <a href="?idioma=pt"><?= $lng['portugues'] ?></a>
                                        <a href="?idioma=en"><?= $lng['ingles'] ?></a>
                                        <a href="?idioma=es"><?= $lng['espanhol'] ?></a>
                                    </li>
                                </ul>
                                <a href="../php/logout.php" class="logout"><?= $lng['sair'] ?></a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </body>
    </html>
    <?php
}

else{

    include_once("./lang/lang.php"); 

    $lng = getIdioma();

    include_once("./php/config.php");
    
    $user = $_SESSION['user'] ?? null;


    $idioma = $_SESSION['idioma'] ?? 'pt'; 

    include_once("./lang/lang.php");


    $pdo = db_connect();
    $sql = "SELECT nome FROM usuario WHERE codigo = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

?>    
    <!DOCTYPE html>
    <html lang="PT-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="./css/navbar.css">
    </head>
    <body>
        <nav>
            <div class="navbar">
                <div class="logo">
                    <h1>Order Employs</h1> 
                </div>

                <button id="hamburger-btn" onclick="toggleMobileMenu()">
                    <div class="hamburguer-style"></div>
                    <div class="hamburguer-style"></div>
                    <div class="hamburguer-style"></div>
                </button>

                <div class="nav-content">
                    <ul class="nav-content-style">
                        <li><a href="./index.php"><?= $lng['home'] ?></a></li>

                        <li class="dropdown">
                            <a href="#" class="dropbtn"><?= $lng['cadastro'] ?></a>
                            <div class="dropdown-content">
                                <a href="./pages/register-p.php"><?= $lng['pessoa'] ?></a>
                                <a href="./pages/register-pr.php"><?= $lng['produtos'] ?></a>
                                <a href="./pages/register-s.php"><?= $lng['servicos'] ?></a>
                            </div>
                        </li>

                        <li>
                            <?php if ($usuario): ?>
                                <a href="#"><?=
                                    $nome = explode(" ", htmlspecialchars($usuario['nome']))[0];
                                    $nome ?></a>
                            <?php else: ?>
                                <a href="./pages/login.php"><?= $lng['login'] ?></a>
                            <?php endif; ?>
                            <img class="perfil-icon" src="./images/perfil-icn.png" alt="perfil_icon">
                        </li>

                        <li class="settings-container">
                            <button class="settings-btn" onclick="toggleSettingsMenu()">
                                <img src="./images/settings-icn.png" alt="settings_icon" width="45">
                            </button>
                            <div class="settings-menu" id="settingsMenu">
                                <ul>
                                    <li><p><?= $lng['linguas'] ?></p>
                                        <a href="?idioma=pt"><?= $lng['portugues'] ?></a>
                                        <a href="?idioma=en"><?= $lng['ingles'] ?></a>
                                        <a href="?idioma=es"><?= $lng['espanhol'] ?></a>
                                    </li>
                                </ul>
                                <a href="./php/logout.php" class="logout"><?= $lng['sair'] ?></a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </body>
    </html>
<?php    
}
?>

<script>
    function toggleSettingsMenu() {
        const menu = document.getElementById("settingsMenu");
        menu.style.display = (menu.style.display === "block") ? "none" : "block";
    }

    window.addEventListener("click", function(event) {
        const menu = document.getElementById("settingsMenu");
        const button = document.querySelector(".settings-btn");
        if (!menu.contains(event.target) && !button.contains(event.target)) {
            menu.style.display = "none";
        }
    });

    function toggleMobileMenu() {
        const menu = document.querySelector('.nav-content');
        const hamburgerBtn = document.getElementById('hamburger-btn');

        hamburgerBtn.classList.toggle('active');
        menu.classList.toggle('show');
    }
</script>