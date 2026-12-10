<?php

function csatlakozasDb()
{
    global $config;
    $conn = new mysqli($config['db']['host'],$config['db']['user'],$config['db']['passwd'],$config['db']['dbName']);
    
    if($conn->connect_error)
    {
        die("Kapcsolódási hiba: ".$conn->connect_error);
    }
    return $conn;
}

?>