<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultados PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="card">
        <h2>Processamento de Dados</h2>
        
        <?php
        // --- 1. DADOS BRUTOS ---
        $dados_brutos = [
            'nome'     => '   Rafael Alegranzzi Klein   ',
            'email'    => 'RafaelAlegranzzi@gmail.com',
            'nasc'     => '12/08/2000',
            'compras'  => '450.50, 120.00, 89.90, 2500.00, 15.75, 60.00'
        ];

        echo "<div class='section-title'>Dados Brutos do Sistema</div>";
        echo "<pre>";
        print_r($dados_brutos);
        echo "</pre>";

        // Processamento (oculto na tela, apenas lógica)
        $nome_limpo = trim($dados_brutos['nome']);
        $nome_formatado = ucwords(strtolower($nome_limpo));
        $email_limpo = strtolower($dados_brutos['email']);
        $compras_array = explode(',', $dados_brutos['compras']);
        
        $hoje = new DateTime();
        $data_nascimento = DateTime::createFromFormat('d/m/Y', $dados_brutos['nasc']);
        $idade = $hoje->diff($data_nascimento)->y;

        $total_de_compras = count($compras_array);
        $valor_total_gasto = array_sum($compras_array);
        $maior_compra = max($compras_array);
        $menor_compra = min($compras_array);
        $media_gasto = ($total_de_compras > 0) ? round($valor_total_gasto / $total_de_compras, 2) : 0;
        ?>
    </div>

    <div class="card">
        <h2>Relatório do Cliente</h2>
        <div class="section-title">Gerado em: <?php echo $hoje->format('d/m/Y H:i:s'); ?></div>
        
        <div class="resultado-linha">
            <span><strong>Nome:</strong> <?php echo $nome_formatado; ?></span>
        </div>
        <div class="resultado-linha">
            <span><strong>E-mail:</strong> <?php echo $email_limpo; ?></span>
        </div>
        <div class="resultado-linha">
            <span><strong>Idade:</strong> <?php echo $idade; ?> anos</span>
        </div>

        <div class="section-title">Estatísticas Financeiras</div>

        <div class="resultado-linha">
            <span>Total de pedidos:</span>
            <span class="destaque"><?php echo $total_de_compras; ?></span>
        </div>
        <div class="resultado-linha">
            <span>Valor total gasto:</span>
            <span class="destaque">R$ <?php echo number_format($valor_total_gasto, 2, ',', '.'); ?></span>
        </div>
        <div class="resultado-linha">
            <span>Média por pedido:</span>
            <span class="destaque">R$ <?php echo number_format($media_gasto, 2, ',', '.'); ?></span>
        </div>
        <div class="resultado-linha">
            <span>Maior compra:</span>
            <span class="destaque">R$ <?php echo number_format($maior_compra, 2, ',', '.'); ?></span>
        </div>
        <div class="resultado-linha">
            <span>Menor compra:</span>
            <span class="destaque">R$ <?php echo number_format($menor_compra, 2, ',', '.'); ?></span>
        </div>
    </div>

</div>

</body>
</html>