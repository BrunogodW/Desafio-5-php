<?php
$opcoes = [1 => 'Pedra', 2 => 'Papel', 3 => 'Tesoura'];
$emojis = [1 => '🪨', 2 => '📄', 3 => '✂️'];
$gifs = [
    'Pedra'   => 'https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExNTd2d3FzNmVybzV5aWlhcnFhbTR5MDR1cjJvYXJleHhldzltbWwzdiZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/TejmLnMKgnmPInMQjV/giphy.gif',
    'Papel'   => 'https://media4.giphy.com/media/v1.Y2lkPTc5MGI3NjExY2M1cWRobnlwNDBlNWptYWRsM2ZvdXloZDBsZHk2bDUxczZzajIzdSZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/rcFs59ww1R7yeFszmo/giphy.gif',
    'Tesoura' => 'https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExbzNyY21vdml6aGdzb2lzZ3g3MHdqbWd1MzRoYzE4bjc3MXozd2RiciZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/98ZkINGNDjpbpkLzRx/giphy.gif',
];

$jogador = "";
$computador = "";
$resultado = "";
$classe = "";

function comparar($j, $c)
{
    if ($j === $c) return "empate";
    if (
        ($j === 'Pedra'   && $c === 'Tesoura') ||
        ($j === 'Papel'   && $c === 'Pedra')   ||
        ($j === 'Tesoura' && $c === 'Papel')
    ) return "vitoria";
    return "derrota";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['jogada'])) {
    $jogador    = $_POST['jogada'];
    $computador = $opcoes[rand(1, 3)];
    $res        = comparar($jogador, $computador);

    if ($res === 'vitoria') {
        $resultado = "🏆 Você venceu!";
        $classe = "vitoria";
    } elseif ($res === 'derrota') {
        $resultado = "💀 Você perdeu!";
        $classe = "derrota";
    } else {
        $resultado = "🤝 Empate!";
        $classe = "empate";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Jo-Ken-Pô</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Trebuchet MS', sans-serif;
            background: #0d0d0d;
            color: #eee;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
        }

        h1 {
            font-size: 2.2rem;
            text-transform: uppercase;
            letter-spacing: 4px;
            color: #e94560;
            margin-bottom: 8px;
        }

        .subtitulo {
            color: #666;
            font-size: 0.9rem;
            letter-spacing: 2px;
            margin-bottom: 40px;
        }

        .escolhas {
            display: flex;
            gap: 20px;
            margin-bottom: 40px;
            flex-wrap: wrap;
            justify-content: center;
        }

        form.escolha-form button {
            background: #1a1a1a;
            border: 2px solid #333;
            border-radius: 12px;
            color: #eee;
            font-size: 2.5rem;
            width: 110px;
            height: 110px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        form.escolha-form button span.label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
        }

        form.escolha-form button:hover {
            border-color: #e94560;
            background: #1e0a0e;
            transform: translateY(-4px);
        }

        .resultado-area {
            background: #111;
            border: 1px solid #222;
            border-radius: 16px;
            padding: 30px 40px;
            text-align: center;
            max-width: 500px;
            width: 100%;
            margin-bottom: 30px;
        }

        .versus {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .lado {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .lado img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #333;
        }

        .lado .nome {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
        }

        .lado .jogada {
            font-size: 1rem;
            font-weight: bold;
            color: #eee;
        }

        .vs-text {
            font-size: 1.5rem;
            color: #e94560;
            font-weight: bold;
        }

        .resultado-texto {
            font-size: 1.6rem;
            font-weight: bold;
            padding: 12px 24px;
            border-radius: 8px;
            display: inline-block;
            margin-top: 10px;
        }

        .vitoria .resultado-texto {
            background: #0a2e0a;
            color: #4cff4c;
        }

        .derrota .resultado-texto {
            background: #2e0a0a;
            color: #ff4c4c;
        }

        .empate .resultado-texto {
            background: #1a1a0a;
            color: #ffdd4c;
        }

        .btn-novo {
            margin-top: 20px;
            padding: 12px 36px;
            background: transparent;
            border: 2px solid #e94560;
            color: #e94560;
            border-radius: 6px;
            font-size: 0.9rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-novo:hover {
            background: #e94560;
            color: #fff;
        }
    </style>
</head>

<body>

    <h1>Jo-Ken-Pô</h1>
    <p class="subtitulo">Pedra · Papel · Tesoura</p>

    <?php if (!$jogador): ?>
        <div class="escolhas">
            <?php foreach ($opcoes as $id => $nome): ?>
                <form class="escolha-form" method="POST">
                    <input type="hidden" name="jogada" value="<?= $nome ?>">
                    <button type="submit">
                        <?= $emojis[$id] ?>
                        <span class="label"><?= $nome ?></span>
                    </button>
                </form>
            <?php endforeach; ?>
        </div>

    <?php else: ?>
        <div class="resultado-area <?= $classe ?>">
            <div class="versus">
                <div class="lado">
                    <span class="nome">Você</span>
                    <img src="<?= $gifs[$jogador] ?>" alt="<?= $jogador ?>">
                    <span class="jogada"><?= $emojis[array_search($jogador, $opcoes)] ?> <?= $jogador ?></span>
                </div>
                <div class="vs-text">VS</div>
                <div class="lado">
                    <span class="nome">Computador</span>
                    <img src="<?= $gifs[$computador] ?>" alt="<?= $computador ?>">
                    <span class="jogada"><?= $emojis[array_search($computador, $opcoes)] ?> <?= $computador ?></span>
                </div>
            </div>
            <div class="resultado-texto"><?= $resultado ?></div>
        </div>

        <a class="btn-novo" href="<?= $_SERVER['PHP_SELF'] ?>">Jogar Novamente</a>
    <?php endif; ?>

</body>

</html>