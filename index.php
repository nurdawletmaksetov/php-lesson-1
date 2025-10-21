<?php
$name = "Nurdawlet";
$food = "Pizza";
$email = "lHb5T@example.com";

$age = 16;
$users = 2;
$quantity = 3;

$gpa = 2.5;
$price = 3.99;
$tax_rate = 5.1;

$employed = true;
$online = false;
$for_sale = true;

$total = null;

echo"Hello {$name} </br>";
echo"You like {$food}s </br>";
echo"Your email is {$email} </br>";
echo"You are {$age} years old </br>";
echo"There are {$users} users online </br>";
echo"You would like to buy {$quantity} </br>";
echo"Your GPA is :{$gpa} </br>";
echo"Your pizza is \${$price} </br>";
echo"The sales tax rate is {$tax_rate}% </br>";
echo"Online status : {$online} </br>";

echo"Employed : {$employed} </br>";
echo"For Sale : {$for_sale} </br>";
echo"You have ordered {$quantity} {$food}s</br>";
$total = $quantity * $price;
echo"The total is \${$total} </br>";
?>