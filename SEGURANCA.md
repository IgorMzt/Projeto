# Decisões e validação individual

1. Autenticação identifica a pessoa pelas credenciais. Autorização decide quais registros e operações essa pessoa pode acessar.
2. Uma cópia do banco com senhas em texto puro daria acesso imediato às contas. O cadastro guarda o resultado de password_hash e o login compara com password_verify.
3. Criptografia permite recuperar a mensagem com uma chave. O hash de senha permite verificar uma tentativa sem recuperar a senha original.
4. O cookie contém o identificador da sessão PHP. A sessão guarda o ID do usuário. Cada requisição busca o perfil atual no banco.
5. public/index.php controla a entrada nas páginas e exige sessão e token. app/chamados.php decide quem pode ler ou modificar cada chamado.
6. O navegador pode enviar uma operação mesmo quando o botão está oculto. O servidor verifica a operação recebida.
7. Na consulta de funcionário, o SELECT exige simultaneamente o ID do chamado e o ID de seu autor. O detalhe de terceiro retorna 404.
8. O PDO prepara a estrutura da consulta e vincula os valores separadamente. Os únicos trechos SQL escolhidos pelo código são constantes internas.
9. O token aleatório vincula o formulário à sessão. Uma operação POST precisa apresentar o mesmo valor, conferido com hash_equals.
10. O INSERT público inclui nome, e-mail e hash. O valor padrão de perfil no banco é funcionario. A carga inicial, executada por linha de comando, cria Roberto.
11. A interface pode ser substituída. O servidor verifica e-mail, confirmação, tamanhos, listas de opções e ordem das transições. Os valores exibidos no HTML passam por htmlspecialchars.
12. O login troca o identificador da sessão. O logout limpa os dados, expira o cookie e destrói a sessão no servidor. As páginas enviam Cache-Control no-store.
13. A revisão encontrou uma divergência no limite de senha. O cadastro limitava o comprimento a 72 bytes, mas a entrada de login aceitava valores maiores. Com bcrypt, sufixos além desse limite são ignorados. A correção está em app/sessao.php e no histórico Git. A verificação foi por leitura de código.
14. A decisão revisada foi aplicar o mesmo limite em ambos os fluxos. Outro cuidado foi colocar autor e status no próprio UPDATE e DELETE. Assim, uma página de edição aberta antes do atendimento não mantém a permissão de escrita.
15. Para demonstrar o isolamento, abra sessões separadas para Carlos e Mariana. Compare seus painéis e confira o bloqueio de acesso cruzado. Como Roberto, avance o atendimento e confirme que o formulário antigo de Carlos já não consegue salvar.

## Integridade dos dados

Os IDs inteiros positivos são chaves primárias geradas pelo banco. A chave estrangeira representa a relação 1:N e impede apagar um usuário que ainda tem chamados. E-mail único protege inclusive cadastros concorrentes. VARCHAR limita campos curtos, TEXT comporta relatos e respostas. A coluna de hash reserva 255 caracteres para acomodar mudanças de algoritmo. ENUM restringe perfis, categorias, prioridades e estados. O status inicial é Pendente. A resposta pode ficar nula até o atendimento. Os timestamps são preenchidos pelo banco.
