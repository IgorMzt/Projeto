<?php
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly'=>true, 'samesite'=>'Lax', 'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
header('Cache-Control: no-store');
$_SESSION['token'] ??= bin2hex(random_bytes(32));

function h($valor): string
{
    return htmlspecialchars((string)$valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function voltar(string $pagina): never
{
    header('Location: ?p=' . $pagina, true, 303);
    exit;
}

function falhar(int $codigo, string $mensagem): never
{
    http_response_code($codigo);
    header('Content-Type: text/html; charset=UTF-8');
    exit('<p>' . h($mensagem) . '</p><a href="./">Voltar ao início</a>');
}

function campo(string $nome, int $max, bool $obrigatorio = true): string
{
    $valor = $_POST[$nome] ?? '';
    if (!is_string($valor)) falhar(422, 'Campo inválido.');
    $valor = trim($valor);
    if (($obrigatorio && $valor === '') || !preg_match('//u', $valor) || iconv_strlen($valor, 'UTF-8') > $max) {
        falhar(422, 'Confira o campo ' . $nome . '.');
    }
    return $valor;
}

function opcao(string $nome, array $permitidos): string
{
    $valor = campo($nome, 30);
    if (!in_array($valor, $permitidos, true)) falhar(422, 'Seleção inválida.');
    return $valor;
}

function token(): string
{
    return '<input type="hidden" name="token" value="' . h($_SESSION['token']) . '">';
}

function autenticar(string $acao): never
{
    $email = strtolower(campo('email', 254));
    $senha = $_POST['senha'] ?? null;
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !is_string($senha) || strlen($senha) > 72 || str_contains($senha, "\0")) {
        falhar(422, 'Confira o e-mail e a senha.');
    }
    if ($acao === 'cadastrar') {
        $nome = campo('nome', 100);
        if (strlen($senha) < 8 || strlen($senha) > 72 || $senha !== ($_POST['confirmacao'] ?? null)) {
            falhar(422, 'Use de 8 a 72 bytes na senha e repita a mesma senha na confirmação.');
        }
        try {
            consulta('INSERT INTO users (nome,email,password_hash) VALUES (?,?,?)', [$nome,$email,password_hash($senha,PASSWORD_DEFAULT)]);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1062) falhar(409, 'E-mail já cadastrado.');
            throw $e;
        }
        voltar('login');
    }
    $usuario = consulta('SELECT id,password_hash,perfil FROM users WHERE email=?', [$email])->fetch();
    if (!$usuario || !password_verify($senha,$usuario['password_hash'])) falhar(401, 'E-mail ou senha incorretos.');
    session_regenerate_id(true);
    $_SESSION = ['id'=>$usuario['id'], 'token'=>bin2hex(random_bytes(32))];
    voltar($usuario['perfil'] === 'admin' ? 'admin' : 'painel');
}
