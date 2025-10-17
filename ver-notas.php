<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notas Salvas</title>
    <style>
        /* Estilo para o corpo da página */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa; /* Fundo muito claro */
            padding: 30px;
            color: #343a40;
        }
        
        /* Estilo para o cabeçalho */
        h2 {
            color: #ff8800; /* Título em azul */
            border-bottom: 2px solid #ff8800;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        /* Estilo para a caixa que exibe as notas (usando a tag <pre>) */
        pre {
            background: #ffffff; /* Fundo branco para a caixa de código */
            border: 1px solid #dee2e6; /* Borda suave */
            padding: 20px;
            border-radius: 8px;
            white-space: pre-wrap; /* Garante que o texto quebra a linha */
            font-family: 'Consolas', 'Courier New', monospace; /* Fonte monoespaçada para logs */
            font-size: 14px;
            line-height: 1.6;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05); /* Sombra sutil */
        }
        
        /* Estilo para o link "Voltar" */
        a {
            display: inline-block;
            margin-top: 25px;
            padding: 8px 15px;
            background-color: #0066ffff; /* Cor cinza escura */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        
        a:hover {
            background-color: #0066ffff; /* Cinza mais escuro no hover */
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h2>Notas Salvas</h2>
    
    <pre>
        <?php
        // --- LÓGICA DE EXIBIÇÃO ---
        
        $arquivo_notas = 'notas.txt';

        // Verifica se o arquivo de notas existe antes de tentar lê-lo
        if (file_exists($arquivo_notas)) {
            // file_get_contents: Lê o conteúdo inteiro do arquivo e o retorna como string
            $conteudo = file_get_contents($arquivo_notas);

            // Exibe o conteúdo do arquivo dentro da tag <pre>
            echo $conteudo;
        } else {
            // Mensagem caso o arquivo ainda não exista (ou esteja vazio)
            echo "Nenhuma nota foi salva ainda.";
        }
        
        ?>
    </pre>
    
    <a href="index.html">Voltar ao Início</a>
</body>
</html>