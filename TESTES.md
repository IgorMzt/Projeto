# Registro de validação

Verificações executadas no ambiente de preparação: compilação do roteiro Python com py_compile, comparação automática das três listas de opções PHP com os ENUM do esquema e conferência das duas condições de escrita por autor e status. Todas passaram. Na revisão de código foi ajustado o limite de comprimento da senha no login.

O ambiente de preparação não tinha interpretador PHP, driver PDO MySQL nem servidor MySQL disponíveis. O quadro registra testes de execução. A inspeção de código não foi contada como aprovação.

| Nº | Verificação local | Resultado esperado | Execução |
|---|---|---|---|
| 1 | Abrir o painel em janela privada | Redireciona ao login | Não testado |
| 2 | Entrar com senha incorreta | Credenciais recusadas | Não testado |
| 3 | Consultar a coluna password_hash após inicializar | Três hashes, sem senhas legíveis | Não testado |
| 4 | Abrir como Carlos o detalhe pertencente a Mariana | 404 | Não testado |
| 5 | Conferir o perfil persistido em cadastro com campo de perfil extra | Funcionário | Não testado |
| 6 | Abrir o painel administrativo como funcionário | 403 | Não testado |
| 7 | Solicitar mudança de status com sessão de funcionário | 403 e registro preservado | Não testado |
| 8 | Salvar descrição com apóstrofo e consultar o resultado | Texto íntegro | Não testado |
| 9 | Salvar descrição com a marcação literal <etiqueta> | Texto visível sem criar elemento HTML | Não testado |
| 10 | Submeter alteração com token ausente | 403 e registro preservado | Não testado |
| 11 | Manter formulário aberto, iniciar atendimento como Roberto, depois salvar ou excluir como Carlos | Operação recusada, chamado preservado | Não testado |
| 12 | Sair e reabrir painel | Login exigido | Não testado |

Total dos testes de execução: 0 aprovados, 0 reprovados, 12 não testados.

## Roteiro automatizado de fluxo

Com o servidor ativo e os três usuários de demonstração inicializados, em outro terminal execute python testes/fluxo.py (Python 3). Informe as senhas geradas pela carga. O roteiro abre sessões separadas, cria um chamado identificável, confere visibilidade nos painéis, caracteres especiais, edição e resposta, avança os dois estados, exclui o registro de teste e verifica o logout. Uma falha interrompe o roteiro; o registro de teste pode permanecer no banco. O roteiro cobre parte do quadro. Registre os demais resultados depois da demonstração.
