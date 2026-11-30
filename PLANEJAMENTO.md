# Plano de entrega

| Ordem | Depende de | Entrega | Critério de aceite |
|---|---|---|---|
| 1 | — | Esquema e carga inicial | Carlos e Mariana têm chamados distintos e Roberto é administrador. |
| 2 | 1 | Cadastro e sessão | E-mail único, senha confirmada e painel correspondente ao perfil. |
| 3 | 2 | Área do funcionário | Abre, consulta e altera apenas seus pendentes. |
| 4 | 2, 3 | Atendimento | Roberto vê os autores, responde, avança o status e exclui registros. |
| 5 | 3, 4 | Indicadores e validação | Totais acompanham as mudanças e respeitam o perfil. Conferir os doze itens da auditoria. |

PHP renderiza HTML no servidor. A pasta public é a única exposta pelo servidor web. app concentra sessão, acesso a dados e decisões de autorização. O banco preserva a relação entre usuários e chamados. O MVP dispensa integrações externas.
