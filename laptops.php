<?php
require 'header.php';

// Verificar se o utilizador está logado
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Caminho do ficheiro de dados
$file = 'laptops.txt';

// Carregar lista de laptops (se existir)
$laptops = [];
if (file_exists($file)) {
    $linhas = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($linhas as $linha) {
        [$marca, $modelo, $preco] = explode(';', $linha);
        $laptops[] = ['marca' => $marca, 'modelo' => $modelo, 'preco' => (float)$preco];
    }
}


usort($laptops, fn($a, $b) => $b['preco'] <=> $a['preco']);

// Calcular o mais caro e o mais barato
$maisCaro = $laptops ? max(array_column($laptops, 'preco')) : 0;
$maisBarato = $laptops ? min(array_column($laptops, 'preco')) : 0;
?>

<div class="container">
    <div class="shadow-box">
        <h2>Lista de Laptops</h2>

        <?php if (!$laptops): ?>
            <p>Nenhum laptop registado ainda.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Preço (MZN)</th>
                </tr>
                <?php foreach ($laptops as $lap): ?>
                    <tr 
                        <?php if ($lap['preco'] == $maisCaro): ?> style="background:#d4edda;font-weight:bold"<?php endif; ?>
                        <?php if ($lap['preco'] == $maisBarato): ?> style="background:#f8d7da;font-weight:bold"<?php endif; ?>
                    >
                        <td><?= htmlspecialchars($lap['marca']) ?></td>
                        <td><?= htmlspecialchars($lap['modelo']) ?></td>
                        <td><?= number_format($lap['preco'], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <p style="margin-top:20px;">
                 <strong>Mais caro:</strong> <?= number_format($maisCaro, 2, ',', '.') ?> MZN <br>
                 <strong>Mais barato:</strong> <?= number_format($maisBarato, 2, ',', '.') ?> MZN
            </p>
        <?php endif; ?>

        <br>
        <button type="button" onclick="window.location.href='index.php'">Voltar ao Início</button>
    </div>
</div>

<?php require 'footer.php'; ?>
