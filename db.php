<?php
define('server', '127.0.0.1');
define('username', 'zzzen');
define('password', 'Changeme0');
define('name', 'prelimexam');

    $con = mysqli_connect(server, username, password, name);

    if($con === false){
        die("ERROR: COULD NOT CONNECT".mysqli_connect_error());
    }
?>