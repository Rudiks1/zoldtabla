# Zöld Tábla

<b>A Tüke Busz 2025-ben megszüntette a menobusz.tukebusz.hu szolgáltatását, így az ahhoz tartozó API végpontok sem elérhetőek.</b>

Ez a PHP alapú webes alkalmazás a pécsi Tüke Busz járatainak valós idejű megfigyelésére szolgál. A projekt a Menőbusz app API-ját használva lekérdezi az aktuális érkezési adatokat, majd ezeket egy felhasználóbarát térképen vagy akár a fizikai buszmegálló-táblákat idéző felületen jeleníti meg.

## Funkciók
 - Interaktív térkép és kereső: A megállók adatainak beolvasása a Tüke Busz publikus GTFS fájljából, majd vizualizációjuk a Google Maps API segítségével. A beépített keresővel szűrhető a megállók listája.
 - Valós idejű érkezések: Egy kiválasztott megálló esetén az alkalmazás listázza az onnan induló járatokat, a végállomást és a várható érkezési időt percekben.
 - Táblanézet: A digitális utastájékoztató táblák stílusára épülő, automatikusan frissülő nézet, amely ideális külső monitorokon vagy kijelzőkön való megjelenítésre.
 - Integrált nézetl: ehetőséget biztosít 2 vagy 4 különböző buszmegálló valós idejű adatainak egyidejű megfigyelésére egyetlen felületen. (Két megálló esetén a 10-10, négy megálló esetén az 5-5 legközelebbi busz jelenik meg).
