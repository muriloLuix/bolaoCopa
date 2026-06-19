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

const grupos = {
  C: {
    times: [
      { nome: "Brasil", bandeira: "br" },
      { nome: "Marrocos", bandeira: "ma" },
      { nome: "Haiti", bandeira: "ht" },
      { nome: "Esc\u00F3cia", bandeira: "gb-sct" }
    ],
    jogos: [
      {
        timeCasa: "Brasil",
        timeFora: "Marrocos",
        data: "2026-06-13",
        horario: "19h",
        palpites: palpites(
          [2, 1, 1, 1, 2, 1, 2, 2, 2, 2, 2, 1],
          [1, 1, 1, 0, 1, 2, 1, 1, 1, 0, 1, 0]
        )
      },
      {
        timeCasa: "Brasil",
        timeFora: "Haiti",
        data: "2026-06-19",
        horario: "21h30",
        palpites: palpites(
          [4, 3, 3, 2, 5, 2, 3, 3, 3, 3, 3, 2],
          [0, 0, 1, 0, 2, 1, 1, 0, 0, 0, 0, 0]
        )
      },
      {
        timeCasa: "Brasil",
        timeFora: "Esc\u00F3cia",
        data: "2026-06-24",
        horario: "19h",
        palpites: palpites(
          [2, 2, 2, 3, 2, 3, 2, 1, 2, 2, 2, 2],
          [0, 0, 1, 1, 2, 1, 0, 0, 0, 0, 1, 0]
        )
      },
      {
        timeCasa: "Marrocos",
        timeFora: "Haiti",
        data: "2026-06-24",
        horario: "19h",
        palpites: palpites(
          [3, 2, 3, 4, 3, 2, 4, 0, 2, 1, 2, 3],
          [1, 0, 1, 0, 1, 0, 1, 0, 0, 0, 0, 0]
        )
      },
      {
        timeCasa: "Marrocos",
        timeFora: "Esc\u00F3cia",
        data: "2026-06-19",
        horario: "19h",
        palpites: palpites(
          [1, 2, 2, 2, 2, 3, 2, 2, 1, 2, 1, 2],
          [0, 1, 1, 1, 0, 1, 0, 1, 0, 0, 1, 0]
        )
      },
      {
        timeCasa: "Haiti",
        timeFora: "Esc\u00F3cia",
        data: "2026-06-13",
        horario: "22h",
        palpites: palpites(
          [0, 0, 1, 1, 0, 0, 2, 0, 0, 0, 1, 1],
          [2, 2, 2, 3, 3, 2, 1, 1, 1, 0, 1, 1]
        )
      }
    ]
  },
  I: {
    times: [
      { nome: "Fran\u00E7a", bandeira: "fr" },
      { nome: "Senegal", bandeira: "sn" },
      { nome: "Noruega", bandeira: "no" },
      { nome: "Iraque", bandeira: "iq" }
    ],
    jogos: [
      {
        timeCasa: "Fran\u00E7a",
        timeFora: "Senegal",
        data: "2026-06-16",
        horario: "16h",
        palpites: palpites(
          [2, 2, 1, 2, 3, 3, 2, 2, 3, 2, 2, 1],
          [1, 1, 1, 0, 1, 1, 0, 1, 1, 0, 1, 0]
        )
      },
      {
        timeCasa: "Fran\u00E7a",
        timeFora: "Noruega",
        data: "2026-06-26",
        horario: "16h",
        palpites: palpites(
          [1, 2, 2, 1, 1, 2, 2, 2, 2, 0, 2, 2],
          [0, 1, 2, 0, 1, 1, 1, 1, 1, 1, 1, 1]
        )
      },
      {
        timeCasa: "Fran\u00E7a",
        timeFora: "Iraque",
        data: "2026-06-22",
        horario: "18h",
        palpites: palpites(
          [2, 3, 4, 0, 5, 4, 3, 3, 4, 2, 3, 2],
          [0, 0, 0, 1, 1, 0, 0, 0, 0, 0, 0, 0]
        )
      },
      {
        timeCasa: "Senegal",
        timeFora: "Noruega",
        data: "2026-06-22",
        horario: "21h",
        palpites: palpites(
          [0, 1, 1, 1, 1, 1, 2, 1, 0, 0, 1, 0],
          [1, 1, 2, 2, 1, 2, 2, 1, 1, 1, 1, 1]
        )
      },
      {
        timeCasa: "Senegal",
        timeFora: "Iraque",
        data: "2026-06-26",
        horario: "16h",
        palpites: palpites(
          [2, 2, 3, 3, 2, 2, 1, 2, 2, 0, 2, 1],
          [1, 0, 1, 0, 0, 1, 0, 0, 0, 0, 0, 0]
        )
      },
      {
        timeCasa: "Noruega",
        timeFora: "Iraque",
        data: "2026-06-16",
        horario: "19h",
        palpites: palpites(
          [3, 2, 3, 1, 2, 2, 3, 2, 2, 1, 1, 2],
          [1, 0, 0, 1, 0, 0, 0, 0, 0, 0, 1, 0]
        )
      }
    ]
  }
};
