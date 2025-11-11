<?php
// VERIFICAÇÃO ANTES DE TUDO
if(!isset($_SESSION['user'])){
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if(!isset($_SESSION['user'])){
        header('Location:index.php'); 
        exit;
    }
}

// SÓ DEPOIS INCLUI O HEADER
require 'header.php';
?>

<div class="container">
    <div class="shadow-box">
        <h2>Lista de Utilizadores</h2>
        <?php
        if(file_exists('users.txt')){
            $linhas = file('users.txt');
            if(count($linhas)>0){
                echo "<table><tr><th>Nome</th><th>Email</th><th>Idade</th><th>Género</th></tr>";
                foreach($linhas as $linha){
                    [$nome,$email,$idade,$genero]=explode(';',trim($linha));
                    echo "<tr><td>$nome</td><td>$email</td><td>$idade</td><td>$genero</td></tr>";
                }
                echo "</table>";
            } else echo "<p>Nenhum utilizador registado.</p>";
        }
        ?>

        <br>
        <button type="button" onclick="window.location.href='index.php'" style="background:#555;">Voltar para a página inicial</button>
        <br>
        <button type="button" onclick="window.location.href='logout.php'" style="background:#777;">Sair</button>
    </div>
</div>

<?php require 'footer.php'; ?>