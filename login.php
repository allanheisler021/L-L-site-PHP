<?php
// VERIFICAÇÃO ANTES DE TUDO
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$erro = '';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $lembrar = isset($_POST['lembrar']);

    if(file_exists('users.txt')){
        $linhas = file('users.txt');
        $encontrado = false;
        foreach($linhas as $linha){
            [$nome,$e,$idade,$genero,$hash]=explode(';',trim($linha));
            if($e==$email && password_verify($senha,$hash)){
                $_SESSION['user']=$nome;
                $encontrado = true;
                if($lembrar) setcookie('email',$email,time()+3600*24*30);
                else setcookie('email','',time()-3600);
                header('Location: index.php'); 
                exit;
            }
        }
        if(!$encontrado) $erro = "Email ou senha incorretos.";
    } else $erro = "Não há utilizadores registados.";
}

// SÓ DEPOIS INCLUI O HEADER
require 'header.php';
?>

<div class="container">
    <div class="shadow-box">
        <h2>Login</h2>
        <?php if(!empty($erro)) echo "<p class='erro'>$erro</p>"; ?>
        <form method="post">
            <label>Email:</label>
            <input type="email" name="email" value="<?= $_COOKIE['email']??'' ?>" required>

            <label>Senha:</label>
            <input type="password" name="senha" required>

            <label><input type="checkbox" name="lembrar" <?= isset($_COOKIE['email'])?'checked':'' ?>> Lembrar-me</label>

            <br><br>
            <button type="submit">Entrar</button>
            <br>
             <button type="button" onclick="window.location.href='registar.php'">Cadastrar</button>

           
        </form>
    </div>
</div>

<?php require 'footer.php'; ?>