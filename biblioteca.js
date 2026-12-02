const CHAVE_LIVROS = "biblioteca_livros";

const LIVROS_INICIAIS = [
    {
        id: "1",
        titulo: "Orgulho e Preconceito",
        autor: "Jane Austen",
        editora: "Martin Claret",
        genero: "Romance",
        classificacao: "12 anos",
        capa: "",
        emprestado: false,
        emprestimo: null
    },
    {
        id: "2",
        titulo: "O Hobbit",
        autor: "J. R. R. Tolkien",
        editora: "HarperCollins",
        genero: "Fantasia",
        classificacao: "Livre",
        capa: "",
        emprestado: false,
        emprestimo: null
    },
    {
        id: "3",
        titulo: "Duna",
        autor: "Frank Herbert",
        editora: "Aleph",
        genero: "Ficção Científica",
        classificacao: "14 anos",
        capa: "",
        emprestado: false,
        emprestimo: null
    },
    {
        id: "4",
        titulo: "O Silêncio dos Inocentes",
        autor: "Thomas Harris",
        editora: "Record",
        genero: "Suspense",
        classificacao: "16 anos",
        capa: "",
        emprestado: false,
        emprestimo: null
    },
    {
        id: "5",
        titulo: "Sapiens",
        autor: "Yuval Noah Harari",
        editora: "Companhia das Letras",
        genero: "Não Ficção",
        classificacao: "10 anos",
        capa: "",
        emprestado: false,
        emprestimo: null
    },
    {
        id: "6",
        titulo: "A Menina que Roubava Livros",
        autor: "Markus Zusak",
        editora: "Intrínseca",
        genero: "Romance",
        classificacao: "12 anos",
        capa: "",
        emprestado: true,
        emprestimo: {
            nome: "Ana Souza",
            telefone: "(11) 98765-4321",
            cpf: "123.456.789-00",
            retirada: "2026-10-10",
            devolucao: "2026-12-20"
        }
    },
    {
        id: "7",
        titulo: "Harry Potter e a Pedra Filosofal",
        autor: "J. K. Rowling",
        editora: "Rocco",
        genero: "Fantasia",
        classificacao: "Livre",
        capa: "",
        emprestado: true,
        emprestimo: {
            nome: "Carlos Lima",
            telefone: "(11) 91234-5678",
            cpf: "987.654.321-11",
            retirada: "2026-09-01",
            devolucao: "2026-09-15"
        }
    },
    {
        id: "8",
        titulo: "O Código Da Vinci",
        autor: "Dan Brown",
        editora: "Arqueiro",
        genero: "Suspense",
        classificacao: "16 anos",
        capa: "",
        emprestado: true,
        emprestimo: {
            nome: "Marina Dias",
            telefone: "(11) 99888-7766",
            cpf: "456.789.123-22",
            retirada: "2026-10-12",
            devolucao: "2026-12-26"
        }
    }
];

function carregarLivros() {
    const salvo = localStorage.getItem(CHAVE_LIVROS);
    if (!salvo) {
        localStorage.setItem(CHAVE_LIVROS, JSON.stringify(LIVROS_INICIAIS));
        return LIVROS_INICIAIS.map((livro) => ({ ...livro }));
    }
    return JSON.parse(salvo);
}

function salvarLivros(livros) {
    localStorage.setItem(CHAVE_LIVROS, JSON.stringify(livros));
}

function buscarLivro(id) {
    return carregarLivros().find((livro) => livro.id === id) || null;
}

function escaparTexto(texto) {
    return String(texto)
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;");
}

function formatarData(iso) {
    const [ano, mes, dia] = iso.split("-");
    return `${dia}/${mes}/${ano}`;
}

function statusDoEmprestimo(emprestimo) {
    const hoje = new Date();
    hoje.setHours(0, 0, 0, 0);
    const devolucao = new Date(`${emprestimo.devolucao}T00:00:00`);
    return hoje > devolucao ? "atrasado" : "no-prazo";
}

function htmlCapa(capa) {
    if (capa) {
        return `<img src="${capa}" alt="Capa do livro">`;
    }
    return "Capa do Livro";
}

function livroVisivel(livro, termo, generos) {
    const nomeOk = livro.titulo.toLowerCase().includes(termo.toLowerCase());
    const generoOk = generos.length === 0 || generos.includes(livro.genero);
    return nomeOk && generoOk;
}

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

document.addEventListener("DOMContentLoaded", () => {
    const sair = document.getElementById("link-sair");
    if (!sair) {
        return;
    }
    sair.addEventListener("click", (evento) => {
        evento.preventDefault();
        if (confirm("Tem certeza de que quer sair do sistema?")) {
            window.location.href = "telaLogin.html";
        }
    });
});
