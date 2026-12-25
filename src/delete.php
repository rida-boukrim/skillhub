<?php 
require_once __DIR__ . '/db.php';

if($_SERVER['REQUEST_METHOD']=== 'POST'){

$id = filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
if($id){
$stmt = $dataBaseConnection->prepare(
'DELETE FROM formations WHERE id = :id'
);
$stmt->execute(
    ['id' => $id]
);
}

}

header('location: index.php');
exit;
?>