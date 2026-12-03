--2.feladat--
SELECT szinesz FROM szereplo WHERE szinesz = szerep;
--3.feladat--
SELECT SUM(hossz/60) FROM film;
--4.feladat--
SELECT szinesz, szerep FROM szereplo JOIN stab ON szereplo.id = stab.szereploid JOIN film ON stab.filmid = film.id WHERE cim = "Hamis a Baba";
--5.feladat--
