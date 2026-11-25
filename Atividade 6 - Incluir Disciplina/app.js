const API = 'api/disciplinas.php';

const form = document.getElementById('form-disciplina');
const tabela = document.getElementById('tabela');
const campoMensagem = document.getElementById('mensagem');

function mostrarMensagem(texto, ehErro) {
    campoMensagem.textContent = texto;
    campoMensagem.classList.toggle('erro', ehErro);
    campoMensagem.hidden = false;
}

async function requisitar(metodo, corpo) {
    const opcoes = { method: metodo };
    if (corpo) {
        opcoes.headers = { 'Content-Type': 'application/json' };
        opcoes.body = JSON.stringify(corpo);
    }

    let json;
    try {
        const resposta = await fetch(API, opcoes);
        json = await resposta.json();
    } catch (e) {
        throw new Error('Não foi possível se comunicar com o servidor.');
    }

    if (!json.sucesso) {
        throw new Error(json.erro || 'Erro desconhecido.');
    }
    return json;
}

async function carregarLista() {
    const json = await requisitar('GET');
    tabela.innerHTML = '';

    if (json.disciplinas.length === 0) {
        const tr = document.createElement('tr');
        const td = document.createElement('td');
        td.colSpan = 3;
        td.className = 'vazio';
        td.textContent = 'Nenhuma disciplina cadastrada ainda.';
        tr.appendChild(td);
        tabela.appendChild(tr);
        return;
    }

    json.disciplinas.forEach((d) => {
        const tr = document.createElement('tr');
        [d.sigla, d.nome, d.carga_horaria + ' h'].forEach((valor) => {
            const td = document.createElement('td');
            td.textContent = valor;
            tr.appendChild(td);
        });
        tabela.appendChild(tr);
    });
}

form.addEventListener('submit', async (evento) => {
    evento.preventDefault();

    const dados = {
        sigla: document.getElementById('sigla').value,
        nome: document.getElementById('nome').value,
        carga_horaria: document.getElementById('carga').value
    };

    try {
        const json = await requisitar('POST', dados);
        form.reset();
        mostrarMensagem(json.mensagem, false);
        await carregarLista();
    } catch (e) {
        mostrarMensagem(e.message, true);
    }
});

carregarLista().catch((e) => mostrarMensagem(e.message, true));
