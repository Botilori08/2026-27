--2.feladat--
SELECT DISTINCT szolgaltatas.nev FROM szolgaltatas JOIN ugyfel ON szolgaltatas.id = ugyfel.szolgaltatasid;
--3.feladat--
SELECT MIN(ugyfel.erkezett), MAX(ugyfel.tavozott) FROM ugyfel;
--4.feladat--
SELECT ugyfel.ablak,ugyfel.erkezett,szolgaltatas.nev,ugyfel.sorrakerult FROM ugyfel JOIN szolgaltatas ON ugyfel.szolgaltatasid = szolgaltatas.id WHERE ugyfel.sorrakerult > "12:00:00";
--5.feladat--
SELECT ugyfel.erkezett, ugyfel.sorrakerult FROM ugyfel ORDER BY ugyfel.sorrakerult - ugyfel.erkezett DESC LIMIT 1;
--6.feladat--
SELECT ugyfel.ablak AS "ablak", szolgaltatas.nev AS "szolgáltatás", COUNT(*) AS "darabszám" FROM ugyfel JOIN szolgaltatas ON ugyfel.szolgaltatasid = szolgaltatas.id GROUP BY 1, 2 ORDER BY 1,2;
--7.feladat--
SELECT COUNT(*) FROM ugyfel WHERE (SELECT ugyfel.tavozott FROM ugyfel LIMIT 1) BETWEEN ugyfel.erkezett AND ugyfel.sorrakerult;