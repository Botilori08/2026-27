<?php

$config["server"] = "localhost";
$config["user"] = "root";
$config["password"] = "";
$config["dbName"] = "tdf";

echo router();

function layout($feladat,$leiras,$megoldas)
{
    $content = '<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour de France</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container-fluid">
        <header class="row bg-dark text-white"><h2>Tour de France érettségi feladat</h2></header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary row">
            <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link" href="?menu=2">2.feladat</a>
        <a class="nav-link" href="?menu=3">3.feladat</a>
        <a class="nav-link" href="?menu=4">4.feladat</a>
        <a class="nav-link" href="?menu=5">5.feladat</a>
        <a class="nav-link" href="Tour-de-France-.pdf" target="_blank">Feladatlap</a>

      </div>
    </div>
  </div>
</nav>
        <main class="row">
            <h2>'.$feladat.'</h2>
            <pre class="col-12">'.$leiras.'</pre>
            <article class="col-12">'.$megoldas.'</article>
        </main>
        <footer class="row bg-dark text-white p-4">Boti Lóránt &copy; 2026.12.04.</footer>
    </div>
</body>
</html>';
return $content;
}

function router()
{
    switch($_GET["menu"] ?? 0)
    {
        case 2:
        default:
            $feladat = "2.feladat";
            $leiras = "Az 1950-es évektől a Tourok nem mindig Franciaországban kezdődtek. Lekérdezés segítségével listázza ki azokat az éveket, amikor a verseny kezdőpontja nem 
Franciaországban volt! A lekérdezésben a Tour évét, a start helyét és a kezdőpont országának kódját jelenítse meg!";
            $megoldas = feladat2();
            break;
        case 3:
            $feladat = "3.feladat";
            $leiras = "A Tour de France teljesítése fizikailag rendkívül megterhelő. Minden évben többen kényszerülnek feladni a versenyt. Határozza meg lekérdezés segítségével, hogy az indulók mekkora hányada adta fel a versenyt! A lekérdezésben az évet, a verseny távját és a feladók
indulókhoz képesti arányát jelenítse meg, ez utóbbi szerint csökkenő sorrendben!";
            $megoldas = feladat3();
            break;
        case 4:
            $feladat = "4.feladat";
            $leiras = "A franciáknak igen nagy büszkeség, ha francia kerékpáros nyeri meg a versenyt. Adja meg lekérdezéssel, melyik volt az utolsó év, amikor francia (FRA) győztest ünnepelhetett
a közönség! (Feltételezheti, hogy nem volt holtverseny.) A lekérdezésben az év,
a versenyző neve és csapata jelenjen meg!";
            $megoldas = feladat4();
            break;
        case 5:
            $feladat = "5.feladat";
            $leiras = "Már egyszer is óriási eredmény megnyerni a versenyt, de voltak olyan kerékpárosok, akiknek ez többször is sikerült az évek során. Adja meg lekérdezéssel, azokat a versenyzőket, akik többször is megnyerték a versenyt! A lekérdezésben a versenyző nevét
és a győzelmeinek számát jelenítse meg, a győzelmek száma szerint csökkenő sorrendben!";
            $megoldas = feladat5();
            break;
    }

    return layout($feladat,$leiras,$megoldas);
}


function feladat2()
{
    $sql = "SELECT ev,start,orszag FROM tour WHERE orszag != ''";

    return tablazatKeszit(lekerdez($sql));

}

function feladat3()
{
    $sql = "SELECT ev,tav,feladok/indulok FROM tour ORDER BY 3 DESC;";

    return megjelenitNemtablazatban(lekerdez($sql));
    return tablazatKeszit(lekerdez($sql));
}

function feladat4()
{
    $sql = "SELECT ev,vnev,csapat 
            FROM tour
                JOIN gyoztesek
                    ON tour.gyoztesid = gyoztesek.vazon
            WHERE orszag = ''
            ORDER BY ev DESC 
            LIMIT 1";

    //return tablazatKeszit(lekerdez($sql));
    return megjelenitNemtablazatban(lekerdez($sql));
}

function feladat5()
{
    $sql = "SELECT vnev, COUNT(*)
            FROM gyoztesek
                JOIN tour 
                ON gyoztesek.vazon = tour.gyoztesid
            GROUP BY vnev
            HAVING COUNT(*) > 1
            ORDER BY 2 DESC";

    return tablazatKeszit(lekerdez($sql));
}


function lekerdez($sql)
{
    global $config;

    $conn = new mysqli($config["server"],$config["user"],$config["password"],$config["dbName"]);

    $result = $conn->query($sql) or die($conn->error);

    return $result;
    
}

function megjelenitNemtablazatban($result)
{

    $mezok = $result->fetch_fields();

    $content = "<div class='container-fluid'>";
    
    $content .= "<div class='row'>";
    while($row = $result->fetch_row()) 
        {
            $content .= "<div class='col-2 m-5'><div class='row'>";

            foreach($row as $key => $data)
            {
                $content .= "<div class='col-4'>".$mezok[$key]->name."</div><div class='col-8'>$data</div>";    
            }


            $content .= "</div></div>";
        }

    $content .= '</div>';
    $content .= "</div>";
    
    $content .= "</div>";

    return $content;

}

function tablazatKeszit($result)
{
    $content = "<div class='row'>";
    $content .= "<div class='col-3'></div>";
    $content .= '<div class="col-6">';
        
    if ($result->num_rows > 0) 
    {
        $content .= "<table class='table table-striped'>";
        $content .= "<thead>";

        $content .= "<tr>";

        foreach($result->fetch_fields() as $adat)
        {
            $content .= "<th>$adat->name</th>";
        }
        $content .= "</tr>";
        $content .= "</thead>";
    
        $content .= "<tbody>";
        
        while($row = $result->fetch_row()) 
        {
            $content .= "<tr>";
            foreach($row as $egySor)
            {
                $content .= "<td>$egySor</td>";    
            }
            $content .= "</tr>";
        }

        $content .= "</tbody>";


        $content .= "</table></div></div>";

        return $content;
    } 
    else 
    {
        return "0 results";
    }

}


?>