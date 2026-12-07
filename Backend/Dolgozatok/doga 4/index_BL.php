<?php

$config["server"] = "localhost";
$config["user"] = "root";
$config["password"] = "";
$config["dbName"] = "euroskills";


echo router();

function layout($feladatcim,$feladatleiras,$megoldas)
{
    return '<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Euroskills 2018</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>    
</head>
<body>
    <div class="container-fluid">
        <header class="row bg-dark text-white p-4"><h1>Euroskills 2018</h1></header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link" href="?menu=3">3.feladat</a>
                    <a class="nav-link" href="?menu=4">4.feladat</a>
                    <a class="nav-link" href="?menu=5">5.feladat</a>
                    <a class="nav-link" href="?menu=6">6.feladat</a>
                </div>
            </div>
            </div>
        </nav>
        <main class="row">
            <h2>'.$feladatcim.'</h2>
            <pre>'.$feladatleiras.'</pre>
            <article>'.$megoldas.'</article>
        </main>
        <footer class="row bg-dark text-white p-3">Boti Lóránt &copy;</footer>
    </div>
</body>
</html>';
}

function router()
{
    switch($_GET["menu"] ?? 0)
    {
        case 3:
        default:
            $feladatcim = "3.feladat";
            $feladatleiras = "Az ünnepélyes eredményhirdetésen számos arany-, ezüst- és bronzérmet osztottak ki. Azoknak, akik lemaradtak a dobogóról, de legalább 700 pontot kaptak, „kiválósági érem”
lett a jutalma! (Tudjuk, hogy egyik dobogós sem kapott 700 pontnál kevesebbet.)
Lekérdezéssel határozza meg, hogy hány érmet osztottak ki! A számított mező címkéjét a
minta szerint állítsa be!";
            $megoldas = feladat3();
            break;
		case 4:
			$feladatcim = "4.feladat";
			$feladatleiras = "Az orszag táblában szereplő nemzetek közül nem mindegyik vett részt a budapesti versenyen. Lekérdezéssel jelenítse meg ismétlődések nélkül azoknak az országoknak 
a nevét ábécé rendben, melyek indítottak versenyzőt a 2018-as EuroSkillsen!";
			$megoldas = feladat4();
			break;
		case 5:
			$feladatcim = "5.feladat";
			$feladatleiras = "Hány versenyző vett részt a megmérettetésen az egyes szakmákban? Lekérdezéssel jelenítse meg a szakmák megnevezését és a részt vevő versenyzők számát úgy, hogy a legnépesebb 
szakmával kezdődjön a lista! A számított mező címkéjét a minta szerint állítsa be!";
			$megoldas = feladat5();
			break;
		case 6:
			$feladatcim = "6.feladat";
			$feladatleiras = "Lekérdezéssel készítse el a versenyzők összesített eredménylistáját! A lekérdezés a versenyzők nevét, országának nevét, szakmájának nevét és az elért pontszámot tartalmazza! Az eredményt rendezze a minta alapján pontszám szerint csökkenően! Azonos
pontszám esetén ábécé rendben jelenjenek meg a versenyzők nevei! A lekérdezés által megjelenített sorokat korlátozza a legjobb 25 eredményre!";
			$megoldas = feladat6();
			break;
    }

    return layout($feladatcim,$feladatleiras,$megoldas);

}

function feladat3()
{
	$sql = "SELECT COUNT(*) AS 'ermek' FROM versenyzo WHERE pont >= 700";

	return kartyaKeszit(lekerdez($sql)). tablazatKeszit(lekerdez($sql));
}
function feladat4()
{
	$sql = "SELECT DISTINCT orszagNev FROM orszag JOIN versenyzo ON orszag.id = versenyzo.orszagId ORDER BY orszagNev";

	return kartyaKeszit(lekerdez($sql)). tablazatKeszit(lekerdez($sql));
}

function feladat5()
{
	$sql = "SELECT szakmaNev, COUNT(*) AS 'versenyzok szama' FROM szakma JOIN versenyzo ON szakma.id = versenyzo.szakmaId GROUP BY 1 ORDER BY 2 DESC";

	return kartyaKeszit(lekerdez($sql)). tablazatKeszit(lekerdez($sql));
}
function feladat6()
{
	$sql = "SELECT nev,orszagNev,szakmaNev,pont 
				FROM szakma
					JOIN versenyzo
						ON szakma.id = versenyzo.szakmaId
					JOIN orszag
						ON versenyzo.orszagId = orszag.id
				ORDER BY pont DESC LIMIT 25";

	return kartyaKeszit(lekerdez($sql)). tablazatKeszit(lekerdez($sql));
}


function lekerdez($sql)
{
    global $config;

    $conn = new mysqli($config["server"],$config["user"],$config["password"],$config["dbName"]);

    $result = $conn->query($sql) or die("Hiba: ".$conn->error);

    return $result;
}

function tablazatKeszit($result)
{
    
    $mezok = $result->fetch_fields();

    $content = '<div class="row">';
    
    $content .= '<div class="col-3"></div>';
    $content .= '<div class="col-6">';
	if($result->num_rows > 0)
	{	    
		$content .= '<table class="table table-striped">';
		$content .= '<thead>';
		$content .= '<tr>';
		foreach($mezok as $mezo)
    	{
			$content .= '<th>'.$mezo->name.'</th>';
    	}

		$content .= "</tr>";
    	$content .= '</thead>';
		$content .= '<tbody>';
		while($rows = $result->fetch_row())
		{
			$content .= "<tr>";
			foreach($rows as $sor)
			{
				$content .= "<td>$sor</td>";
			}
			$content .= "</tr>";
		}
		$content .= '</tbody>';

		$content .= '</table></div></div>';

		return $content;
	}
	else
	{
		$content .= "0 eredmény";
		return $content;
	}

}

function kartyaKeszit($result)
{
	$content = '<div class="row p-2">';
	
	$mezok = $result->fetch_fields();

	if($result->num_rows > 0)
	{
		while($rows = $result->fetch_row())
		{
			$content .= "<div class='col-3 border border-dark'><div class='row'>";
			for($i= 0;$i < sizeof($rows);$i++)
			{
				$content .= '<div class="col-6 bg-primary text-white">'.$mezok[$i]->name.':</div>';
				$content .= '<div class="col-6">'.$rows[$i].'</div>';

			}
			$content .= "</div>
            </div>";
		}

		$content .= "</div>";

		return $content;

	}
	else
	{
		return "0 eredmény";
	}




	
}



?>