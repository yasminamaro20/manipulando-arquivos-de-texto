<?php
// Define o fuso horário para garantir que a data e hora estejam corretas
date_default_timezone_set('America/Sao_Paulo');

// --- RECEBIMENTO E PREPARAÇÃO DOS DADOS ---

// Recebe o nome do usuário/aluno enviado via método POST
$usuario = $_POST['usuario'] ?? 'Desconhecido';

// Recebe o valor da nota
// É uma boa prática limpar/filtrar (sanitize) os dados antes de salvar, mas para este exemplo simples, mantemos a string
$nota = $_POST['nota'] ?? 'N/A';

// Captura a data e hora atual no formato Dia/Mês/Ano Hora:Minuto
$data = date('d/m/Y H:i');


// --- MONTAGEM DA LINHA PARA O ARQUIVO ---

// Monta a linha completa de dados no formato: "DATA | USUÁRIO | NOTA"
$linha = "$data | $usuario | $nota" . PHP_EOL;


// --- SALVAMENTO NO ARQUIVO TEXTO ---
// Salva a linha no arquivo 'notas.txt'.
file_put_contents('notas.txt', $linha, FILE_APPEND);


// --- REDIRECIONAMENTO ---

// Redireciona o navegador de volta para a página inicial (index.html)
header('Location: index.html');

// Termina a execução do script para garantir que o redirecionamento ocorra imediatamente
exit;

?>