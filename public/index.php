<?php
set_exception_handler(function (Throwable $erro) {
    error_log($erro->getMessage());
    http_response_code(500);
    exit('Não foi possível concluir a operação.');
});
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/sessao.php';
require __DIR__ . '/../app/chamados.php';

$usuario = isset($_SESSION['id']) ? consulta('SELECT id,nome,perfil FROM users WHERE id=?', [$_SESSION['id']])->fetch() : null;
$admin = ($usuario['perfil'] ?? '') === 'admin';
$painel = $admin ? 'admin' : 'painel';
$pagina = $_GET['p'] ?? ($usuario ? $painel : 'login');
$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options'=>['min_range'=>0]]);
if ($id === false) falhar(400, 'Identificador inválido.');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_string($_POST['token'] ?? null) || !hash_equals($_SESSION['token'], $_POST['token'])) falhar(403, 'Formulário expirado.');
    $acao = $_POST['acao'] ?? '';
    if (in_array($acao,['entrar','cadastrar'],true)) autenticar($acao);
    if (!$usuario) voltar('login');
    if ($acao === 'sair') {
        $_SESSION = [];
        setcookie(session_name(), '', time()-3600, '/');
        session_destroy();
        voltar('login');
    }
    alterarChamado((string)$acao,$id,$usuario);
}
if (!in_array($pagina,['login','cadastro'],true) && !$usuario) voltar('login');
if ($pagina === 'admin' && !$admin) falhar(403, 'Área administrativa.');
if (!in_array($pagina,['login','cadastro','admin','painel','novo','detalhe'],true)) falhar(404,'Página não encontrada.');
if ($pagina === 'novo' && $admin) falhar(403,'Abertura reservada aos funcionários.');
if ($pagina === 'detalhe') $item = buscarChamado($id,$usuario);
function selecionar($nome, $opcoes, $atual) {
    echo '<select name="'.h($nome).'">';
    foreach ($opcoes as $op) echo '<option'.($op === $atual ? ' selected' : '').'>'.h($op).'</option>';
    echo '</select>';
}
?>
<!doctype html><html lang="pt-BR"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Central de chamados</title><link rel="stylesheet" href="estilo.css">
<header><a href="./">Central de chamados</a><?php if ($usuario): ?><form method="post"><?= token() ?><?= h($usuario['nome']) ?> <button name="acao" value="sair">Sair</button></form><?php endif ?></header>
<main>
<?php if ($pagina === 'login' || $pagina === 'cadastro'): $novo = $pagina === 'cadastro'; ?>
<section class="conta"><h1><?= $novo ? 'Criar conta' : 'Entrar' ?></h1>
<form method="post"><?= token() ?>
<?php if ($novo): ?><label>Nome<input name="nome" maxlength="100" required></label><?php endif ?>
<label>E-mail<input type="email" name="email" required></label><label>Senha<input type="password" name="senha" required></label>
<?php if ($novo): ?><label>Confirmar senha<input type="password" name="confirmacao" required></label><?php endif ?>
<button name="acao" value="<?= $novo ? 'cadastrar' : 'entrar' ?>"><?= $novo ? 'Cadastrar' : 'Entrar' ?></button></form>
<a href="?p=<?= $novo ? 'login' : 'cadastro' ?>"><?= $novo ? 'Voltar ao login' : 'Criar conta de funcionário' ?></a></section>
<?php elseif (in_array($pagina,['admin','painel'],true)):
$sql = 'SELECT t.*,u.nome FROM tickets t JOIN users u ON u.id=t.user_id';
$lista = consulta($sql . ($admin ? '' : ' WHERE t.user_id=?') . ' ORDER BY t.id DESC',$admin ? [] : [$usuario['id']])->fetchAll();
$totais = array_count_values(array_column($lista,'status')); ?>
<h1><?= $admin ? 'Fila de atendimento' : 'Meus chamados' ?></h1>
<div class="totais"><?php foreach (SITUACOES as $s): ?><div><?= h($s) ?><strong><?= $totais[$s] ?? 0 ?></strong></div><?php endforeach ?></div>
<?php if (!$admin): ?><a class="botao" href="?p=novo">Abrir chamado</a><?php endif ?>
<?php if (!$lista): ?><p>Nenhum chamado por aqui.</p><?php endif ?>
<?php foreach ($lista as $linha): ?><article><a href="?p=detalhe&amp;id=<?= (int)$linha['id'] ?>"><?= h($linha['titulo']) ?></a><small><?= h($linha['status'].' · Prioridade '.$linha['prioridade'].' · '.$linha['nome']) ?></small></article><?php endforeach ?>
<?php else: ?>
<a href="./">← Voltar ao painel</a><h1><?= h($item['titulo'] ?? 'Abrir chamado') ?></h1>
<?php if (isset($item)): ?><p><?= h($item['nome'].' · '.$item['created_at'].' · '.$item['status']) ?></p>
<p><?= h($item['categoria'].' · Prioridade '.$item['prioridade']) ?></p><p class="texto"><?= h($item['descricao']) ?></p>
<h2>Resposta do suporte</h2><p class="texto"><?= h($item['resposta'] ?: 'Aguardando resposta.') ?></p><?php endif ?>
<?php if (!$admin && ($item['status'] ?? 'Pendente') === 'Pendente'): ?>
<form method="post"><?= token() ?><label>Título<input name="titulo" maxlength="120" required value="<?= h($item['titulo'] ?? '') ?>"></label>
<label>Descrição<textarea name="descricao" maxlength="5000" required><?= h($item['descricao'] ?? '') ?></textarea></label>
<label>Categoria<?php selecionar('categoria',CATEGORIAS,$item['categoria'] ?? '') ?></label>
<label>Prioridade<?php selecionar('prioridade',PRIORIDADES,$item['prioridade'] ?? 'Média') ?></label><button name="acao" value="salvar">Salvar chamado</button></form>
<?php elseif ($admin): $atual = $item['status']; ?>
<form method="post"><?= token() ?><input type="hidden" name="anterior" value="<?= h($atual) ?>">
<label>Status<?php selecionar('status',array_slice(SITUACOES,array_search($atual,SITUACOES),2),$atual) ?></label>
<label>Resposta<textarea name="resposta" maxlength="5000"><?= h($item['resposta']) ?></textarea></label><button name="acao" value="atender">Salvar atendimento</button></form>
<?php endif ?>
<?php if (isset($item) && ($admin || $item['status'] === 'Pendente')): ?><details><summary>Excluir chamado</summary><form method="post"><?= token() ?><p>A exclusão é definitiva.</p><button name="acao" value="excluir">Confirmar exclusão</button></form></details><?php endif ?>
<?php endif ?></main></html>
