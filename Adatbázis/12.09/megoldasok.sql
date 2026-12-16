--1 táblás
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

--2 táblás
--1. Listázd ki minden rendelés azonosítóját, a rendelés dátumát és a megrendelő ügyfél nevét!
SELECT rendelesek.rendeles_id, rendelesek.rendeles_datuma, ugyfelek.nev FROM rendelesek JOIN ugyfelek ON rendelesek.ugyfel_id = ugyfelek.ugyfel_id;
--2. Jelenítsd meg minden rendeléshez a rendelt termék nevét és a rendelt mennyiséget!
SELECT termekek.nev, rendelesek.mennyiseg FROM rendelesek JOIN termekek ON rendelesek.termek_id = termekek.termek_id;
--3. Listázd ki azokat az ügyfeleket (név, város), akik már adtak le legalább egy rendelést (ismétlődések nélkül)!
SELECT ugyfelek.nev, ugyfelek.varos FROM ugyfelek JOIN rendelesek ON ugyfelek.ugyfel_id = rendelesek.ugyfel_id GROUP BY ugyfelek.ugyfel_id;
--4. Kérdezd le az összes ügyfél nevét és a rendeléseik azonosítóját – azokat az ügyfeleket is jelenítsd meg, akik még egyszer sem rendeltek (`LEFT JOIN`)!
SELECT ugyfelek.nev, rendelesek.rendeles_id FROM ugyfelek LEFT JOIN rendelesek ON ugyfelek.ugyfel_id = rendelesek.ugyfel_id;
--5. Melyik termékekből nem rendeltek még egyetlen darabot sem? (Használj `LEFT JOIN`-t a `termekek` és `rendelesek` táblák között!)
SELECT termekek.nev FROM  rendelesek LEFT JOIN termekek ON rendelesek.termek_id = termekek.termek_id;
--6. Számold meg, hogy az egyes ügyfelek hány rendelést adtak le összesen (ügyfél neve és a rendelések száma)!
SELECT ugyfelek.nev, COUNT(*) AS "rendelések száma" FROM ugyfelek JOIN rendelesek ON ugyfelek.ugyfel_id = rendelesek.ugyfel_id GROUP BY 1;
--7. Listázd ki, hogy az egyes termékekből összesen hány darabot rendeltek eddig (termék neve és az összes rendelt mennyiség)!
SELECT termekek.nev, SUM(rendelesek.mennyiseg) AS "összes rendelt mennyiség" FROM termekek JOIN rendelesek ON termekek.termek_id = rendelesek.termek_id GROUP BY 1;
--8. Jelenítsd meg minden rendelésnél a rendelés azonosítóját, a termék nevét, egységárát, a rendelt mennyiséget és a tétel végösszegét (`ar * mennyiseg`)!
SELECT rendelesek.rendeles_id, termekek.nev, termekek.ar, termekek.keszlet, termekek.ar * termekek.keszlet AS "vegosszeg" FROM rendelesek JOIN termekek ON rendelesek.termek_id = termekek.termek_id;
--9. Kérdezd le a budapesti ügyfelek által leadott rendelések azonosítóját és dátumát!
SELECT rendelesek.rendeles_id, rendelesek.rendeles_datuma FROM rendelesek JOIN ugyfelek ON rendelesek.ugyfel_id = ugyfelek.ugyfel_id WHERE ugyfelek.varos = "Budapest";
--10. Mely ügyfelek írtak megjegyzést a rendelésükhöz? Listázd ki az ügyfél nevét és a megjegyzés szövegét!
SELECT ugyfelek.nev, rendelesek.megjegyzes FROM ugyfelek JOIN rendelesek ON ugyfelek.ugyfel_id = rendelesek.ugyfel_id WHERE rendelesek.megjegyzes IS NOT NULL;

--3 táblás
--1. Listázd ki minden rendeléshez a megrendelő ügyfél nevét, a rendelt termék nevét, a mennyiséget és a rendelés dátumát!

--2. Jelenítsd meg minden rendelésnél az ügyfél nevét, a termék nevét, valamint a tétel teljes összegét (`ar * mennyiseg`)!

--3. Listázd ki, hogy az egyes ügyfelek mely termékkategóriákból vásároltak (ügyfél neve, kategória – ismétlődések nélkül)!

--4. Mely ügyfelek rendeltek „Elektronika” kategóriájú terméket? Add meg az ügyfél nevét és a termék nevét!

--5. Számítsd ki ügyfelenként, hogy összesen mekkora értékben vásároltak eddig (ügyfél neve és teljes költés, csökkenő sorrendben)!

--6. Listázd ki, hogy városonként összesen hány darab terméket rendeltek az ügyfelek!

--7. Melyik termékeket rendelte meg „Kiss Anna”? Jelenítsd meg a termék nevét, kategóriáját és a rendelt mennyiséget!

--8. Kérdezd le azokat a rendeléseket (ügyfél neve, termék neve, rendelés dátuma), ahol a megrendelt termék jelenleg nincs raktáron (`keszlet = 0`)!

--9. Számítsd ki termékkategóriánként a teljes bevételt az eddigi rendelések alapján!

--10. Listázd ki az összes ügyfelet, és ha volt rendelésük, jelenítsd meg a rendelt termék nevét és a rendelés dátumát is (aki nem rendelt, annál `NULL` szerepeljen)!


