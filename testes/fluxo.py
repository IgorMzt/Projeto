"""Executar contra uma instalação local de demonstração."""
import getpass
from html.parser import HTMLParser
from http.cookiejar import CookieJar
import re
from urllib.parse import urlencode
from urllib.request import build_opener, HTTPCookieProcessor
from uuid import uuid4

BASE = "http://127.0.0.1:8000/"


class Campos(HTMLParser):
    def handle_starttag(self, tag, attrs):
        campos = dict(attrs)
        if tag == "input" and campos.get("name") == "token":
            self.token = campos["value"]


class Navegador:
    def __init__(self):
        self.http = build_opener(HTTPCookieProcessor(CookieJar()))

    def pagina(self, rota="", **dados):
        destino = BASE + rota
        corpo = None
        if dados:
            parser = Campos()
            parser.feed(self.http.open(destino).read().decode())
            corpo = urlencode(dict(token=parser.token, **dados)).encode()
        with self.http.open(destino, corpo) as resposta:
            return resposta.read().decode()

    def entrar(self, nome):
        senha = getpass.getpass(f"Senha de {nome}: ")
        return self.pagina("?p=login", acao="entrar", email=nome.lower()+"@example.test", senha=senha)


carlos, mariana, roberto = [Navegador() for _ in range(3)]
assert "Meus chamados" in carlos.entrar("Carlos")
assert "Meus chamados" in mariana.entrar("Mariana")
assert "Fila de atendimento" in roberto.entrar("Roberto")
titulo = "Teste " + uuid4().hex[:12]
dados = dict(acao="salvar", titulo=titulo, descricao="Conector d'água <etiqueta>", categoria="Hardware", prioridade="Média")
painel = carlos.pagina("?p=novo", **dados)
identificador = re.search(r'id=(\d+)">' + titulo, painel).group(1)
rota = "?p=detalhe&id=" + identificador
assert titulo not in mariana.pagina()
assert titulo in roberto.pagina()
assert "&lt;etiqueta&gt;" in carlos.pagina(rota)
dados["titulo"] += " revisado"
assert dados["titulo"] in carlos.pagina(rota, **dados)
for antes, depois in [("Pendente", "Em atendimento"), ("Em atendimento", "Resolvido")]:
    roberto.pagina(rota, acao="atender", anterior=antes, status=depois, resposta="Retorno do suporte")
    detalhe = carlos.pagina(rota)
    assert depois in detalhe and "Retorno do suporte" in detalhe and "Salvar chamado" not in detalhe
assert titulo not in roberto.pagina(rota, acao="excluir")
carlos.pagina(acao="sair")
assert 'name="senha"' in carlos.pagina("?p=painel")
print("Fluxo de atendimento aprovado.")
