--2.feladat--
SELECT szinesz.nev FROM szinesz WHERE valasztas="2000-08-22" ORDER BY szinesz.nev;
--3.feladat--
SELECT szinesz.nev, szinesz.szuletesinev FROM szinesz WHERE szinesz.szuletesinev != "";
--4.feladat--
SELECT szinesz.nev AS "színész neve", kapott.ev AS "mikor", elismeres.megnevezes AS "elismerés megnevezése" FROM szinesz JOIN kapott ON szinesz.id = kapott.szineszid JOIN elismeres ON kapott.elismeresid = elismeres.id ORDER BY nev, kapott.ev;
--5.feladat--
SELECT szinesz.nev, elismeres.megnevezes FROM szinesz JOIN kapott ON szinesz.id = kapott.szineszid JOIN elismeres ON kapott.elismeresid = elismeres.id GROUP BY szinesz.nev HAVING COUNT(elismeres.megnevezes) > 2;
--6.feladat--
SELECT szinesz.nev, YEAR(szinesz.valasztas) AS "evtol", YEAR(szinesz.elhunyt) AS "evig" FROM szinesz ORDER BY 2;
--7.feladat--
SELECT szinesz.nev FROM szinesz WHERE YEAR(szinesz.valasztas) <= 2012 AND (YEAR(szinesz.elhunyt) >= 2012 OR YEAR(szinesz.elhunyt) = 0);