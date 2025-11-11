<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sistema de tema com cookie - deve vir ANTES de qualquer output
if (isset($_GET['tema'])) {
    $tema = $_GET['tema'];
    setcookie('tema', $tema, time() + (86400 * 365), "/"); // 1 ano de duração
    $_COOKIE['tema'] = $tema; // Atualiza imediatamente
    
    // Redireciona para a mesma página sem o parâmetro tema
    header("Location: " . str_replace(['?tema=claro', '?tema=escuro'], '', $_SERVER['REQUEST_URI']));
    exit;
} else {
    $tema = $_COOKIE['tema'] ?? 'claro';
}

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Grupo IV System</title>
    <style>
        body { background:#f5f5f5; font-family:'Segoe UI',Arial,sans-serif; margin:0; }
        header { display:flex; justify-content:space-between; align-items:center; padding:15px 30px; background:#0074D9; color:white; box-shadow:0 4px 6px rgba(0,0,0,0.2); position:sticky; top:0; z-index:10; }
        header h1 { margin:0; font-size:1.8em; }
        header .user-info { text-align:right; font-size:0.95em; }
        header .user-info a { color:white; text-decoration:underline; display:block; margin-top:5px; }
        .container { max-width:900px; background:#fff; margin:40px auto; padding:25px; border-radius:12px; box-shadow:0 6px 12px rgba(0,0,0,0.25),0 10px 25px rgba(0,0,0,0.2); }
        input, select, button { padding:10px; margin-top:6px; border-radius:6px; border:1px solid #ccc; width:100%; box-sizing:border-box; }
        button { background:#0074D9; color:white; cursor:pointer; border:none; transition: all 0.2s ease; box-shadow:0 4px 6px rgba(0,0,0,0.2); }
        button:hover { transform:translateY(-2px); box-shadow:0 8px 12px rgba(0,0,0,0.25); }
        table { width:100%; border-collapse:collapse; margin-top:15px; }
        th, td { border:1px solid #aaa; padding:8px; text-align:left; }
        tr:nth-child(even) { background:#f9f9f9; }
        .erro { color:red; font-weight:bold; }
        .sucesso { color:green; font-weight:bold; }
        .shadow-box { background:#f0f8ff; padding:20px; border-radius:12px; box-shadow:0 4px 8px rgba(0,0,0,0.2),0 6px 20px rgba(0,0,0,0.19); margin-bottom:20px; }
        .top-links { margin-top:10px; text-align:center; }
        .top-links a { margin:0 10px; text-decoration:none; color:#0074D9; font-weight:bold; }
        
        /* Estilos para o tema escuro */
        body.tema-escuro { background:#1a1a1a; color:#fff; }
        body.tema-escuro .container { background:#2d2d2d; color:#fff; }
        body.tema-escuro .shadow-box { background:#1e3a5f; color:#fff; }
        body.tema-escuro table { background:#2d2d2d; }
        body.tema-escuro th { background:#0056b3; color:white; }
        body.tema-escuro td { background:#3d3d3d; color:white; border-color:#555; }
        body.tema-escuro tr:nth-child(even) { background:#3d3d3d; }
        body.tema-escuro tr:nth-child(odd) { background:#2d2d2d; }
        body.tema-escuro .erro { color:#ff6b6b; }
        body.tema-escuro .sucesso { color:#51cf66; }
        body.tema-escuro .top-links a { color:#66aaff; }
        
        /* Seletor de tema */
        .tema-selector { 
            text-align: center; 
            margin: 10px 0; 
            padding: 10px; 
            background: #f0f0f0; 
        }
        body.tema-escuro .tema-selector { 
            background: #2d2d2d; 
            color: white;
        }
        .tema-selector a { 
            margin: 0 10px; 
            padding: 5px 15px; 
            background: #0074D9; 
            color: white; 
            text-decoration: none; 
            border-radius: 4px;
            display: inline-block;
        }
        .tema-selector a.tema-escuro-btn { 
            background: #333; 
        }
        .tema-selector a:hover { 
            opacity: 0.9; 
        }
    </style>
    <script>
        // Bloqueia acesso via botão "forward" após logout
        window.addEventListener("pageshow", function (event) {
            if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
                if (!localStorage.getItem("sessaoAtiva")) {
                    window.location.href = "login.php";
                }
            }
        });

        // Função para mudar tema sem recarregar a página
        function mudarTema(tema) {
            document.cookie = "tema=" + tema + "; path=/; max-age=" + (60*60*24*365);
            document.body.className = 'tema-' + tema;
            
            // Atualiza os botões ativos
            document.querySelectorAll('.tema-selector a').forEach(btn => {
                btn.style.opacity = '1';
            });
            event.target.style.opacity = '0.7';
        }
    </script>
</head>
<body class="tema-<?= $tema ?>">
<header>
    <div><h1>Sistema de vendas de laptops</h1></div>
    <div class="user-info">
        <?php if(isset($_SESSION['user'])): ?>
            <span>👤 <?= htmlspecialchars($_SESSION['user']) ?></span>
            <a href="logout.php">Terminar Sessão</a>
            <script>localStorage.setItem("sessaoAtiva", "1");</script>
        <?php else: ?>
            <span>Visitante</span>
            <script>localStorage.removeItem("sessaoAtiva");</script>
        <?php endif; ?>
    </div>
</header>

<!-- Seletor de Tema -->
<div class="tema-selector">
    <strong>Escolher Tema:</strong>
    <a href="javascript:void(0)" onclick="mudarTema('claro')" <?= $tema == 'claro' ? 'style="opacity:0.7"' : '' ?>>🌞 Claro</a>
    <a href="javascript:void(0)" onclick="mudarTema('escuro')" class="tema-escuro-btn" <?= $tema == 'escuro' ? 'style="opacity:0.7"' : '' ?>>🌙 Escuro</a>
</div>