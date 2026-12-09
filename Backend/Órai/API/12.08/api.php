<?php

// http://localhost/api
// http://localhost/api/users
// http://localhost/api/users/12
// http://localhost/api/users/12?filter=4

/* metódusok: GET,POST, UPDATE,DELETE,PUT
POST: több elem
PUT: egy elem
*/

include_once("urlParts.php");

$parts = urlParts();
var_dump($parts);



/*if($_SERVER['REQUEST_METHOD'] === "GET")
{
	echo "get";
}
elseif($SERVER['REQUEST_METHOD'] === "POST")
{
	echo "post";
}*/

switch($_SERVER['REQUEST_METHOD'])
{
	case "GET":
	default:
		echo "GET";
		switch($parts[0])
		{
			case "users":
				echo " users";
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