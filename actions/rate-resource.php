<?php
declare(strict_types=1);require_once __DIR__.'/../config/student-auth.php';require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../config/helpers.php';
$id=filter_input(INPUT_POST,'resource_id',FILTER_VALIDATE_INT);$rating=filter_input(INPUT_POST,'rating',FILTER_VALIDATE_INT);$review=trim($_POST['review']??'');if(!$id||!$rating||$rating<1||$rating>5)redirect('../index.php');
$stmt=$pdo->prepare("INSERT INTO ratings(user_id,resource_id,rating,review) VALUES(:u,:r,:rating,:review) ON DUPLICATE KEY UPDATE rating=VALUES(rating),review=VALUES(review),updated_at=CURRENT_TIMESTAMP");$stmt->execute(['u'=>(int)$_SESSION['user_id'],'r'=>$id,'rating'=>$rating,'review'=>$review?:null]);redirect('../resource.php?id='.$id);
