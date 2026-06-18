<?php
// ===========================================
// ATIVIDADE 1 - GERADOR DE RIFAS (CORRIGIDO)
// ===========================================

$post = $_POST;
$bilhetes = [];
$imagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $qtd = (int)($post["quantidade"] ?? 0);
    
    if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] === 0) {
        $diretorio = "uploads/";
        
        // CRIA A PASTA SE ELA NÃO EXISTIR (Resolve o seu erro)
        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0777, true);
        }

        $imagem = $_FILES["imagem"]["name"];
        move_uploaded_file($_FILES["imagem"]["tmp_name"], $diretorio . $imagem);
    }

    // Gera números formatados
    if ($qtd > 0) {
        $bilhetes = array_map(fn($n) => str_pad($n, 3, "0", STR_PAD_LEFT), range(1, $qtd));
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerador de Rifas</title>
    <style>
        :root { --primaria: #28a745; --destaque: #d35400; --cinza: #f2f2f2; }
        body { font-family: sans-serif; background: var(--cinza); padding: 20px; color: #333; }
        h1, h2 { text-align: center; }

        .formulario { background: #fff; max-width: 500px; margin: 0 auto 40px; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px #0002; }
        .formulario label { display: block; margin-top: 12px; font-weight: bold; }
        .formulario input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        
        .btn { width: 100%; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; margin-top: 20px; }
        .btn-gerar { background: var(--primaria); color: #fff; }

        .container { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
        .bilhete { width: 300px; border: 2px dashed #444; border-radius: 10px; background: #fff; padding: 15px; position: relative; }
        .bilhete h3 { margin: 0; color: var(--destaque); }
        .bilhete img { width: 100%; height: 120px; object-fit: cover; border-radius: 5px; margin: 10px 0; }
        .bilhete .n { position: absolute; top: 10px; right: 10px; background: var(--destaque); color: #fff; padding: 4px 8px; border-radius: 4px; font-weight: bold; }

        .btn-print { display: block; margin: 30px auto; background: #007bff; color: #fff; width: 200px; }
        @media print { .formulario, .btn-print { display: none; } }
    </style>
</head>
<body>

    <h1>🎟️ Gerador de Rifas</h1>

    <form class="formulario" method="POST" enctype="multipart/form-data">
        <label>Título da Rifa:</label>
        <input type="text" name="titulo" required>
        <label>Prêmio:</label>
        <input type="text" name="premio" required>
        <label>Valor (R$):</label>
        <input type="text" name="valor" required>
        <label>Data:</label>
        <input type="date" name="data_sorteio" required>
        <label>Quantidade (50-500):</label>
        <input type="number" name="quantidade" min="50" max="500" value="50" required>
        <label>Imagem:</label>
        <input type="file" name="imagem">
        <button type="submit" class="btn btn-gerar">Gerar Bilhetes</button>
    </form>

    <?php if ($bilhetes): ?>
        <div class="container">
            <?php foreach ($bilhetes as $n): ?>
                <div class="bilhete">
                    <span class="n">Nº <?= $n ?></span>
                    <h3><?= htmlspecialchars($post['titulo']) ?></h3>
                    <?php if ($imagem): ?> <img src="uploads/<?= $imagem ?>"> <?php endif; ?>
                    <p><strong>Prêmio:</strong> <?= htmlspecialchars($post['premio']) ?></p>
                    <p><strong>Valor:</strong> R$ <?= htmlspecialchars($post['valor']) ?></p>
                    <p><strong>Sorteio:</strong> <?= date("d/m/Y", strtotime($post['data_sorteio'])) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="btn btn-print" onclick="window.print()">🖨️ Imprimir</button>
    <?php endif; ?>

</body>
</html>