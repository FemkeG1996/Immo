<?php

try {

    require_once "../../db/db.php";

    $query = "SELECT 
        id,
        title,
        property_type,
        goal,
        price,
        city,
        zip,
        street,
        house_number,
        country,
        bedrooms,
        bathrooms,
        toilets,
        surface_living,
        surface_total,
        surface_garden,
        surface_terrace,
        has_garden,
        has_terrace,
        has_garage,
        has_parking,
        construction_year,
        epc_label,
        energy_performance,
        available_from,
        description,
        main_photo
    FROM properties
    ORDER BY id DESC";

    $stmt = $pdo->prepare($query);
    $stmt->execute();

    $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Query failed: " . $e->getMessage());

}

?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Woningen</title>

        <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }

        .topnav {
            background-color: #230544;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .topnav a {
            float: left;
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
        }

        .topnav a:hover {
            background-color: #ddd;
            color: black;
        }

        .topnav a.active {
            background-color: #2309a4;
            color: white;
        }

        .property {
            max-width: 700px;
            border: 1px solid #ddd;
            padding: 20px;
            margin: 0 auto 20px auto;
            border-radius: 10px;
            background-color: white;
        }

        .title{
                      max-width: 700px;
            padding: 20px;
            margin: 0 auto 20px auto;
     
        }

        .property h1 {
            margin-top: 0;
        }

        .property h2 {
            margin-top: 0;
        }

        .property p {
            margin: 5px 0;
        }

        .field {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="radio"] {
            width: auto;
            margin-right: 5px;
        }

        .radio-group {
            margin-bottom: 15px;
        }

        .radio-group label {
            display: inline;
            font-weight: normal;
            margin-right: 15px;
        }

        textarea {
            min-height: 150px;
            resize: vertical;
        }

        button {
            padding: 10px 20px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
            background-color: #2309a4;
            color: white;
            font-size: 16px;
        }

        button:hover {
            background-color: #2309a4;
        }
    </style>
</head>

<body>

<div class="topnav">
  <a class="active" href="http://localhost/Immo/site/pages/index.php">Home</a>
  <a href="http://localhost/Immo/site/pages/addProperty.php">Toevoegen</a>
</div>

<h1 class="title">Alle woningen</h1>

<?php if (empty($properties)): ?>

    <p>Er zijn geen woningen gevonden.</p>

<?php else: ?>

    <?php foreach ($properties as $property): ?>

<div class="property" onclick="location.href='editDeleteProperty.php?id=<?= $property['id'] ?>'">

            <h2>
                <?= htmlspecialchars($property['title']) ?>
            </h2>

            <p>
                <strong>Type:</strong>
                <?= htmlspecialchars($property['property_type']) ?>
            </p>

            <p>
                <strong>Doel:</strong>
                <?= htmlspecialchars($property['goal']) ?>
            </p>

            <p>
                <strong>Prijs:</strong>
                € <?= htmlspecialchars($property['price']) ?>
            </p>

            <p>
                <strong>Adres:</strong>
                <?= htmlspecialchars($property['street']) ?>
                <?= htmlspecialchars($property['house_number']) ?>,
                <?= htmlspecialchars($property['zip']) ?>
                <?= htmlspecialchars($property['city']) ?>,
                <?= htmlspecialchars($property['country']) ?>
            </p>

            <p>
                <strong>Slaapkamers:</strong>
                <?= htmlspecialchars($property['bedrooms']) ?>
            </p>

            <p>
                <strong>Badkamers:</strong>
                <?= htmlspecialchars($property['bathrooms']) ?>
            </p>

            <p>
                <strong>Toiletten:</strong>
                <?= htmlspecialchars($property['toilets']) ?>
            </p>

            <p>
                <strong>Bewoonbare oppervlakte:</strong>
                <?= htmlspecialchars($property['surface_living']) ?> m²
            </p>

            <p>
                <strong>Totale oppervlakte:</strong>
                <?= htmlspecialchars($property['surface_total']) ?> m²
            </p>

            <p>
                <strong>Tuin:</strong>
                <?= htmlspecialchars($property['surface_garden']) ?> m²
            </p>

            <p>
                <strong>Terras:</strong>
                <?= htmlspecialchars($property['surface_terrace']) ?> m²
            </p>

            <p>
                <strong>Tuin aanwezig:</strong>
                <?= htmlspecialchars($property['has_garden']) ?>
            </p>

            <p>
                <strong>Terras aanwezig:</strong>
                <?= htmlspecialchars($property['has_terrace']) ?>
            </p>

            <p>
                <strong>Garage:</strong>
                <?= htmlspecialchars($property['has_garage']) ?>
            </p>

            <p>
                <strong>Parking:</strong>
                <?= htmlspecialchars($property['has_parking']) ?>
            </p>

            <p>
                <strong>Bouwjaar:</strong>
                <?= htmlspecialchars($property['construction_year']) ?>
            </p>

            <p>
                <strong>EPC-label:</strong>
                <?= htmlspecialchars($property['epc_label']) ?>
            </p>

            <p>
                <strong>Energieprestatie:</strong>
                <?= htmlspecialchars($property['energy_performance']) ?>
            </p>

            <p>
                <strong>Beschikbaar vanaf:</strong>
                <?= htmlspecialchars($property['available_from']) ?>
            </p>

            <p>
                <strong>Beschrijving:</strong><br>
                <?= nl2br(htmlspecialchars($property['description'])) ?>
            </p>

<img 
    src="<?= htmlspecialchars($property['main_photo'], ENT_QUOTES, 'UTF-8') ?>" 
    alt="Property image"
    style="width: 300px; height: 200px; object-fit: cover;"
>        </div>

    <?php endforeach; ?>

<?php endif; ?>

</body>
</html>