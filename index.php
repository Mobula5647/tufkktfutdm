<?php
$host ='localhost';
$dbname = 'less11';
$user = 'root';
$pass = '1234';
try{
    $pdo = new PDO("mysql:host=$host;dbname=$dbname",$user,$pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    echo "ура!<br>";
}catch(PDOEpception $e){
    die("ошибка:".$e->getMessage());
}
$sql = "SELECT * FROM students";
$stmt = $pdo->query($sql);
echo "<h3>список студентов:</h3>";
while ($row = $stmt->fetch()){
    echo "ID:". $row['id'] . "-" . $row['name'] . "<br>";
}
?>