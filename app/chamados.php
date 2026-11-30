<?php
const CATEGORIAS = ['Hardware','Software','Rede','Outros'];
const PRIORIDADES = ['Baixa','Média','Alta'];
const SITUACOES = ['Pendente','Em atendimento','Resolvido'];

function buscarChamado(int $id, array $usuario): array
{
    $sql = 'SELECT t.*, u.nome FROM tickets t JOIN users u ON u.id=t.user_id WHERE t.id=?';
    $args = [$id];
    if ($usuario['perfil'] !== 'admin') {
        $sql .= ' AND t.user_id=?';
        $args[] = $usuario['id'];
    }
    return consulta($sql, $args)->fetch() ?: falhar(404, 'Chamado não encontrado.');
}

function alterarChamado(string $acao, int $id, array $usuario): never
{
    $admin = $usuario['perfil'] === 'admin';
    if (!$admin && (isset($_POST['status']) || isset($_POST['resposta']))) falhar(403, 'Atendimento reservado ao administrador.');
    if ($acao === 'salvar' && !$admin) {
        $dados = [campo('titulo',120), campo('descricao',5000), opcao('categoria',CATEGORIAS), opcao('prioridade',PRIORIDADES)];
        if ($id === 0) {
            consulta('INSERT INTO tickets(titulo,descricao,categoria,prioridade,user_id) VALUES (?,?,?,?,?)', [...$dados,$usuario['id']]);
        } else {
            $mudanca = consulta("UPDATE tickets SET titulo=?,descricao=?,categoria=?,prioridade=? WHERE id=? AND user_id=? AND status='Pendente'", [...$dados,$id,$usuario['id']]);
        }
    } elseif ($acao === 'atender' && $admin) {
        $anterior = opcao('anterior', SITUACOES);
        $status = opcao('status', SITUACOES);
        $passo = array_search($status,SITUACOES) - array_search($anterior,SITUACOES);
        if ($passo < 0 || $passo > 1) falhar(422, 'Transição inválida.');
        $mudanca = consulta('UPDATE tickets SET status=?,resposta=? WHERE id=? AND status=?', [$status,campo('resposta',5000,false),$id,$anterior]);
    } elseif ($acao === 'excluir') {
        $mudanca = $admin ? consulta('DELETE FROM tickets WHERE id=?', [$id]) :
            consulta("DELETE FROM tickets WHERE id=? AND user_id=? AND status='Pendente'", [$id,$usuario['id']]);
    } else {
        falhar(403, 'Operação não permitida.');
    }
    if (isset($mudanca) && !$mudanca->rowCount()) falhar(409, 'O chamado não está disponível para essa operação.');
    voltar($admin ? 'admin' : 'painel');
}
