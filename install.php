<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/database.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>ForuzWeb AI Installer</title>

<style>

body{

    margin:0;

    background:#0F172A;

    color:#fff;

    font-family:Segoe UI,sans-serif;

}

.container{

    width:700px;

    max-width:95%;

    margin:60px auto;

    background:#1B263B;

    padding:35px;

    border-radius:16px;

}

h1{

    margin-top:0;

}

.success{

    color:#10B981;

}

.error{

    color:#EF4444;

}

.item{

    margin:10px 0;

}

button{

    margin-top:25px;

    background:#7D29B3;

    color:#fff;

    border:none;

    padding:14px 24px;

    border-radius:10px;

    cursor:pointer;

}

button:hover{

    background:#9144C5;

}

</style>

</head>

<body>

<div class="container">

<h1>ForuzWeb AI Installation</h1>

<?php

$errors=[];

if(PHP_VERSION_ID<80100){

    $errors[]="PHP 8.1 or newer required.";

}

if(!extension_loaded("pdo")){

    $errors[]="PDO extension not enabled.";

}

if(!extension_loaded("pdo_mysql")){

    $errors[]="PDO MySQL extension not enabled.";

}

if(!is_dir(__DIR__."/storage")){

    mkdir(__DIR__."/storage",0755,true);

}

if(!is_dir(__DIR__."/storage/logs")){

    mkdir(__DIR__."/storage/logs",0755,true);

}

if(!is_dir(__DIR__."/storage/cache")){

    mkdir(__DIR__."/storage/cache",0755,true);

}

if(empty($errors)){

    echo '<div class="success item">✔ PHP Version OK</div>';

    echo '<div class="success item">✔ PDO Enabled</div>';

    echo '<div class="success item">✔ PDO MySQL Enabled</div>';

}

else{

    foreach($errors as $error){

        echo '<div class="error item">✖ '.$error.'</div>';

    }

}

if(isset($_POST["install"]) && empty($errors)){

    try{

        $pdo=Database::connection();

        $sql=file_get_contents(__DIR__.'/sql/install.sql');

        $pdo->exec($sql);

        echo '<hr>';

        echo '<h2 class="success">Installation Completed Successfully.</h2>';

        echo '<p>You can now delete install.php</p>';

    }

    catch(Throwable $e){

        echo '<hr>';

        echo '<div class="error">'.$e->getMessage().'</div>';

    }

}

?>

<?php if(empty($errors)){ ?>

<form method="post">

<button
type="submit"
name="install">

Install Database

</button>

</form>

<?php } ?>

</div>

</body>

</html>