<?php
$host = "mysql";
$dataBaseName = "skillhub_db";
$userName = "root";
$password = "root";
$dsn ="mysql:host=$host;dbname=$dataBaseName;charset=utf8mb4";
try {
   $dataBaseConnection = new PDO ($dsn,$userName,$password)  ;
   $dataBaseConnection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
} catch (\Throwable $th) {
     echo "Erreur : " . $th->getMessage();
}

function get_formations(PDO $dataBaseConnection): array 
{
$stmt = $dataBaseConnection -> prepare('SELECT * FROM formations ORDER BY date_debut ASC');
$stmt->execute();
return $stmt->fetchAll();

}



?>
