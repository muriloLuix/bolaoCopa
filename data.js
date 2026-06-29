const participantes = [
  "Luiz", "Murilo", "Cuca", "Rodrigo", "Matheus", "Ademilson", "Rennan", "Gustavo"
];

function palpites(casa, fora) {
  const p = {};
  participantes.forEach((nome, i) => {
    p[nome] = { casa: casa[i], fora: fora[i] };
  });
  return p;
}

function palpitesVazios() {
  return palpites(
    Array(participantes.length).fill(null),
    Array(participantes.length).fill(null)
  );
}

const chaves = {
  A: {
    times: [
      { nome: "\u00C1frica do Sul", bandeira: "za" },
      { nome: "Canad\u00E1", bandeira: "ca" },
      { nome: "Alemanha", bandeira: "de" },
      { nome: "Paraguai", bandeira: "py" },
      { nome: "Pa\u00EDses Baixos", bandeira: "nl" },
      { nome: "Marrocos", bandeira: "ma" },
      { nome: "Fran\u00E7a", bandeira: "fr" },
      { nome: "Su\u00E9cia", bandeira: "se" },
      { nome: "B\u00E9lgica", bandeira: "be" },
      { nome: "Senegal", bandeira: "sn" },
      { nome: "Estados Unidos", bandeira: "us" },
      { nome: "B\u00F3snia e Herzegovina", bandeira: "ba" },
      { nome: "Espanha", bandeira: "es" },
      { nome: "\u00C1ustria", bandeira: "at" },
      { nome: "Portugal", bandeira: "pt" },
      { nome: "Cro\u00E1cia", bandeira: "hr" }
    ],
    avos16: [
      {
        timeCasa: "\u00C1frica do Sul",
        timeFora: "Canad\u00E1",
        data: "2026-06-28",
        horario: "16h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: "Alemanha",
        timeFora: "Paraguai",
        data: "2026-06-29",
        horario: "17h30",
        palpites: palpites(
          [1, 6, 2, 3, 3, 4, 3, 3],
          [0, 0, 0, 0, 0, 0, 1, 0]
        )
      },
      {
        timeCasa: "Pa\u00EDses Baixos",
        timeFora: "Marrocos",
        data: "2026-06-29",
        horario: "22h",
        palpites: palpites(
          [2, 2, 2, 2, 3, 2, 2, 1],
          [1, 2, 2, 1, 1, 1, 1, 1]
        )
      },
      {
        timeCasa: "Fran\u00E7a",
        timeFora: "Su\u00E9cia",
        data: "2026-06-30",
        horario: "18h",
        palpites: palpites(
          [2, 4, 2, 3, 2, 3, 4, 3],
          [0, 1, 0, 0, 0, 0, 0, 0]
        )
      },
      {
        timeCasa: "B\u00E9lgica",
        timeFora: "Senegal",
        data: "2026-07-01",
        horario: "17h",
        palpites: palpites(
          [0, 1, 1, 0, 2, 3, 1, 1],
          [1, 3, 2, 2, 0, 2, 2, 2]
        )
      },
      {
        timeCasa: "Estados Unidos",
        timeFora: "B\u00F3snia e Herzegovina",
        data: "2026-07-01",
        horario: "21h",
        palpites: palpites(
          [1, 2, 2, 2, 2, 1, 2, 1],
          [1, 1, 1, 0, 1, 0, 1, 0]
        )
      },
      {
        timeCasa: "Espanha",
        timeFora: "\u00C1ustria",
        data: "2026-07-02",
        horario: "16h",
        palpites: palpites(
          [3, 4, 1, 1, 3, 2, 3, 3],
          [0, 0, 0, 0, 0, 0, 1, 0]
        )
      },
      {
        timeCasa: "Portugal",
        timeFora: "Cro\u00E1cia",
        data: "2026-07-02",
        horario: "20h",
        palpites: palpites(
          [1, 2, 1, 1, 2, 2, 2, 2],
          [0, 1, 0, 2, 1, 1, 1, 2]
        )
      }
    ],
    oitavas: [
      {
        timeCasa: null,
        timeFora: null,
        data: "2026-07-04",
        horario: "14h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: null,
        timeFora: null,
        data: "2026-07-04",
        horario: "18h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: null,
        timeFora: null,
        data: "2026-07-06",
        horario: "16h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: null,
        timeFora: null,
        data: "2026-07-06",
        horario: "21h",
        palpites: palpitesVazios()
      }
    ],
    quartas: [
      {
        timeCasa: null,
        timeFora: null,
        data: "2026-07-09",
        horario: "17h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: null,
        timeFora: null,
        data: "2026-07-10",
        horario: "16h",
        palpites: palpitesVazios()
      }
    ],
    semifinais: [
      {
        timeCasa: null,
        timeFora: null,
        data: "2026-07-14",
        horario: "16h",
        palpites: palpitesVazios()
      }
    ]
  },
  B: {
    times: [
      { nome: "Brasil", bandeira: "br" },
      { nome: "Jap\u00E3o", bandeira: "jp" },
      { nome: "Costa do Marfim", bandeira: "ci" },
      { nome: "Noruega", bandeira: "no" },
      { nome: "M\u00E9xico", bandeira: "mx" },
      { nome: "Equador", bandeira: "ec" },
      { nome: "Inglaterra", bandeira: "gb-eng" },
      { nome: "RD Congo", bandeira: "cd" },
      { nome: "Su\u00ED\u00E7a", bandeira: "ch" },
      { nome: "Arg\u00E9lia", bandeira: "dz" },
      { nome: "Austr\u00E1lia", bandeira: "au" },
      { nome: "Egito", bandeira: "eg" },
      { nome: "Argentina", bandeira: "ar" },
      { nome: "Cabo Verde", bandeira: "cv" },
      { nome: "Col\u00F4mbia", bandeira: "co" },
      { nome: "Gana", bandeira: "gh" }
    ],
    avos16: [
      {
        timeCasa: "Brasil",
        timeFora: "Jap\u00E3o",
        data: "2026-06-29",
        horario: "14h",
        palpites: palpites(
          [2, 3, 1, 1, 5, 3, 3, 2],
          [1, 1, 2, 0, 1, 1, 2, 0]
        )
      },
      {
        timeCasa: "Costa do Marfim",
        timeFora: "Noruega",
        data: "2026-06-30",
        horario: "14h",
        palpites: palpites(
          [0, 2, 1, 3, 1, 0, 1, 1],
          [2, 4, 3, 0, 2, 3, 2, 2]
        )
      },
      {
        timeCasa: "M\u00E9xico",
        timeFora: "Equador",
        data: "2026-06-30",
        horario: "22h",
        palpites: palpites(
          [0, 1, 2, 2, 1, 2, 1, 1],
          [0, 3, 1, 1, 0, 1, 2, 2]
        )
      },
      {
        timeCasa: "Inglaterra",
        timeFora: "RD Congo",
        data: "2026-07-01",
        horario: "13h",
        palpites: palpites(
          [1, 4, 3, 1, 2, 4, 3, 3],
          [0, 1, 1, 0, 0, 0, 0, 0]
        )
      },
      {
        timeCasa: "Su\u00ED\u00E7a",
        timeFora: "Arg\u00E9lia",
        data: "2026-07-03",
        horario: "00h",
        palpites: palpites(
          [0, 2, 2, 0, 2, 1, 2, 2],
          [0, 0, 1, 1, 0, 0, 0, 1]
        )
      },
      {
        timeCasa: "Austr\u00E1lia",
        timeFora: "Egito",
        data: "2026-07-03",
        horario: "15h",
        palpites: palpites(
          [0, 0, 1, 1, 1, 2, 0, 1],
          [1, 1, 1, 0, 3, 1, 1, 2]
        )
      },
      {
        timeCasa: "Argentina",
        timeFora: "Cabo Verde",
        data: "2026-07-03",
        horario: "19h",
        palpites: palpites(
          [2, 4, 1, 2, 4, 4, 4, 3],
          [0, 0, 1, 0, 0, 0, 0, 1]
        )
      },
      {
        timeCasa: "Col\u00F4mbia",
        timeFora: "Gana",
        data: "2026-07-03",
        horario: "22h30",
        palpites: palpites(
          [1, 3, 2, 3, 2, 1, 3, 2],
          [0, 2, 1, 2, 0, 1, 1, 1]
        )
      }
    ],
    oitavas: [
      {
        timeCasa: null,
        timeFora: null,
        data: "2026-07-05",
        horario: "17h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: null,
        timeFora: null,
        data: "2026-07-05",
        horario: "21h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: null,
        timeFora: null,
        data: "2026-07-07",
        horario: "13h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: null,
        timeFora: null,
        data: "2026-07-07",
        horario: "17h",
        palpites: palpitesVazios()
      }
    ],
    quartas: [
      {
        timeCasa: null,
        timeFora: null,
        data: "2026-07-11",
        horario: "18h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: null,
        timeFora: null,
        data: "2026-07-11",
        horario: "22h",
        palpites: palpitesVazios()
      }
    ],
    semifinais: [
      {
        timeCasa: null,
        timeFora: null,
        data: "2026-07-15",
        horario: "16h",
        palpites: palpitesVazios()
      }
    ]
  }
};
