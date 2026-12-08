<?php

// http://localhost/api
// http://localhost/api/users
// http://localhost/api/users/12
// http://localhost/api/users/12?filter=4

/* metódusok: GET,POST, UPDATE,DELETE,PUT
POST: több elem
PUT: egy elem
*/

$parts = urlParts();
var_dump($parts);

function urlParts()
{
	return explode("/",$_REQUEST['path']);
}




?>