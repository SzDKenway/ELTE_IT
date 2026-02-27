const refreshButton = document.querySelector('#refresh')
const filterInput = document.querySelector('#filter')
const table = document.querySelector('table')

/**
 * Egy HTML tábla tartalmát frissíti aszinkron módon, a szerverről szűrt adatokat lekérve.
 * - GET kérést küld a 'table.php' címre az aktuális szűrőértékkel.
 * - Feldolgozza a JSON választ, és frissíti a tábla sorait.
 * - Megőrzi a tábla fejléceit (<thead>), csak a törzs sorait törli.
 * - Az új adatokat soronként hozzáadja a táblához.
 *
 * Feltételezi a következő globális változók létezését:
 *   - `table`: Az a HTMLTableElement, amelyet frissíteni kell.
 *   - `filterInput`: Egy input elem, amelynek értéke a szűrő paraméter.
 *
 * @async
 * @function
 * @returns {Promise<void>} Akkor teljesül, ha a tábla frissült.
 */
async function refreshTable() {
    if (!table) return; // Ensure table exists

    let resp = await fetch('table.php?filter=' + encodeURIComponent(filterInput.value))
    let data = await resp.json()

    // Preserve thead if present, only clear tbody or rows after thead
    const thead = table.querySelector('thead');
    if (thead) {
        // Remove all rows except thead
        while (table.rows.length > 1) {
            table.deleteRow(1);
        }
    } else {
        table.innerHTML = '';
    }

    data.forEach(row => {
        let tr = document.createElement('tr')
        for (const field in row) {
            let td = document.createElement('td')
            td.textContent = row[field]
            tr.appendChild(td)
        }
        table.appendChild(tr)
    });
}

refreshButton.addEventListener('click', refreshTable)
filterInput.addEventListener('input', refreshTable)