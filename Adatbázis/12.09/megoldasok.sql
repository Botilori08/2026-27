--1. Listázd ki az összes ügyfél minden adatát az `ugyfelek` táblából!
SELECT * FROM ugyfelek;
--2. Kérdezd le a termékek nevét és árát, az ár oszlopot pedig nevezd el `egysegar`-nak (`AS`)!
SELECT termekek.nev, termekek.ar AS "egysegar" FROM termekek;
--3. Listázd ki az ügyfelelek lakóhelyeit (`varos`) ismétlődések nélkül (`DISTINCT`)!
SELECT DISTINCT ugyfelek.varos FROM ugyfelek;
--4. Rendezd a termékeket ár szerint csökkenő sorrendbe (`ORDER BY`)!
SELECT * FROM termekek ORDER BY termekek.ar DESC;
--5. Jelenítsd meg a 3 legkorábban regisztrált ügyfél nevét és regisztrációs dátumát (`LIMIT`)!
SELECT nev, regisztracio_datuma FROM ugyfelek ORDER BY 2 LIMIT 3;
--6. Számítsd ki minden terméknél a teljes készletértéket (`ar * keszlet`), és jelenítsd meg a termék neve mellett `keszletertek` néven!
SELECT termekek.nev, termekek.ar * termekek.keszlet AS "keszletertek" FROM termekek;
--7. Kérdezd le a rendelések azonosítóját, a rendelt mennyiséget és a rendelés dátumát, dátum szerint növekvő sorrendben!
SELECT rendelesek.rendeles_id, rendelesek.mennyiseg, rendelesek.rendeles_datuma FROM rendelesek ORDER BY 3;
--8. Számold meg, hány ügyfél szerepel összesen az adatbázisban (`COUNT`)!
SELECT COUNT(*) FROM ugyfelek;
--9. Kérdezd le a termékek átlagárát, valamint a legolcsóbb és a legdrágább termék árát egyetlen lekérdezésben (`AVG`, `MIN`, `MAX`)!
SELECT AVG(ar), MIN(ar), MAX(ar) FROM termekek;
--10. Csoportosítsd a termékeket kategória szerint (`GROUP BY`), és add meg, hány termék tartozik az egyes kategóriákba!
SELECT termekek.kategoria, COUNT(*) FROM termekek GROUP BY 1;


--1. Listázd ki minden rendelés azonosítóját, a rendelés dátumát és a megrendelő ügyfél nevét!
SELECT rendelesek.rendeles_id, rendelesek.rendeles_datuma, ugyfelek.nev FROM rendelesek JOIN ugyfelek ON rendelesek.ugyfel_id = ugyfelek.ugyfel_id;
--2. Jelenítsd meg minden rendeléshez a rendelt termék nevét és a rendelt mennyiséget!
SELECT termekek.nev, rendelesek.mennyiseg FROM rendelesek JOIN termekek ON rendelesek.termek_id = termekek.termek_id;
--3. Listázd ki azokat az ügyfeleket (név, város), akik már adtak le legalább egy rendelést (ismétlődések nélkül)!
SELECT DISTINCT ugyfelek.nev, ugyfelek.varos FROM ugyfelek JOIN rendelesek ON ugyfelek.ugyfel_id = rendelesek.ugyfel_id;
--4. Kérdezd le az összes ügyfél nevét és a rendeléseik azonosítóját – azokat az ügyfeleket is jelenítsd meg, akik még egyszer sem rendeltek (`LEFT JOIN`)!

--5. Melyik termékekből nem rendeltek még egyetlen darabot sem? (Használj `LEFT JOIN`-t a `termekek` és `rendelesek` táblák között!)

--6. Számold meg, hogy az egyes ügyfelek hány rendelést adtak le összesen (ügyfél neve és a rendelések száma)!

--7. Listázd ki, hogy az egyes termékekből összesen hány darabot rendeltek eddig (termék neve és az összes rendelt mennyiség)!

--8. Jelenítsd meg minden rendelésnél a rendelés azonosítóját, a termék nevét, egységárát, a rendelt mennyiséget és a tétel végösszegét (`ar * mennyiseg`)!

--9. Kérdezd le a budapesti ügyfelek által leadott rendelések azonosítóját és dátumát!

--10. Mely ügyfelek írtak megjegyzést a rendelésükhöz? Listázd ki az ügyfél nevét és a megjegyzés szövegét!
