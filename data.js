const participantes = [
  "Luiz", "Murilo", "Cuca", "Rodrigo", "Vitor",
  "M. Opis", "Matheus", "Ademilson", "Rennan", "Gustavo", "Bull\u00E9", "Alessandro"
];

function palpites(casa, fora) {
  return {
    Luiz: { casa: casa[0], fora: fora[0] },
    Murilo: { casa: casa[1], fora: fora[1] },
    Cuca: { casa: casa[2], fora: fora[2] },
    Rodrigo: { casa: casa[3], fora: fora[3] },
    Vitor: { casa: casa[4], fora: fora[4] },
    "M. Opis": { casa: casa[5], fora: fora[5] },
    Matheus: { casa: casa[6], fora: fora[6] },
    Ademilson: { casa: casa[7], fora: fora[7] },
    Rennan: { casa: casa[8], fora: fora[8] },
    Gustavo: { casa: casa[9], fora: fora[9] },
    "Bull\u00E9": { casa: casa[10], fora: fora[10] },
    Alessandro: { casa: casa[11], fora: fora[11] }
  };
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
        palpites: palpitesVazios()
      },
      {
        timeCasa: "Pa\u00EDses Baixos",
        timeFora: "Marrocos",
        data: "2026-06-29",
        horario: "22h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: "Fran\u00E7a",
        timeFora: "Su\u00E9cia",
        data: "2026-06-30",
        horario: "18h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: "B\u00E9lgica",
        timeFora: "Senegal",
        data: "2026-07-01",
        horario: "17h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: "Estados Unidos",
        timeFora: "B\u00F3snia e Herzegovina",
        data: "2026-07-01",
        horario: "21h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: "Espanha",
        timeFora: "\u00C1ustria",
        data: "2026-07-02",
        horario: "16h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: "Portugal",
        timeFora: "Cro\u00E1cia",
        data: "2026-07-02",
        horario: "20h",
        palpites: palpitesVazios()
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
        palpites: palpitesVazios()
      },
      {
        timeCasa: "Costa do Marfim",
        timeFora: "Noruega",
        data: "2026-06-30",
        horario: "14h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: "M\u00E9xico",
        timeFora: "Equador",
        data: "2026-06-30",
        horario: "22h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: "Inglaterra",
        timeFora: "RD Congo",
        data: "2026-07-01",
        horario: "13h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: "Su\u00ED\u00E7a",
        timeFora: "Arg\u00E9lia",
        data: "2026-07-03",
        horario: "00h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: "Austr\u00E1lia",
        timeFora: "Egito",
        data: "2026-07-03",
        horario: "15h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: "Argentina",
        timeFora: "Cabo Verde",
        data: "2026-07-03",
        horario: "19h",
        palpites: palpitesVazios()
      },
      {
        timeCasa: "Col\u00F4mbia",
        timeFora: "Gana",
        data: "2026-07-03",
        horario: "22h30",
        palpites: palpitesVazios()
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
