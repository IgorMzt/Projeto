<?php
if (PHP_SAPI !== 'cli') exit;
require __DIR__ . '/../app/db.php';
$db->beginTransaction();
$acessos = [];
foreach (['Carlos', 'Mariana', 'Roberto'] as $nome) {
    $email = strtolower($nome) . '@example.test';
    $senha = bin2hex(random_bytes(8));
    consulta('INSERT INTO users (nome,email,password_hash,perfil) VALUES (?,?,?,?)',
        [$nome, $email, password_hash($senha, PASSWORD_DEFAULT), $nome === 'Roberto' ? 'admin' : 'funcionario']);
    $id = $db->lastInsertId();
    if ($nome !== 'Roberto') {
        $rede = $nome === 'Mariana';
        consulta('INSERT INTO tickets (user_id,titulo,descricao,categoria,prioridade) VALUES (?,?,?,?,?)',
            [$id, $rede ? 'Wi-Fi da recepção' : 'Impressora do estoque',
             $rede ? 'A conexão cai durante o expediente.' : 'A impressão para na segunda folha.',
             $rede ? 'Rede' : 'Hardware', 'Média']);
    }
    $acessos[] = "$email  $senha";
}
$db->commit();
echo implode(PHP_EOL, $acessos), PHP_EOL;
