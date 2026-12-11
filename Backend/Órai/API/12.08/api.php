<?php

// http://localhost/api
// http://localhost/api/users
// http://localhost/api/users/12
// http://localhost/api/users/12?filter=4

/* metódusok: GET,POST, UPDATE,DELETE,PUT
POST: több elem
PUT: egy elem
*/

include_once('config.php');
include_once($config['include'] . "db.php");
include_once("urlParts.php");



$parts = urlParts();
//var_dump($parts);



/*if($_SERVER['REQUEST_METHOD'] === "GET")
{
	echo "get";
}
elseif($SERVER['REQUEST_METHOD'] === "POST")
{
	echo "post";
}*/
$conn = csatlakozasDb();

switch($_SERVER['REQUEST_METHOD'])
{
	case "GET":
	default:
		switch($parts[0] ?? "")
		{
			case "users":
				if(!isset($parts[1]))
				{
					$sql = "SELECT id,username,name FROM users";
					$eredmeny = $conn->query($sql);
					while($sor = $eredmeny->fetch_assoc())
					{
						$sorok[] = $sor;
					}
					$json['data'] = $sorok;
					$json['status'] = [];
					if($conn->error === "")
					{
						$json['status']['error'] = 'success';
						$json['status']['code'] = '200';
						http_response_code(200);
					}
					else
					{
						$json['status']['error'] = $conn->error;
						$json['status']['code'] = '400';
						http_response_code(400);
					}

					$jsonText = json_encode($json,JSON_PRETTY_PRINT);

					header('Content-Type: application/json; charset=utf-8');
					echo $jsonText;



				}
				else
				{
					$sql = "SELECT id,username,name FROM users WHERE id = $parts[1]";
					$eredmeny = $conn->query($sql);
					while($sor = $eredmeny->fetch_assoc())
					{
						$sorok[] = $sor;
					}
					$json['data'] = $sorok;
					$json['status'] = [];
					if($conn->error === "")
					{
						$json['status']['error'] = 'success';
						$json['status']['code'] = '200';
						http_response_code(200);
					}
					else
					{
						$json['status']['error'] = $conn->error;
						$json['status']['code'] = '400';
						http_response_code(400);
					}

					$jsonText = json_encode($json,JSON_PRETTY_PRINT);

					header('Content-Type: application/json; charset=utf-8');
					echo $jsonText;
				}

				break;
			case "cars":
				echo " cars";
				break;
			default:
				echo " illegal";
				break;
		}
		break;
	case "POST":
		echo "POST";
		break;
	case "PUT":
		echo "PUT";
		break;

}





?>