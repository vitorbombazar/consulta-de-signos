
/* ========================================
   1. INFORMAÇÕES DOS SIGNOS
======================================== */

const signos = {
    "Áries": {
        simbolo: "♈",
        periodo: "21/03 a 20/04",
        descricao: "Na tradição astrológica, Áries é associado à iniciativa, coragem e energia."
    },

    "Touro": {
        simbolo: "♉",
        periodo: "21/04 a 20/05",
        descricao: "Na tradição astrológica, Touro é associado à estabilidade, persistência e determinação."
    },

    "Gêmeos": {
        simbolo: "♊",
        periodo: "21/05 a 20/06",
        descricao: "Na tradição astrológica, Gêmeos é associado à comunicação, curiosidade e versatilidade."
    },

    "Câncer": {
        simbolo: "♋",
        periodo: "21/06 a 22/07",
        descricao: "Na tradição astrológica, Câncer é associado à sensibilidade, cuidado e imaginação."
    },

    "Leão": {
        simbolo: "♌",
        periodo: "23/07 a 22/08",
        descricao: "Na tradição astrológica, Leão é associado à criatividade, confiança e generosidade."
    },

    "Virgem": {
        simbolo: "♍",
        periodo: "23/08 a 22/09",
        descricao: "Na tradição astrológica, Virgem é associado à organização, atenção e praticidade."
    },

    "Libra": {
        simbolo: "♎",
        periodo: "23/09 a 22/10",
        descricao: "Na tradição astrológica, Libra é associado ao equilíbrio, diplomacia e harmonia."
    },

    "Escorpião": {
        simbolo: "♏",
        periodo: "23/10 a 21/11",
        descricao: "Na tradição astrológica, Escorpião é associado à intensidade, determinação e profundidade."
    },

    "Sagitário": {
        simbolo: "♐",
        periodo: "22/11 a 21/12",
        descricao: "Na tradição astrológica, Sagitário é associado à aventura, liberdade e otimismo."
    },

    "Capricórnio": {
        simbolo: "♑",
        periodo: "22/12 a 20/01",
        descricao: "Na tradição astrológica, Capricórnio é associado à disciplina, responsabilidade e persistência."
    },

    "Aquário": {
        simbolo: "♒",
        periodo: "21/01 a 19/02",
        descricao: "Na tradição astrológica, Aquário é associado à originalidade, independência e inovação."
    },

    "Peixes": {
        simbolo: "♓",
        periodo: "20/02 a 20/03",
        descricao: "Na tradição astrológica, Peixes é associado à imaginação, sensibilidade e criatividade."
    }
};


/* ========================================
   2. SELEÇÃO DOS ELEMENTOS HTML
======================================== */

// Botões dos signos
const botoesSignos = document.querySelectorAll(".card-signo");

// Elementos do painel
const painel = document.getElementById("painel-signo");
const simbolo = document.getElementById("painel-simbolo");
const nome = document.getElementById("painel-nome");
const periodo = document.getElementById("painel-periodo");
const descricao = document.getElementById("painel-descricao");

// Botão de fechar
const botaoFechar = document.getElementById("fechar-painel");


/* ========================================
   3. VERIFICAÇÃO DOS ELEMENTOS
======================================== */

if (
    painel &&
    simbolo &&
    nome &&
    periodo &&
    descricao &&
    botaoFechar &&
    botoesSignos.length > 0
) {

    /* ========================================
       4. EVENTO DE CLIQUE NOS SIGNOS
    ======================================== */

    botoesSignos.forEach(function(botao) {

        botao.addEventListener("click", function() {

            // Identifica o signo selecionado
            const signoEscolhido = botao.dataset.signo;

            // Busca as informações do signo
            const informacoes = signos[signoEscolhido];

            // Verifica se o signo existe no cadastro
            if (!informacoes) {
                return;
            }

            // Remove a seleção dos outros cartões
            botoesSignos.forEach(function(outroBotao) {
                outroBotao.classList.remove("selecionado");
            });

            // Destaca o cartão escolhido
            botao.classList.add("selecionado");

            // Preenche as informações do painel
            simbolo.textContent = informacoes.simbolo;
            nome.textContent = signoEscolhido;
            periodo.textContent = "Período: " + informacoes.periodo;
            descricao.textContent = informacoes.descricao;

            // Exibe o painel
            painel.hidden = false;

        });

    });


    /* ========================================
       5. EVENTO PARA FECHAR O PAINEL
    ======================================== */

    botaoFechar.addEventListener("click", function() {

        painel.hidden = true;

    });

}
