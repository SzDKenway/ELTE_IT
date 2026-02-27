const Char_Div = document.querySelector("#Char_Div");

function CharaterCreator(type, innerText) {
    let name = document.createElement(type); // Dinamikusan hozok létre HTML elemet
    name.innerText = innerText; // A létrehozott elem szövegének beállítása
    return name;
}
//----------------------------CHECK THIS!----------------------------------------------
for (const char in characters) {
    let ul = CharaterCreator("ul", "");
    let name = CharaterCreator("li", characters[char].name);
    let species = CharaterCreator("li", characters[char].species);
    let role = CharaterCreator("li", characters[char].role);
    let table = CharaterCreator("table", ""); // Képességek táblázata
    let table2 = CharaterCreator("table", ""); // Film megjelenések táblázata

    ul.append(name, species, role, table, table2);

    // **1. Táblázat: Képességek**
    let tr = document.createElement("tr"); // Table row (sor létrehozása)
    for (const skill of characters[char].skills) {
        let td = CharaterCreator("td", skill); // Cellák létrehozása
        tr.appendChild(td);
    }
    table.appendChild(tr);

    // **2. Táblázat: Film megjelenések**
    let tr2 = document.createElement("tr"); // Helyes táblázatsor létrehozása
    for (const episode in characters[char].appearances) {
        let td2 = CharaterCreator("td", `${episode}: ${characters[char].appearances[episode]}`);
        tr2.appendChild(td2);
    }
    table2.appendChild(tr2);

    // Hozzáadás az oldalhoz
    Char_Div.appendChild(ul);
}
