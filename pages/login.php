<?php
include_once "navbar.php";

if (isset($_SESSION['mensagem_key'])) {
    echo "<div style='padding: 10px; background-color: #536756; margin-bottom: 10px; text-align: center; color: white;'>";
    echo htmlspecialchars($lng[$_SESSION['mensagem_key']] ?? 'Mensagem não encontrada');
    echo "</div>";
    unset($_SESSION['mensagem_key']);
}

?>

<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/login.css">
    <title><?= $lng['login_title'] ?></title>
</head>
<body>
    <section class="login-register">
        <div class="container" id="container">

            <div class="question" id="q1">
                <h1><p><?= $lng['no_account'] ?></p><?= $lng['account'] ?></h1>
                <button onclick="change()" class="btn-change"><?= $lng['signup'] ?></button>
            </div>
            <div class="form-part" id="f1">
                <h1><?= $lng['signin_title'] ?></h1>
                <form action="../php/login-register.php" method="post">
                    <input type="hidden" name="type" id="type" value="login">
                    <input type="email" id="email" name="email" placeholder="<?= $lng['email'] ?>" required>
                    <input type="password" id="senha" name="senha" placeholder="<?= $lng['password'] ?>" required>
                    <button class="btn-sbm" type="submit"><?= $lng['login_btn'] ?></button>

                </form>
            </div>

                    
            <div class="question hidden" id="q2">
                <h1><p><?= $lng['have_account'] ?></p><?= $lng['account'] ?></h1>
                <button onclick="change()" class="btn-change"><?= $lng['login_btn'] ?></button>
            </div>
            <div class="form-part hidden" id="f2" style="gap: 12px;">
                <h1 style="margin-top: 20px;"><?= $lng['signup_title'] ?></h1>
                <form action="../php/login-register.php" method="post">
                    <input type="hidden" name="type" id="type" value="register">
                    <input type="text" id="nome" name="nome" placeholder="<?= $lng['name'] ?>" required>
                    <input type="text" id="cpf" name="cpf" placeholder="<?= $lng['cpf'] ?>" required>
                    <input type="email" id="email" name="email" placeholder="<?= $lng['email'] ?>" required>
                    <input type="password" id="senha" name="senha" placeholder="<?= $lng['password'] ?>" required>
                    <button class="btn-sbm" type="submit"><?= $lng['send'] ?></button>
                </form>
        </div>
    </section>    
</body>
</html>

<script>

    const container = document.getElementById("container");
    const q1 = document.getElementById("q1");
    const q2 = document.getElementById("q2");
    const f1 = document.getElementById("f1");
    const f2 = document.getElementById("f2");

    function change(){
        container.classList.toggle("reverse");

        q1.classList.toggle("hidden");
        f1.classList.toggle("hidden");

        q2.classList.toggle("hidden");
        f2.classList.toggle("hidden");

    }

</script>