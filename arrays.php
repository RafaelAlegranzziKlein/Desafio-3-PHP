<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">

    <div class="card">
        <h2>1. Manipulação de Arrays</h2>

        <?php
        $cores = ["Azul", "Verde", "Vermelho"];
        $materiais = ["Caneta", "Caderno"];
        array_push($materiais, "Borracha", "Lápis");
        
        $animais = ["Gato", "Cachorro", "Pássaro"];
        $ultimo_animal = array_pop($animais);
        
        $planetas = ["Terra", "Marte", "Júpiter"];
        $primeiro_planeta = array_shift($planetas);
        ?>

        <div class="section-title">Contagem e Adição (count / array_push)</div>
        <div class="resultado-linha">
            <span>Quantidade de cores:</span>
            <span class="destaque"><?php echo count($cores); ?></span>
        </div>
        <div class="resultado-linha">
            <span>Materiais após array_push:</span>
            <span class="destaque"><?php echo implode(", ", $materiais); ?></span>
        </div>

        <div class="section-title">Remoção (array_pop / array_shift)</div>
        <div class="resultado-linha">
            <span>Último animal removido:</span>
            <span class="destaque"><?php echo $ultimo_animal; ?></span>
        </div>
        <div class="resultado-linha">
            <span>Primeiro planeta removido:</span>
            <span class="destaque"><?php echo $primeiro_planeta; ?></span>
        </div>

        <div class="section-title">Mesclagem (array_merge)</div>
        <?php
        $grupo1 = ["um", "dois"];
        $grupo2 = ["três", "quatro"];
        $resultado = array_merge($grupo1, $grupo2);
        ?>
        <pre><?php print_r($resultado); ?></pre>
    </div>
</body>
</html>