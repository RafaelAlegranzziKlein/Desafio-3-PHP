<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Funções Numéricas e Matemáticas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="card">
        <h2>1. Formatação e Arredondamentos</h2>

        <?php
        $area_terreno = 5840.895;
        ?>

        <div class="section-title">Formatação de Números (number_format)</div>
        <div class="resultado-linha">
            <span>Área exata (BR):</span>
            <span class="destaque"><?php echo number_format($area_terreno, 2, ',', '.'); ?> m²</span>
        </div>
        <div class="resultado-linha">
            <span>Área aproximada (Sem decimais):</span>
            <span class="destaque"><?php echo number_format($area_terreno); ?> m²</span>
        </div>

        <div class="section-title">Arredondamentos (round, ceil, floor)</div>
        <div class="resultado-linha">
            <span>Arredondamento Padrão (round 8.4):</span>
            <span class="destaque"><?php echo round(8.4); ?></span>
        </div>
        <div class="resultado-linha">
            <span>Arredondamento Padrão (round 8.6):</span>
            <span class="destaque"><?php echo round(8.6); ?></span>
        </div>
        <div class="resultado-linha">
            <span>Com precisão (round 3.14159, 3 casas):</span>
            <span class="destaque"><?php echo round(3.14159, 3); ?></span>
        </div>
        <div class="resultado-linha">
            <span>Arredonda para CIMA (ceil 7.1):</span>
            <span class="destaque"><?php echo ceil(7.1); ?></span>
        </div>
        <div class="resultado-linha">
            <span>Arredonda para CIMA (ceil 7.0):</span>
            <span class="destaque"><?php echo ceil(7.0); ?></span>
        </div>
        <div class="resultado-linha">
            <span>Arredonda para BAIXO (floor 9.8):</span>
            <span class="destaque"><?php echo floor(9.8); ?></span>
        </div>
        <div class="resultado-linha">
            <span>Arredonda para BAIXO (floor 9.0):</span>
            <span class="destaque"><?php echo floor(9.0); ?></span>
        </div>
    </div>

    <div class="card">
        <h2>2. Operações e Cálculos</h2>

        <?php
        $angulo_inicial = 45;
        $angulo_final = 180;
        $diferenca_graus = $angulo_inicial - $angulo_final; // -135
        ?>

        <div class="section-title">Valor Absoluto e Aleatórios</div>
        <div class="resultado-linha">
            <span>Diferença de ângulo (abs de -135):</span>
            <span class="destaque"><?php echo abs($diferenca_graus); ?>°</span>
        </div>
        <div class="resultado-linha">
            <span>Sorteio de grau (mt_rand 1 a 360):</span>
            <span class="destaque"><?php echo mt_rand(1, 360); ?>°</span>
        </div>

        <div class="section-title">Potência e Raiz Quadrada</div>
        <div class="resultado-linha">
            <span>Área de um quadrado (pow 4 elevado a 2):</span>
            <span class="destaque"><?php echo pow(4, 2); ?></span>
        </div>
        <div class="resultado-linha">
            <span>Raiz quadrada de 16 (sqrt):</span>
            <span class="destaque"><?php echo sqrt(16); ?></span>
        </div>
        <div class="resultado-linha">
            <span>Raiz quadrada de 144 (sqrt):</span>
            <span class="destaque"><?php echo sqrt(144); ?></span>
        </div>
    </div>

    <div class="card">
        <h2>3. Máximos, Mínimos e Tipos</h2>

        <?php
        $lados_poligono = [12.5, 18.0, 9.2];
        $angulos_triangulo = [45.5, 90.0, 44.5];
        ?>

        <div class="section-title">Funções max() e min()</div>
        <div class="resultado-linha">
            <span>Maior valor solto (max 15, 30, 5, 22):</span>
            <span class="destaque"><?php echo max(15, 30, 5, 22); ?></span>
        </div>
        <div class="resultado-linha">
            <span>Maior lado do polígono (max array):</span>
            <span class="destaque"><?php echo max($lados_poligono); ?></span>
        </div>
        <div class="resultado-linha">
            <span>Menor valor solto (min 15, 30, 5, 22):</span>
            <span class="destaque"><?php echo min(15, 30, 5, 22); ?></span>
        </div>
        <div class="resultado-linha">
            <span>Menor ângulo do triângulo (min array):</span>
            <span class="destaque"><?php echo min($angulos_triangulo); ?></span>
        </div>

        <div class="section-title">Verificação de Tipos (var_dump)</div>
        <div class="codigo-bruto">
<?php
// is_numeric()
echo "// is_numeric()\n";
var_dump(is_numeric(360));        // true
var_dump(is_numeric("3.1415"));   // true
var_dump(is_numeric("Texto"));    // false

echo "\n// is_int()\n";
// is_int()
var_dump(is_int(180));        // true
var_dump(is_int(90.5));       // false
var_dump(is_int("45"));       // false (É uma string)

echo "\n// is_float()\n";
// is_float()
var_dump(is_float(3.14));     // true
var_dump(is_float(100));      // false
?>
        </div>
    </div>

</div>

</body>
</html>