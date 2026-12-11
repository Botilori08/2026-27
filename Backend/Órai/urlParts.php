<?php
/*
    a REST api urljét szedi szét
    2026.12.09.
    Loru
*/
function urlParts()
{
    if(isset($_REQUEST['path']))
    {
        return explode("/",$_REQUEST['path']);
    }

    
    return [];
	
}




?>