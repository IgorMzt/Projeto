# Validação individual da aprendizagem — Sistema de chamados

## 1. Qual é a diferença entre autenticação e autorização?

Autenticação identifica a pessoa pelas credenciais. Autorização decide quais registros e operações essa pessoa pode acessar.

## 2. Por que as senhas não devem ser armazenadas em texto puro?

Uma cópia do banco com senhas em texto puro daria acesso imediato às contas. O cadastro guarda o resultado de password_hash e o login compara com password_verify.

## 3. Qual é a diferença entre hashing e criptografia?

Criptografia permite recuperar a mensagem com uma chave. O hash de senha permite verificar uma tentativa sem recuperar a senha original.

## 4. Como o sistema identifica o usuário autenticado?

O cookie contém o identificador da sessão PHP. A sessão guarda o ID do usuário. Cada requisição busca o perfil atual no banco.

## 5. Em qual arquivo é realizada a verificação das permissões?

O arquivo `public/index.php` verifica a sessão e restringe o acesso ao painel administrativo. Em `app/chamados.php`, o servidor verifica o perfil, a autoria e o estado do chamado para decidir quais operações o usuário pode realizar.

## 6. Por que ocultar um botão não impede uma operação indevida?

O navegador pode enviar uma operação mesmo quando o botão está oculto. O servidor verifica a operação recebida.

## 7. O que acontece se um funcionário alterar o ID de um chamado na URL?

Na consulta de funcionário, o SELECT exige simultaneamente o ID do chamado e o ID de seu autor. O detalhe de terceiro retorna 404.

## 8. Como prepared statements ajudam a prevenir SQL Injection?

O PDO prepara a estrutura da consulta e vincula os valores separadamente. Os únicos trechos SQL escolhidos pelo código são constantes internas.

## 9. Qual é a finalidade de um token CSRF?

O token aleatório vincula o formulário à sessão. Uma operação POST precisa apresentar o mesmo valor, conferido com hash_equals.

## 10. Como sua aplicação impede que um funcionário se torne administrador?

O INSERT público inclui nome, e-mail e hash. O valor padrão de perfil no banco é funcionario. A carga inicial, executada por linha de comando, cria Roberto.

## 11. Por que a validação de formulários no front-end não é suficiente?

O usuário pode enviar dados diretamente ao servidor. Além disso, um formulário pode ficar desatualizado. Se Roberto iniciar o atendimento enquanto Carlos edita um chamado, o servidor verifica o status no banco antes de salvar e recusa a edição.

## 12. Como você garante que o logout encerra a sessão?

O login troca o identificador da sessão. O logout limpa os dados, expira o cookie e destrói a sessão no servidor. As páginas enviam Cache-Control no-store.

## 13. Qual vulnerabilidade a IA identificou durante a auditoria?

A revisão encontrou uma divergência no limite de senha. O cadastro limitava o comprimento a 72 bytes, mas a entrada de login aceitava valores maiores. Com bcrypt, sufixos além desse limite são ignorados. A correção está em app/sessao.php e no histórico Git. A verificação foi por leitura de código.

## 14. Qual decisão sugerida pela IA você precisou revisar ou modificar?

A decisão revisada foi aplicar o mesmo limite em ambos os fluxos. Outro cuidado foi colocar autor e status no próprio UPDATE e DELETE. Assim, uma página de edição aberta antes do atendimento não mantém a permissão de escrita.

## 15. Como você demonstraria que o controle de acesso funciona corretamente?

Eu abriria sessões separadas para Carlos e Mariana. Na sessão de Carlos, tentaria consultar o chamado de Mariana e verificaria se o servidor responde com `404`. Depois, deixaria um formulário de edição aberto como Carlos e iniciaria o atendimento como Roberto. Ao tentar salvar pelo formulário antigo, eu conferiria se o servidor recusou a edição e preservou os dados.
