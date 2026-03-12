<?php

$con = new PDO("mysql:host=localhost;dbname=gclautoparts","root","");

// Check connection
if (!$con) {
  echo "failed to connect";
}else{
  echo"Connection successful";	
}

?>