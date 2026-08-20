<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit();
}

require_once "../../db/db.php";

if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    die("Ongeldige woning ID.");
}

$id = (int) $_POST['id'];

$title = $_POST['title'];
$property_type = $_POST['property_type'];
$goal = $_POST['goal'];
$price = $_POST['price'];
$city = $_POST['city'];
$zip = $_POST['zip'];
$street = $_POST['street'];
$house_number = $_POST['house_number'];
$country = $_POST['country'];
$bedrooms = $_POST['bedrooms'];
$bathrooms = $_POST['bathrooms'];
$toilets = $_POST['toilets'];
$surface_living = $_POST['surface_living'];
$surface_total = $_POST['surface_total'];
$surface_garden = $_POST['surface_garden'];
$surface_terrace = $_POST['surface_terrace'];
$has_garden = $_POST['has_garden'];
$has_terrace = $_POST['has_terrace'];
$has_garage = $_POST['has_garage'];
$has_parking = $_POST['has_parking'];
$construction_year = $_POST['construction_year'];
$epc_label = $_POST['epc_label'];
$energy_performance = $_POST['energy_performance'];
$available_from = $_POST['available_from'];
$description = $_POST['description'];

$query = "UPDATE properties SET
    title = :title,
    property_type = :property_type,
    goal = :goal,
    price = :price,
    city = :city,
    zip = :zip,
    street = :street,
    house_number = :house_number,
    country = :country,
    bedrooms = :bedrooms,
    bathrooms = :bathrooms,
    toilets = :toilets,
    surface_living = :surface_living,
    surface_total = :surface_total,
    surface_garden = :surface_garden,
    surface_terrace = :surface_terrace,
    has_garden = :has_garden,
    has_terrace = :has_terrace,
    has_garage = :has_garage,
    has_parking = :has_parking,
    construction_year = :construction_year,
    epc_label = :epc_label,
    energy_performance = :energy_performance,
    available_from = :available_from,
    description = :description
WHERE id = :id";

$stmt = $pdo->prepare($query);

$stmt->execute([
    ':title' => $title,
    ':property_type' => $property_type,
    ':goal' => $goal,
    ':price' => $price,
    ':city' => $city,
    ':zip' => $zip,
    ':street' => $street,
    ':house_number' => $house_number,
    ':country' => $country,
    ':bedrooms' => $bedrooms,
    ':bathrooms' => $bathrooms,
    ':toilets' => $toilets,
    ':surface_living' => $surface_living,
    ':surface_total' => $surface_total,
    ':surface_garden' => $surface_garden,
    ':surface_terrace' => $surface_terrace,
    ':has_garden' => $has_garden,
    ':has_terrace' => $has_terrace,
    ':has_garage' => $has_garage,
    ':has_parking' => $has_parking,
    ':construction_year' => $construction_year,
    ':epc_label' => $epc_label,
    ':energy_performance' => $energy_performance,
    ':available_from' => $available_from,
    ':description' => $description,
    ':id' => $id
]);

header("Location: ../pages/editDeleteProperty.php?id=" . $id . "&updated=1");
exit();