<?php
$config["server"]="localhost";
$config["username"]="root";
$config["password"]="";
$config["dbName"]="legitars";

echo router();




function layout($cim,$leiras,$feladatMegoldas)
{
    $content = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cím</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</head>
<body>
    <div class="container-fluid">
        <header class="row bg-dark text-white">
            <h1>SQL érettségi feladat</h1>
        </header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light row">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="?menu=1">Adatbázis betöltése</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?menu=2">2.feladat</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?menu=3">3.feladat</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?menu=4">4.feladat</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?menu=5">5.feladat</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?menu=6">6.feladat</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?menu=7">7.feladat</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Légitársaság.pdf" target="Feladatlap">Feladatlap</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <main class="row">
            <h2 class="col-12 mb-2">'.$cim.'</h2>
            <pre class="col-12">'.$leiras.'</pre>
            <article class="col-12">'.$feladatMegoldas.'</article>
			
        </main>
        <footer class="row bg-dark text-white">
            Boti Lóránt &copy; 2026.11.04.
        </footer>
    </div>
</body>
</html>';
    return $content;
}


function router()
{
    switch($_GET["menu"] ?? 0)
    {
        case 1:
            $cim = "Adatbázis betöltése";
            $leiras = "";
            $feladatMegoldas = betoltes();
            break;
        case 2:
            $cim = "2.feladat";
            $leiras = "Sorolja fel lekérdezés segítségével ábécérendben azokat a városokat, amelyekből közvetlen
járattal lehet Budapestre utazni!";
            $feladatMegoldas = feladat2();
            break;
        case 3:
            $cim = "3.feladat";
            $leiras = "";
            $feladatMegoldas = feladat3();
            break;
        case 4:
            $cim = "4.feladat";
            $leiras = "";
            $feladatMegoldas = feladat4();
            break;
        case 5:
            $cim = "5.feladat";
            $leiras = "";
            $feladatMegoldas = feladat5();
            break;
        case 6:
            $cim = "6.feladat";
            $leiras = "";
            $feladatMegoldas = feladat6();
            break;
        case 7:
            $cim = "7.feladat";
            $leiras = "";
            $feladatMegoldas = feladat7();
            break;
        case 8:
            $cim = "8.feladat";
            $leiras = "";
            $feladatMegoldas = feladat8();
            break;
            

    }

    return layout($cim,$leiras,$feladatMegoldas);
}

function betoltes()
{
	$sql = "";

	global $config;

    if(file_exists("legitars.sql"))
	{
		$sql = file_get_contents("legitars.sql");


		$conn = new mysqli($config["server"],$config["username"],$config["password"]);

		if ($conn->connect_error) {
  			die("Hiba!: " . $conn->connect_error);
		}


		if($conn->multi_query($sql) === TRUE)
		{
			return "Az adatbázis sikeresen létrejött!";
			$conn->close();
		}
		else
		{
			return "Hiba az adatbázis létrehozásakor!";
			$conn->close();
		};

	}
	else
	{
		return "Az adatbázis fájl nem létezik!";
	}
}

function feladat2()
{
    global $config;

    $conn = new mysqli($config["server"],$config["username"],$config["password"],$config["dbName"]);
    $content = "";

    $sql = 'SELECT honnan FROM utvonal WHERE hova ="Budapest" ORDER BY 1';

    $content .= '<div class="row">';

    $content .= '<div class="col-3"></div>';

    $content .= '<div class="col-6">';
    

    $result = $conn->query($sql);

    if ($result->num_rows > 0) 
    {
        $content .= "<table class='table table-striped col-6'>";
        $content .= "<thead>";
        $content .= "<tr><th>Indulás helye</th></tr>";
        $content .= "</thead>";
        $content .= "<tbody>";
        while($row = $result->fetch_row()) 
        {
            foreach($row as $data)
            {
                $content .= "<tr>";
                $content .= "<td>$data</td>";
                $content .= "</tr>";
            }
        }

        $content .= "</tbody>";
        $content .= "</table></div></div>";

        return $content;
    } 
    else 
    {
        $content .= "0 results";
        return $content;
    }

    $conn->close();
}

function feladat3old()
{
    global $config;


    $conn = new mysqli($config["server"],$config["username"],$config["password"],$config["dbName"]);

    //eltér: sql
    $sql = "SELECT DISTINCT hova 
                FROM utvonal 
                    JOIN kapcsolo 
                        ON utvonal.id = kapcsolo.utvonalid
                    JOIN jarat
                        ON kapcsolo.jaratid = jarat.id 
                WHERE honnan = 'Pozsony' AND foglalt < utasmax;";

    $result = $conn->query($sql);

    $content = '<div class="row">';
    $content .= '<div class="col-3"></div>';
    $content .= '<div class="col-6">';

    if ($result->num_rows > 0) 
    {
        $content .= "<table class='table table-striped col-6'>";
        $content .= "<thead>";
        //eltér: th
        $content .= "<tr><th>Járatok amin van szabad hely</th></tr>";
        $content .= "</thead>";
        $content .= "<tbody>";
        while($row = $result->fetch_row()) 
        {
            
            foreach($row as $data)
            {
                $content .= "<tr>";
                //eltérhet: adatok száma
                $content .= "<td>$data</td>";
                $content .= "</tr>";
            }
        }

        $content .= "</tbody>";
        $content .= "</table></div></div>";

        return $content;
    } 
    else 
    {
        $content .= "0 results";
        return $content;
    }
    
    $conn->close();

}
function feladat3()
{
    $sql = "SELECT DISTINCT hova 
                FROM utvonal 
                    JOIN kapcsolo 
                        ON utvonal.id = kapcsolo.utvonalid
                    JOIN jarat
                        ON kapcsolo.jaratid = jarat.id 
                WHERE honnan = 'Pozsony' AND foglalt < utasmax;";
    
    $fejlecek = ["Járatok amin van szabad hely"];

    return tablaKeszit(lekerdez($sql),$fejlecek);

}

function lekerdez($sql)
{
    global $config;


    $conn = new mysqli($config["server"],$config["username"],$config["password"],$config["dbName"]);

    $result = $conn->query($sql);

    $conn->close();

    return $result;
}

function tablaKeszit($result,$fejlecek)
{
    $content = '<div class="row">';
    $content .= '<div class="col-3"></div>';
    $content .= '<div class="col-6">';

    if ($result->num_rows > 0) 
    {
        $content .= "<table class='table table-striped col-6'>";
        $content .= "<thead>";
        $content .= "<tr>";
        foreach($fejlecek as $fejlec)
        {
            $content .= "<th>$fejlec</th>";
        }
        $content .= "</tr>";
        $content .= "</thead>";
        $content .= "<tbody>";
        while($row = $result->fetch_row()) 
        {
            
            $content .= "<tr>";
            foreach($row as $adat)
            {
                $content .= "<td>$adat</td>";
            }
            $content .= "</tr>";
        }

        $content .= "</tbody>";
        $content .= "</table></div></div>";

        return $content;
    } 
    else 
    {
        $content .= "0 results";
        return $content;
    }
}

function feladat4()
{

}

function feladat5()
{

}

function feladat6()
{

}

function feladat7()
{

}

function feladat8()
{

}










?>