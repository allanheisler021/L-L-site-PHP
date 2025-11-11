<?php
require 'header.php';

$erros = [];
$sucesso = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $senha = $_POST['senha'] ?? "";
    $confirmar = $_POST['confirmar'] ?? "";
    $idade = $_POST['idade'] ?? "";
    $genero = $_POST['genero'] ?? "";

    if ($nome === "" || strlen($nome) < 3) $erros[] = "O nome deve ter pelo menos 3 caracteres.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = "Email inválido.";
    if (strlen($senha) < 6) $erros[] = "Senha deve ter pelo menos 6 caracteres.";
    if ($senha !== $confirmar) $erros[] = "Senhas não coincidem.";
    if (!is_numeric($idade) || $idade<12 || $idade>120) $erros[] = "Idade entre 12 e 120.";
    if (!in_array($genero, ['Masculino','Feminino','Outro'])) $erros[] = "Género inválido.";

    if (empty($erros)) {
        $linha = "$nome;$email;$idade;$genero;" . password_hash($senha,PASSWORD_DEFAULT) . "\n";
        file_put_contents('users.txt',$linha,FILE_APPEND);
        $sucesso = "✅ Utilizador cadastrado com sucesso!";
    }
}
?>

<div class="container">
    <div class="shadow-box">
        <h2>Cadastro de Utilizador</h2>
        <?php if($erros){ echo "<div class='erro'><ul>"; foreach($erros as $e) echo "<li>$e</li>"; echo "</ul></div>"; } ?>
        <?php if($sucesso) echo "<p class='sucesso'>$sucesso</p>"; ?>
        <form method="post">
            <label>Nome:</label>
            <input type="text" name="nome" value="<?= htmlspecialchars($_POST['nome']??'') ?>" required>

            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email']??'') ?>" required>

            <label>Idade:</label>
            <input type="number" name="idade" min="12" max="120" value="<?= htmlspecialchars($_POST['idade']??'') ?>" required>

            <label>Género:</label>
            <select name="genero" required>
                <option value="">Selecione...</option>
                <option value="Masculino" <?= (($_POST['genero']??'')=='Masculino')?'selected':'' ?>>Masculino</option>
                <option value="Feminino" <?= (($_POST['genero']??'')=='Feminino')?'selected':'' ?>>Feminino</option>
                <option value="Outro" <?= (($_POST['genero']??'')=='Outro')?'selected':'' ?>>Outro</option>
            </select>

            <label>Senha:</label>
            <input type="password" name="senha" required>

            <label>Confirmar Senha:</label>
            <input type="password" name="confirmar" required>

            <br><br>
            <button type="submit">Cadastrar</button>
            <button type="button" onclick="window.location.href='index.php'" style="background:#555; margin-left:10px;">Voltar</button>
        </form>
    </div>
</div>

<?php require 'footer.php'; ?>
