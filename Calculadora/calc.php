<?php
$resultado = "";
$expressao = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $expressao = $_POST['expressao'] ?? "";
    $erros = [];

    if (!preg_match('/^[0-9+\-*\/(). ]*$/', $expressao)) {
        $erros[] = "Expressão contém caracteres inválidos!";
    }
    if (preg_match('/[+\-*\/]{2,}/', $expressao)) {
        $erros[] = "Expressão contém sinais duplicados!";
    }
    $abertos = substr_count($expressao, "(");
    $fechados = substr_count($expressao, ")");
    if ($abertos !== $fechados) {
        $erros[] = "Parênteses não estão balanceados!";
    }

    if (empty($erros)) {
        try {
            $resultado = eval("return " . $expressao . ";");
        } catch (Throwable $e) {
            $erros[] = "Erro ao calcular expressão!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Calculadora PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f4f4f4;
        }
        .calc {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            width: 280px;
        }
        input[type=text] {
            width: 100%;
            height: 50px;
            text-align: right;
            font-size: 22px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding-right: 10px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }
        button {
            padding: 15px;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            background: #f0f0f0;
            transition: 0.2s;
        }
        button:hover {
            background: #ddd;
        }
        button.op {
            background: #4CAF50;
            color: white;
        }
        button.op:hover {
            background: #45a049;
        }
        .resultado {
            margin-top: 15px;
            font-weight: bold;
            font-size: 18px;
            color: #333;
        }
        .erros {
            color: red;
            margin-top: 15px;
        }
    </style>
</head>
<body>
<div class="calc">
    <form method="post">
        <input type="text" id="expressao" name="expressao" value="<?= htmlspecialchars($expressao) ?>" readonly>
        <div class="grid">
            <button type="button" onclick="add('7')">7</button>
            <button type="button" onclick="add('8')">8</button>
            <button type="button" onclick="add('9')">9</button>
            <button type="button" class="op" onclick="add('/')">/</button>

            <button type="button" onclick="add('4')">4</button>
            <button type="button" onclick="add('5')">5</button>
            <button type="button" onclick="add('6')">6</button>
            <button type="button" class="op" onclick="add('*')">*</button>

            <button type="button" onclick="add('1')">1</button>
            <button type="button" onclick="add('2')">2</button>
            <button type="button" onclick="add('3')">3</button>
            <button type="button" class="op" onclick="add('-')">-</button>

            <button type="button" onclick="add('0')">0</button>
            <button type="button" onclick="add('.')">.</button>
            <button type="button" class="op" onclick="add('+')">+</button>
            <button type="button" onclick="add('(')">(</button>

            <button type="button" onclick="add(')')">)</button>
            <button type="button" onclick="limpar()">C</button>
            <button type="button" onclick="apagar()">⌫</button>
            <button type="submit" class="op">=</button>
        </div>
    </form>

    <?php if (!empty($erros)): ?>
        <div class="erros">
            <?php foreach ($erros as $e) echo "<p>$e</p>"; ?>
        </div>
    <?php elseif ($resultado !== ""): ?>
        <div class="resultado">Resultado: <?= $resultado ?></div>
    <?php endif; ?>
</div>
<script>
    function add(valor) {
        document.getElementById("expressao").value += valor;
    }
    function limpar() {
        document.getElementById("expressao").value = "";
    }
    function apagar() {
        let exp = document.getElementById("expressao").value;
        document.getElementById("expressao").value = exp.slice(0, -1);
    }
</script>
</body>
</html>
    