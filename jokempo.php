<?php
// Configurações do Jogo (Dados centralizados)
$opcoes = ["Pedra" => "✊", "Papel" => "✋", "Tesoura" => "✌️"];
$venceDe = ["Pedra" => "Tesoura", "Papel" => "Pedra", "Tesoura" => "Papel"];

$jogador = $_POST["jogada"] ?? null;
$cpu = null;
$status = ""; // empate, vitoria, derrota

if ($jogador) {
    $cpu = array_rand($opcoes); // Sorteia uma chave do array (Pedra, Papel ou Tesoura)

    if ($jogador == $cpu) {
        $status = "empate";
        $msg = "🤝 Empate!";
    } elseif ($venceDe[$jogador] == $cpu) {
        $status = "vitoria";
        $msg = "🎉 Você venceu!";
    } else {
        $status = "derrota";
        $msg = "😢 Você perdeu!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Jokempô PHP</title>
    <style>
        :root { --azul: #2a5298; --bg: linear-gradient(135deg, #1e3c72, #2a5298); }
        body { font-family: sans-serif; background: var(--bg); min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; margin: 0; color: #333; }
        h1 { color: white; margin-bottom: 20px; }
        
        .caixa { background: white; border-radius: 15px; padding: 30px; width: 90%; max-width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); text-align: center; }
        
        /* Botões */
        .opcoes { display: flex; justify-content: space-between; margin-top: 20px; }
        .btn-jogada { background: #f8f9fa; border: 2px solid #ddd; border-radius: 12px; padding: 15px; cursor: pointer; transition: 0.3s; flex: 1; margin: 0 5px; }
        .btn-jogada:hover { border-color: var(--azul); transform: translateY(-3px); background: #eef2f7; }
        .btn-jogada span { display: block; font-size: 35px; }
        
        /* Resultado */
        .versus { display: flex; justify-content: space-around; align-items: center; margin: 25px 0; }
        .item { background: #f1f1f1; padding: 15px; border-radius: 10px; min-width: 80px; }
        .emoji-grande { font-size: 50px; display: block; animation: zoom 0.4s ease; }
        @keyframes zoom { from { transform: scale(0.5); } to { transform: scale(1); } }

        .res-box { padding: 15px; border-radius: 8px; font-weight: bold; font-size: 1.2rem; }
        .vitoria { background: #d4edda; color: #155724; }
        .derrota { background: #f8d7da; color: #721c24; }
        .empate { background: #fff3cd; color: #856404; }

        .btn-voltar { display: inline-block; margin-top: 20px; color: var(--azul); text-decoration: none; font-weight: bold; border: 1px solid var(--azul); padding: 8px 20px; border-radius: 5px; }
        .btn-voltar:hover { background: var(--azul); color: white; }
    </style>
</head>
<body>

    <h1>✊✋✌️ Jokempô</h1>

    <div class="caixa">
        <?php if (!$jogador): ?>
            <p>Faça sua escolha:</p>
            <form method="POST" class="opcoes">
                <?php foreach ($opcoes as $nome => $emoji): ?>
                    <button type="submit" name="jogada" value="<?= $nome ?>" class="btn-jogada">
                        <span><?= $emoji ?></span>
                        <small><?= $nome ?></small>
                    </button>
                <?php endforeach; ?>
            </form>
        <?php else: ?>
            <div class="versus">
                <div class="item">
                    <span class="emoji-grande"><?= $opcoes[$jogador] ?></span>
                    <strong>Você</strong>
                </div>
                <div style="font-weight: bold; color: #999;">VS</div>
                <div class="item">
                    <span class="emoji-grande"><?= $opcoes[$cpu] ?></span>
                    <strong>CPU</strong>
                </div>
            </div>

            <div class="res-box <?= $status ?>">
                <?= $msg ?>
            </div>

            <a href="" class="btn-voltar">🔄 Jogar Novamente</a>
        <?php endif; ?>
    </div>

</body>
</html>