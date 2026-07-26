<?php
declare(strict_types=1);require_once __DIR__.'/../config/student-auth.php';require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../config/helpers.php';
$id=filter_input(INPUT_POST,'resource_id',FILTER_VALIDATE_INT);$body=trim($_POST['body']??'');if(!$id||$body==='')redirect('../index.php');$stmt=$pdo->prepare("INSERT INTO comments(user_id,resource_id,body) VALUES(:u,:r,:b)");$stmt->execute(['u'=>(int)$_SESSION['user_id'],'r'=>$id,'b'=>$body]);redirect('../resource.php?id='.$id);
