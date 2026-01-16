<?php
// Php Data Types
$name = "Sougata";
$age = 28;
$isWorking = true;
$fruits = ["Apple","Banana","Orange"];
$user = ["name" => "John","age" => 24];
function createUser($name,$age){
    return ["name" => $name,"age" => $age];
}
$john = createUser("John",27);
foreach ($fruits as $fruit) {
    echo $fruit.',';
}
echo '<p>'.$name.'</p>';
echo '<p>Age: '.$age.'</p>';
echo '<p>Is Working: '.($isWorking?"true":"false").'</p>';
echo '<p>'.$john["name"].' is '.$john["age"].' years old</p>';
?>