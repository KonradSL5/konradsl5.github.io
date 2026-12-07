const pozycjaHTML = `<input type="text" />
  <input type="text" />
  <input type="text" inputmode="numeric" pattern="\\d+(?:[\\.,]\\d+)?" />
  <input type="text" inputmode="numeric" pattern="\\d+(?:[\\.,]\\d+)?" />
  <select>
    <option value="23">23%</option>
    <option value="8">8%</option>
    <option value="5">5%</option>
    <option value="0">0%</option>
    <option value="-1">zw.</option>
  </select>
  <button class="usun" type="button">Usuń</button>
  `;

const form = /** @type {HTMLFormElement}*/ (document.getElementById("formularz"));
if (!form) throw new Error("Brak formularza!");
const tabela = form.querySelector("#tabela");
if (!tabela) throw new Error("Brak tabeli!");

const statusElem = /** @type {HTMLParagraphElement} */ (document.getElementById('status'));

/** @param {string} string */
function parseNumber(string) {
  return Number(string.replace(/,/, "."));
}

/** @param {Element} tabela */
function nowaPozycja(tabela) {
  const pozycja = document.createElement("div");
  pozycja.classList.add("pozycja");
  pozycja.innerHTML = pozycjaHTML;
  pozycja.querySelector("button.usun")?.addEventListener("click", (event) => {
    pozycja.remove();
  });
  tabela.appendChild(pozycja);
}

nowaPozycja(tabela);

document.getElementById("add-new")?.addEventListener("click", (event) => {
  nowaPozycja(tabela);
});

form.addEventListener("submit", (event) => {
  event.preventDefault();
  /** @type {Formularz} */
  const obj = {
    // "csrf-token": token?.toString() ?? "",
    towary: [],
  };

  /** @type {NodeListOf<HTMLDivElement>} */
  const towary = form.querySelectorAll(".pozycja");
  for (const towar of towary) {
    const children = towar.children;
    const nazwa = /** @type {HTMLInputElement} */ (children[0]);
    const miara = /** @type {HTMLInputElement} */ (children[1]);
    const ilosc = /** @type {HTMLInputElement} */ (children[2]);
    const cena = /** @type {HTMLInputElement} */ (children[3]);
    const podatek = /** @type {HTMLSelectElement} */ (children[4]);

    obj.towary.push({
      nazwa: nazwa.value,
      miara: miara.value,
      ilosc: parseNumber(ilosc.value),
      cena: parseNumber(cena.value),
      podatek: parseNumber(podatek.value),
    });
  }

  sendAndWaitForForm(obj)
});

/**
 * @param {Formularz} jsonObject
 */
async function sendAndWaitForForm(jsonObject) {
  const response = await fetch("./generator.php", {
    method: "POST",
    headers: {"Content-Type": "application/json"},
    body: JSON.stringify(jsonObject),
  });
  if (response.status == 403) {
    statusElem.textContent = "Błąd: " + response.statusText;
  } else {
    const parser = new DOMParser();
    const doc = parser.parseFromString(await response.text(), 'text/html');
    const docFaktura = doc.getElementById("faktura");
    if (docFaktura == null) throw new Error("Brak faktury");
    document.getElementById("faktura")?.replaceWith(docFaktura);
  }
}

/** @typedef {{
 * nazwa: string,
 * miara: string,
 * ilosc: number,
 * cena: number,
 * podatek: number
 * }} Towar */

/** @typedef {{
 * towary: Towar[]
 * }} Formularz */
