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
        <h2>3. Manipulação de Strings</h2>

        <?php
        $mensagem = "Bom dia, Brasil!";
        $frase = "O carro é vermelho.";
        $nova_frase = str_replace("vermelho", "azul", $frase);
        
        $email = "contato_empresa@outlook.com";
        $dominio = substr($email, 16);
        $usuario = substr($email, 0, 15);
        
        $ip = "192.168.0.1";
        $partes = explode(".", $ip);
        
        $frase_bug = "O desenvolvedor resolveu o bug hoje.";
        $posicao = strpos($frase_bug, "bug");
        ?>

        <div class="section-title">Tamanho, Substituição e Extração</div>
        <div class="resultado-linha">
            <span>Tamanho da frase (strlen):</span>
            <span class="destaque"><?php echo strlen($mensagem); ?> caracteres</span>
        </div>
        <div class="resultado-linha">
            <span>Troca de palavras (str_replace):</span>
            <span class="destaque"><?php echo $nova_frase; ?></span>
        </div>
        <div class="resultado-linha">
            <span>Domínio do e-mail (substr):</span>
            <span class="destaque"><?php echo $dominio; ?></span>
        </div>
        <div class="resultado-linha">
            <span>Usuário do e-mail (substr):</span>
            <span class="destaque"><?php echo $usuario; ?></span>
        </div>

        <div class="section-title">Busca e Arrays (strpos / explode)</div>
        <div class="resultado-linha">
            <span>Posição da palavra 'bug':</span>
            <span class="destaque"><?php echo ($posicao !== false) ? $posicao : "Não encontrada"; ?></span>
        </div>
        <div class="resultado-linha">
            <span>Primeiro octeto do IP (explode):</span>
            <span class="destaque"><?php echo $partes[0]; ?></span>
        </div>
    </div>
    </div>
</body>
</html>