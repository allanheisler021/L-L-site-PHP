<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}


require 'header.php';
$email_cookie = $_COOKIE['email'] ?? '';
?>

<div class="container">
    <div class="shadow-box">
        <?php if(isset($_SESSION['user'])): ?>
            <h2>Bem-vindo, <?= htmlspecialchars($_SESSION['user']) ?>!</h2>
            <p>Clique no link para mais informacoes de utilizadores:</p>
            <div class="top-links">
                <a href="users.php">Ver Utilizadores</a> 
                <b></b> 
                <a href="laptops.php">Ver lista de laptops</a>  
            </div>
        <?php else: ?>
            <h2>Bem-vindo ao Sistema</h2>
            <p>Por favor, faça login ou cadastre-se para continuar.</p>

            <div class="top-links">
                <a href="login.php">Login</a> | <a href="registar.php">Cadastro</a>
            </div>

            <form method="post" action="login.php" style="margin-top:20px;">
                <label>Email:</label>
                <input type="email" name="email" value="<?= htmlspecialchars($email_cookie) ?>" required>

                <label>Senha:</label>
                <input type="password" name="senha" required>

                <label><input type="checkbox" name="lembrar" <?= $email_cookie ? 'checked' : '' ?>> Lembrar-me</label>

                <br><br>
                <button type="submit">Entrar</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php
require 'footer.php';
?>