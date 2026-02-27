# JavaScript - Csoport ZH
## Cél  
Ebben a feladatban egy interaktív **Bevásárlólista** kezelőt kell létrehozni JavaScript segítségével. A cél a **HTML generálás, tömbfüggvények, eseménykezelés és eseménydelegálás** gyakorlása egy eredeti és akciós árakat tartalmazó bevásárlólistán keresztül.  

---

## Funkciók és Követelmények  

**1. Bevásárlólista dinamikus megjelenítése**  
   - A lista előre betöltött elemekkel rendelkezik.  
   - Minden termék tartalmazza:  
     - **Termék nevét és kategóriáját**  
     - **Eredeti árat**  
     - **Akciós árat (ha van)**
   - A listaelemeket `createElement` segítségével kell létrehozni, **innerHTML használata tilos**!  

**2. Termékek áthúzása (vizuális megjelölés)**  
   - A termék sorra kattintva **áthúzásra kerül** az elem a `crossed` osztály segítségével.  
   - Ez az állapot **csak vizuális**, és nem módosítja az adatokat.    
   - **Ne adj külön eseményfigyelőt minden egyes elemhez**.  
   - Használd a megadott **`delegate` függvényt** az eseménydelegálás kezelésére.

**3. Összesített árak és kedvezmények kiszámítása**  
   - **Összesített eredeti ár** (az összes termék eredeti árának összege).  
   - **Összesített akciós ár** (az akciós árak összege, ha elérhető, különben az eredeti ár).  
   - **Összesített kedvezmény százalékosan**, számítása:  
     ```
     ((Összesített eredeti ár - Összesített akciós ár) / Összesített eredeti ár) * 100
     ```  
   - **Legnagyobb kedvezmény százalékban** az összes termék közül. 

---

## Induló Fájlok  
A projekt a következő fájlokból áll:  
**index.html** → Az oldal szerkezete, amely tartalmazza a bevásárlólistát.  
**style.css** → Az alapvető stílusok a bevásárlólistához.  
**index.js** → A JavaScript logika a lista és a számítások kezelésére.  

---
**Sok sikert és jó kódolást!**