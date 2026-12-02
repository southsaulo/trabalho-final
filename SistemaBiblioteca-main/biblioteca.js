function configurarFiltros(container, aoMudar) {
    const selecionados = new Set();
    const botoes = [...container.querySelectorAll(".filtro-btn")];
    const botaoTodos = botoes.find((botao) => botao.dataset.genero === "todos");

    botoes.forEach((botao) => {
        botao.addEventListener("click", () => {
            const genero = botao.dataset.genero;
            if (genero === "todos") {
                selecionados.clear();
                botoes.forEach((item) => item.classList.remove("ativo"));
                botaoTodos.classList.add("ativo");
            } else {
                botaoTodos.classList.remove("ativo");
                if (selecionados.has(genero)) {
                    selecionados.delete(genero);
                    botao.classList.remove("ativo");
                } else {
                    selecionados.add(genero);
                    botao.classList.add("ativo");
                }
                if (selecionados.size === 0) {
                    botaoTodos.classList.add("ativo");
                }
            }
            aoMudar();
        });
    });

    return {
        generos() {
            return [...selecionados];
        }
    };
}

function aplicarBusca(termo, generos) {
    const cartoes = [...document.querySelectorAll(".cartao-livro")];
    let visiveis = 0;

    cartoes.forEach((cartao) => {
        const titulo = cartao.dataset.titulo || "";
        const genero = cartao.dataset.genero || "";
        const nomeOk = titulo.toLowerCase().includes(termo.toLowerCase());
        const generoOk = generos.length === 0 || generos.includes(genero);
        const mostra = nomeOk && generoOk;
        cartao.hidden = !mostra;
        if (mostra) {
            visiveis += 1;
        }
    });

    const mensagem = document.getElementById("mensagem-vazia");
    if (mensagem) {
        mensagem.hidden = visiveis !== 0;
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const sair = document.getElementById("link-sair");
    if (!sair) {
        return;
    }
    sair.addEventListener("click", (evento) => {
        if (!confirm("Tem certeza de que quer sair do sistema?")) {
            evento.preventDefault();
        }
    });
});
