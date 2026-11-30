# Testes de segurança — Sistema de chamados

Ambiente: aplicação local com PHP e MariaDB no XAMPP.  
Contas de demonstração: Carlos e Mariana (funcionários) e Roberto (administrador).

| Nº | Teste | Resultado observado | Situação |
|---|---|---|---|
| 01 | Acesso sem autenticação | Ao abrir o endereço do painel em uma janela privada, o sistema redirecionou para o login. | Aprovado |
| 02 | Credenciais inválidas | Ao informar o e-mail de Carlos com uma senha incorreta, o sistema recusou o login e manteve o painel protegido. | Aprovado |
| 03 | Armazenamento de senhas | A consulta à tabela `users` mostrou que a coluna `password_hash` continha os hashes das senhas das três contas. | Aprovado |
| 04 | Acesso a chamado de outro funcionário | Com a sessão de Carlos, o endereço de um chamado de Mariana retornou `404`. O título e a descrição permaneceram ocultos. | Aprovado |
| 05 | Escalonamento de privilégios | Ao enviar o cadastro público com um campo adicional de perfil administrativo, a conta foi criada com o perfil `funcionario`. | Aprovado |
| 06 | Acesso administrativo indevido | Ao abrir o endereço do painel administrativo com a sessão de Carlos, o servidor retornou `403`. | Aprovado |
| 07 | Alteração de status por funcionário | O servidor recusou a tentativa de alterar o status com uma conta de funcionário. Ao consultar o chamado novamente, ele continuava pendente. | Aprovado |
| 08 | Tratamento de entradas em consultas SQL | Uma descrição com apóstrofo foi salva e recuperada integralmente. A revisão da consulta confirmou que os valores eram enviados como parâmetros pelo PDO. | Aprovado |
| 09 | Exibição de conteúdo HTML | Uma marcação HTML inserida na descrição apareceu como texto literal na página do chamado. | Aprovado |
| 10 | Alteração sem token CSRF válido | Ao receber uma solicitação de alteração sem token válido, o servidor retornou `403` e preservou os dados do chamado. | Aprovado |
| 11 | Edição e exclusão após o início do atendimento | Carlos abriu um chamado pendente. Depois que Roberto mudou o status para “Em atendimento”, as tentativas de salvar e excluir pelo formulário antigo foram recusadas. O chamado permaneceu no painel. | Aprovado |
| 12 | Encerramento da sessão | Depois do logout, uma nova tentativa de abrir o painel pelo endereço direto redirecionou para o login. | Aprovado |

**Total: 12 aprovados, 0 reprovados e 0 não testados.**
