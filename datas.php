
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class = "container">
<div class="card">
        <h2>2. Trabalhando com Datas (DateTime)</h2>

        <?php
        $instante_atual = new DateTime();
        $dia_de_hoje = new DateTime();
        
        $dia_de_hoje->modify('+3 months');
        $data_futura = $dia_de_hoje->format('d/m/Y');

        $dia_de_hoje->modify('-15 days'); // Aplica -15 dias sobre os +3 meses
        $data_modificada = $dia_de_hoje->format('d/m/Y');

        $inicio_projeto = new DateTime('2022-03-10');
        $hoje_diff = new DateTime();
        $tempo_decorrido = $hoje_diff->diff($inicio_projeto);
        ?>

        <div class="section-title">Formatos de Data</div>
        <div class="resultado-linha">
            <span>Formato Brasileiro:</span>
            <span class="destaque"><?php echo $instante_atual->format('d/m/Y H:i:s'); ?></span>
        </div>
        <div class="resultado-linha">
            <span>Formato Banco de Dados:</span>
            <span class="destaque"><?php echo $instante_atual->format('Y-m-d H:i:s'); ?></span>
        </div>

        <div class="section-title">Modificação e Intervalos</div>
        <div class="resultado-linha">
            <span>Daqui a 3 meses será:</span>
            <span class="destaque"><?php echo $data_futura; ?></span>
        </div>
        <div class="resultado-linha">
            <span>Subtraindo 15 dias:</span>
            <span class="destaque"><?php echo $data_modificada; ?></span>
        </div>
        <div class="resultado-linha">
            <span>Anos decorridos do projeto:</span>
            <span class="destaque"><?php echo $tempo_decorrido->y; ?> anos</span>
        </div>
        <div class="resultado-linha">
            <span>Total em dias:</span>
            <span class="destaque"><?php echo $tempo_decorrido->days; ?> dias</span>
        </div>
    </div>
    </div>
</body>
</html>