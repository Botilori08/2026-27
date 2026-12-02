--2.feladat--
SELECT darab.bemutato, darab.utolso FROM darab WHERE darab.cim = "Traviata";
--3.feladat--
SELECT cim FROM darab WHERE "2000.12.31" BETWEEN darab.bemutato AND darab.utolso;
--4.feladat--
SELECT darab.cim,mufaj.nev FROM darab JOIN mufaj ON darab.mufajid = mufaj.id ORDER BY DATEDIFF(darab.utolso,darab.bemutato) DESC LIMIT 1;
--5.feladat--
SELECT DISTINCT darab.cim,mufaj.nev FROM darab JOIN mufaj ON darab.mufajid = mufaj.id WHERE (mufaj.nev = "operett" OR mufaj.nev = "opera") AND darab.cim LIKE "%asszony%";
--6.feladat--
SELECT darab.cim FROM darab WHERE darab.hanyszor > (SELECT darab.hanyszor FROM darab WHERE darab.cim = "Szabadon foglak");