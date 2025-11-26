<?php
$localhost = "localhost";
$dbname = "MMBank";
$username = "root";
$password = "";

try{
$conn = new PDO ("mysql:host=$localhost;dbname=$dbname", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);}
catch(PDOException $e){
    echo "Conexão falhou: " . $e->getMessage();
}; 
