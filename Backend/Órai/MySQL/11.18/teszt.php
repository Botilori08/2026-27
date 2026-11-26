
    <?php

        $conn = new mysqli("localhost","root","","proba2026");

		$modositandoSzoveg = "";
		$elsoId = "";

		if(isset($_POST["cancel"]))
		{
			
		}
        elseif(isset($_POST["adat"]))
        {

			if($_POST["id"] !== "")
			{
				$sql = "UPDATE probaadat SET szoveg=? WHERE id=?";

				if($stmt = $conn->prepare($sql))
				{
					$stmt->bind_param("si",$elmentendoSzoveg,$id);
					$elmentendoSzoveg = $_POST["adat"];
					$id = $_POST["id"];
					$stmt->execute();
				}

				$stmt->close();
			}
			else
			{
				$sql = "INSERT INTO probaadat (szoveg) VALUES (?)";

				if($stmt = $conn->prepare($sql))
				{
					$stmt->bind_param("s",$elmentendoSzoveg);
					$elmentendoSzoveg = $_POST["adat"];
					$stmt->execute();
				}

				$stmt->close();
			}

            /*$sql = "INSERT INTO probaadat (szoveg) VALUES ('".$_POST['adat']."')";
            $conn->query($sql) or die($conn->error);*/

        }

		$message = "";


		if(isset($_POST["torles"]))
		{
			$id = $_POST["torles"];

			$sql = "DELETE FROM probaadat WHERE id = ".$conn->escape_string($id);

			$result = $conn->query($sql);

			$message = "Sikeresen törölve: ".$conn->affected_rows." rekord";

			echo $message;
		}
		elseif(isset($_POST["modosit"]))
		{
			$sql = "SELECT * FROM probaadat WHERE id = ".$conn->escape_string($_POST["modosit"]);

			$result = $conn->query($sql);

			$row = $result->fetch_row();

			var_dump($row);

			$elsoId = $row[0];

			$modositandoSzoveg = $row[1];




		}


        //adatok kigyűjtése táblázatba

        $adatok = [];

        $sql = "SELECT * FROM probaadat;";

        $result = $conn->query($sql);

        while($row = $result->fetch_row())
        {
            $adatok[] = $row;  
        }

        $tabla = "<table>";
        
        foreach($adatok as $adat)
        {   
            $tabla .= "<tr>";
			foreach($adat as $adatElem)
			{
				$tabla .= "<td>$adatElem</td>";
			}
			$tabla .= '<td><button type="submit" name="torles" value="'.$adat[0].'"><i class="fa fa-trash-o" style="font-size:24px"></i></button></td>';
			$tabla .= '<td><button type="submit" name="modosit" value="'.$adat[0].'"><i class="fa fa-wrench" aria-hidden="true"></i></button></td>';
			$tabla .= "</tr>";
			//var_dump($adat);
        }

		

        $tabla .= "</table>";
	

		echo '<form action="teszt.php" method="post">'.$tabla.'</form>';

        $conn->close();

    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teszt</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<style>

		table
		{
			border: 1px solid black;
		}

	</style>
</head>
<body>
    <form action="teszt.php" method="post">
        <label for="adat">Adj meg egy szöveget:</label>
		<input type="hidden" name="id" value="<?= $elsoId; ?>">
        <input type="text" name="adat" id="adat" value="<?php echo $modositandoSzoveg?>">
        <button type="submit">Küldés</button>
		<button type="submit" name="cancel">Mégse</button>
    </form>
	<br>


</body>
</html>

