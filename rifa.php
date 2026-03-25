<?php
$gerou = false;
$titulo = "";
$premio = "";
$valor = "";
$quantidade = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = htmlspecialchars($_POST['titulo']);
    $premio = htmlspecialchars($_POST['premio']);
    $valor = htmlspecialchars($_POST['valor']);
    $quantidade = intval($_POST['quantidade']);
    $gerou = true;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Gerador de Rifas</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Georgia', serif;
            background: #1a1a2e;
            color: #eee;
            min-height: 100vh;
            padding: 40px 20px;
        }

        h1 {
            text-align: center;
            font-size: 2rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #f0c040;
            margin-bottom: 30px;
        }

        form {
            background: #16213e;
            border: 1px solid #f0c04044;
            border-radius: 10px;
            max-width: 480px;
            margin: 0 auto 40px;
            padding: 30px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        label {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #f0c040;
        }

        input {
            padding: 10px 12px;
            border-radius: 6px;
            border: 1px solid #f0c04055;
            background: #0f3460;
            color: #fff;
            font-size: 1rem;
            width: 100%;
        }

        input:focus {
            outline: none;
            border-color: #f0c040;
        }

        button[type="submit"] {
            margin-top: 8px;
            padding: 12px;
            background: #f0c040;
            color: #1a1a2e;
            font-weight: bold;
            font-size: 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: background 0.2s;
        }

        button[type="submit"]:hover {
            background: #ffd966;
        }

        .bilhetes-header {
            text-align: center;
            margin-bottom: 24px;
        }

        .bilhetes-header h2 {
            font-size: 1.6rem;
            color: #f0c040;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .bilhetes-header p {
            color: #aaa;
            margin-top: 4px;
            font-size: 0.95rem;
        }

        .bilhetes-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
            max-width: 900px;
            margin: 0 auto 30px;
        }

        .bilhete {
            background: #16213e;
            border: 2px dashed #f0c040;
            border-radius: 8px;
            width: 150px;
            padding: 12px 10px;
            text-align: center;
            position: relative;
        }

        .bilhete .numero {
            font-size: 1.6rem;
            font-weight: bold;
            color: #f0c040;
            letter-spacing: 2px;
        }

        .bilhete .nome-campanha {
            font-size: 0.65rem;
            text-transform: uppercase;
            color: #aaa;
            margin-top: 4px;
            letter-spacing: 1px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .bilhete .valor-bilhete {
            font-size: 0.75rem;
            color: #f0c040;
            margin-top: 6px;
        }

        .bilhete .linha {
            border-top: 1px dashed #f0c04055;
            margin: 8px 0;
        }

        .bilhete .premio-bilhete {
            font-size: 0.65rem;
            color: #ccc;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn-imprimir {
            display: block;
            margin: 0 auto 40px;
            padding: 14px 40px;
            background: transparent;
            color: #f0c040;
            border: 2px solid #f0c040;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-imprimir:hover {
            background: #f0c040;
            color: #1a1a2e;
        }

        @media print {
            body {
                background: #fff;
                color: #000;
                padding: 10px;
            }

            form,
            .btn-imprimir,
            h1 {
                display: none;
            }

            .bilhete {
                border-color: #000;
                color: #000;
            }

            .bilhete .numero,
            .bilhete .valor-bilhete {
                color: #000;
            }

            .bilhetes-header h2 {
                color: #000;
            }
        }
    </style>
</head>

<body>

    <h1>🎟 Gerador de Rifas</h1>

    <form method="POST">
        <label>Título da Campanha</label>
        <input type="text" name="titulo" placeholder="Ex: Rifa Beneficente 2024" required value="<?= $titulo ?>">

        <label>Prêmio(s)</label>
        <input type="text" name="premio" placeholder="Ex: TV 50', Notebook..." required value="<?= $premio ?>">

        <label>Valor do Bilhete (R$)</label>
        <input type="text" name="valor" placeholder="Ex: 10,00" required value="<?= $valor ?>">

        <label>Quantidade de Bilhetes</label>
        <input type="number" name="quantidade" placeholder="Ex: 100" min="1" max="999" required value="<?= $quantidade ?: '' ?>">

        <button type="submit">Gerar Bilhetes</button>
    </form>

    <?php if ($gerou && $quantidade > 0): ?>
        <div class="bilhetes-header">
            <h2><?= $titulo ?></h2>
            <p>Prêmio: <?= $premio ?> &nbsp;|&nbsp; Valor: R$ <?= $valor ?> &nbsp;|&nbsp; <?= $quantidade ?> bilhetes</p>
        </div>

        <div class="bilhetes-grid">
            <?php for ($i = 1; $i <= $quantidade; $i++): ?>
                <div class="bilhete">
                    <div class="nome-campanha"><?= $titulo ?></div>
                    <div class="linha"></div>
                    <div class="numero"><?= str_pad($i, 3, "0", STR_PAD_LEFT) ?></div>
                    <div class="linha"></div>
                    <div class="premio-bilhete">🏆 <?= $premio ?></div>
                    <div class="valor-bilhete">R$ <?= $valor ?></div>
                </div>
            <?php endfor; ?>
        </div>

        <button class="btn-imprimir" onclick="window.print()">🖨 Imprimir Bilhetes</button>
    <?php endif; ?>

</body>

</html>