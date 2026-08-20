<?php

if ($_SERVER["REQUEST_METHOD"] == "POST"){

$title = ($_POST["title"]);
$property_type = ($_POST["property_type"]);
$goal = ($_POST["goal"]);
$price = ($_POST["price"]);
$city = ($_POST["city"]);
$zip = ($_POST["zip"]);
$street = ($_POST["street"]);
$house_number = ($_POST["house_number"]);
$country = !empty($_POST['country']) ? $_POST['country'] : 'België';
$bedrooms = ($_POST["bedrooms"]);
$bathrooms = ($_POST["bathrooms"]);
$toilets = ($_POST["toilets"]);
$surface_living = ($_POST["surface_living"]);
$surface_total = ($_POST["surface_total"]);
$surface_garden = ($_POST["surface_garden"]);
$surface_terrace = ($_POST["surface_terrace"]);
$has_garden = ($_POST["has_garden"]);
$has_terrace = ($_POST["has_terrace"]);
$has_garage = ($_POST["has_garage"]);
$has_parking = ($_POST["has_parking"]);
$construction_year = ($_POST["construction_year"]);
$epc_label = ($_POST["epc_label"]);
$energy_performance = ($_POST["energy_performance"]);
$available_from = ($_POST["available_from"]);
$description = ($_POST["description"]);
$main_photo = ($_POST["main_photo"]);

try {

    require_once "../../db/db.php";

    $query = "INSERT INTO properties (title,property_type,goal,price,city,zip,street,house_number,country,bedrooms,bathrooms,toilets,
    surface_living,surface_total,surface_garden,surface_terrace,has_garden,has_terrace,has_garage,has_parking,construction_year,epc_label,
    energy_performance,available_from,description,main_photo
    ) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?);";

    $stmt = $pdo->prepare($query);

    $stmt->execute([$title,$property_type,$goal,$price,$city,$zip,$street,$house_number,$country,$bedrooms,$bathrooms,$toilets,
    $surface_living,$surface_total,$surface_garden,$surface_terrace,$has_garden,$has_terrace,$has_garage,$has_Parking,$construction_year,
    $epc_label,$energy_performance,$available_from,$description,$main_photo]);

    $pdo = null;
    $stmt = null;

    header("Location: ../pages/index.php");

    die();

}
 catch (PDOException $e) {

    die("Query failed:" . $e->getMessage());

}
if(empty($title) || empty($property_type) || empty($goal)){
    header("Location: ../index.php");
    exit();
}
}
else{
    header("Location: ../pages/index.php");
}
