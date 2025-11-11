<?php
session_start();
session_unset();
session_destroy();

// Impede cache
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Logout</title>
    <script>
        // Remove flag da sessão no browser
        localStorage.removeItem("sessaoAtiva");
    </script>
</head>
<body>
    <div style="text-align:center; margin-top:50px;">
        <h2>✅ Sessão terminada com sucesso!</h2>
        <p><a href="index.php">Voltar à página inicial</a></p>
    </div>
</body>
</html>
