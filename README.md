# Central de chamados

Aplicação PHP 8.1+ com PDO MySQL e iconv. O funcionário acompanha suas solicitações. O administrador trabalha na fila geral e responde pelo painel.

## Rodar no Windows com XAMPP

1. Extraia a pasta chamados fora de htdocs e abra um PowerShell nela. Inicie MySQL pelo painel do XAMPP.
2. Abra o cliente com o comando abaixo. Troque 3306 por 3307 se essa for a porta do seu MySQL. Acrescente -p se o usuário tiver senha.

       C:\xampp\mysql\bin\mysql.exe -h 127.0.0.1 -P 3306 -u root --default-character-set=utf8mb4

3. No cliente, execute em um banco novo:

       CREATE DATABASE chamados CHARACTER SET utf8mb4;
       USE chamados;
       SOURCE banco/schema.sql
       exit

4. A conexão local usa root sem senha na porta 3306 por padrão. Se necessário, defina DB_HOST, DB_PORT, DB_USER e DB_PASSWORD no PowerShell antes de continuar. Por exemplo, para outra porta:

       $env:DB_PORT = "3307"

5. Inicialize os dados uma vez. Guarde as três senhas exibidas no terminal. Cada execução gera senhas aleatórias. A carga usa uma transação e preserva os registros anteriores em caso de e-mail duplicado.

       C:\xampp\php\php.exe banco/iniciar.php

6. Inicie o servidor e abra http://127.0.0.1:8000 no navegador.

       C:\xampp\php\php.exe -S 127.0.0.1:8000 -t public

Em Linux ou macOS, os comandos equivalentes usam mysql e php disponíveis no PATH. O servidor embutido serve para a demonstração local. Em hospedagem, a raiz pública deve apontar para public.

## Demonstração

Entre como Carlos (carlos@example.test) e abra um chamado. Entre como Mariana em uma janela privada e confira a lista dela. Entre como Roberto (roberto@example.test), encontre o chamado de Carlos e avance para Em atendimento. Atualize a página de Carlos, confira a resposta e a mudança dos indicadores. O arquivo TESTES.md contém o roteiro de validação.

O ZIP contém um repositório Git local. Na pasta extraída, use git log --oneline para consultar as etapas.
