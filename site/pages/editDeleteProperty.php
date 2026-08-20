<?php

require_once "../../db/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Ongeldige woning ID.");
}

$id = (int) $_GET['id'];

$query = "SELECT *
          FROM properties
          WHERE id = :id";

$stmt = $pdo->prepare($query);
$stmt->execute([':id' => $id]);

$property = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$property) {
    die("Woning niet gevonden.");
}

?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($property['title']) ?>
    </title>

   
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
<div class="property">

    <h1>Woning aanpassen</h1>

    <?php if (isset($_GET['updated'])): ?>
        <p style="color: green;">
            Woning succesvol aangepast!
        </p>
    <?php endif; ?>


    <form method="POST" action="../includes/propertyEdit.php">
<input type="hidden" name="id" value="<?= htmlspecialchars($property['id']) ?>">
        <div class="field">
            <label for="title">Titel</label>
            <input
                type="text"
                id="title"
                name="title"
                value="<?= htmlspecialchars($property['title']) ?>"
                required
            >
        </div>


        <div class="field">
            <label for="property_type">Type</label>
            <input
                type="text"
                id="property_type"
                name="property_type"
                value="<?= htmlspecialchars($property['property_type']) ?>"
            >
        </div>


        <div class="field">
            <label for="goal">Doel</label>
            <input
                type="text"
                id="goal"
                name="goal"
                value="<?= htmlspecialchars($property['goal']) ?>"
            >
        </div>


        <div class="field">
            <label for="price">Prijs</label>
            <input
                type="number"
                step="0.01"
                id="price"
                name="price"
                value="<?= htmlspecialchars($property['price']) ?>"
            >
        </div>


        <div class="field">
            <label for="street">Straat</label>
            <input
                type="text"
                id="street"
                name="street"
                value="<?= htmlspecialchars($property['street']) ?>"
            >
        </div>


        <div class="field">
            <label for="house_number">Huisnummer</label>
            <input
                type="text"
                id="house_number"
                name="house_number"
                value="<?= htmlspecialchars($property['house_number']) ?>"
            >
        </div>


        <div class="field">
            <label for="zip">Postcode</label>
            <input
                type="text"
                id="zip"
                name="zip"
                value="<?= htmlspecialchars($property['zip']) ?>"
            >
        </div>


        <div class="field">
            <label for="city">Gemeente</label>
            <input
                type="text"
                id="city"
                name="city"
                value="<?= htmlspecialchars($property['city']) ?>"
            >
        </div>


        <div class="field">
            <label for="country">Land</label>
            <input
                type="text"
                id="country"
                name="country"
                value="<?= htmlspecialchars($property['country']) ?>"
            >
        </div>


        <div class="field">
            <label for="bedrooms">Slaapkamers</label>
            <input
                type="number"
                id="bedrooms"
                name="bedrooms"
                value="<?= htmlspecialchars($property['bedrooms']) ?>"
            >
        </div>


        <div class="field">
            <label for="bathrooms">Badkamers</label>
            <input
                type="number"
                id="bathrooms"
                name="bathrooms"
                value="<?= htmlspecialchars($property['bathrooms']) ?>"
            >
        </div>


        <div class="field">
            <label for="toilets">Toiletten</label>
            <input
                type="number"
                id="toilets"
                name="toilets"
                value="<?= htmlspecialchars($property['toilets']) ?>"
            >
        </div>


        <div class="field">
            <label for="surface_living">Bewoonbare oppervlakte</label>
            <input
                type="number"
                step="0.01"
                id="surface_living"
                name="surface_living"
                value="<?= htmlspecialchars($property['surface_living']) ?>"
            >
        </div>


        <div class="field">
            <label for="surface_total">Totale oppervlakte</label>
            <input
                type="number"
                step="0.01"
                id="surface_total"
                name="surface_total"
                value="<?= htmlspecialchars($property['surface_total']) ?>"
            >
        </div>


        <div class="field">
            <label for="surface_garden">Oppervlakte tuin</label>
            <input
                type="number"
                step="0.01"
                id="surface_garden"
                name="surface_garden"
                value="<?= htmlspecialchars($property['surface_garden']) ?>"
            >
        </div>


        <div class="field">
            <label for="surface_terrace">Oppervlakte terras</label>
            <input
                type="number"
                step="0.01"
                id="surface_terrace"
                name="surface_terrace"
                value="<?= htmlspecialchars($property['surface_terrace']) ?>"
            >
        </div>


        <div class="field">
            <label for="has_garden">Tuin aanwezig</label>
            <select id="has_garden" name="has_garden">
                <option value="1" <?= $property['has_garden'] ? 'selected' : '' ?>>Ja</option>
                <option value="0" <?= !$property['has_garden'] ? 'selected' : '' ?>>Nee</option>
            </select>
        </div>


        <div class="field">
            <label for="has_terrace">Terras aanwezig</label>
            <select id="has_terrace" name="has_terrace">
                <option value="1" <?= $property['has_terrace'] ? 'selected' : '' ?>>Ja</option>
                <option value="0" <?= !$property['has_terrace'] ? 'selected' : '' ?>>Nee</option>
            </select>
        </div>


        <div class="field">
            <label for="has_garage">Garage</label>
            <select id="has_garage" name="has_garage">
                <option value="1" <?= $property['has_garage'] ? 'selected' : '' ?>>Ja</option>
                <option value="0" <?= !$property['has_garage'] ? 'selected' : '' ?>>Nee</option>
            </select>
        </div>


        <div class="field">
            <label for="has_parking">Parking</label>
            <select id="has_parking" name="has_parking">
                <option value="1" <?= $property['has_parking'] ? 'selected' : '' ?>>Ja</option>
                <option value="0" <?= !$property['has_parking'] ? 'selected' : '' ?>>Nee</option>
            </select>
        </div>


        <div class="field">
            <label for="construction_year">Bouwjaar</label>
            <input
                type="number"
                id="construction_year"
                name="construction_year"
                value="<?= htmlspecialchars($property['construction_year']) ?>"
            >
        </div>


        <div class="field">
            <label for="epc_label">EPC-label</label>
            <input
                type="text"
                id="epc_label"
                name="epc_label"
                value="<?= htmlspecialchars($property['epc_label']) ?>"
            >
        </div>


        <div class="field">
            <label for="energy_performance">Energieprestatie</label>
            <input
                type="number"
                step="0.01"
                id="energy_performance"
                name="energy_performance"
                value="<?= htmlspecialchars($property['energy_performance']) ?>"
            >
        </div>


        <div class="field">
            <label for="available_from">Beschikbaar vanaf</label>
            <input
                type="date"
                id="available_from"
                name="available_from"
                value="<?= htmlspecialchars($property['available_from']) ?>"
            >
        </div>


        <div class="field">
            <label for="description">Beschrijving</label>
            <textarea
                id="description"
                name="description"
            ><?= htmlspecialchars($property['description']) ?></textarea>
        </div>


        <button type="submit">
            Wijzigingen opslaan
        </button>
  
    </form>
<form method="POST" action="../includes/propertyDelete.php">

    <input type="hidden" name="id" value="<?= htmlspecialchars($property['id']) ?>">

    <button
        type="submit"
        onclick="return confirm('Weet je zeker dat je deze woning wilt verwijderen?');"
    >
        Woning verwijderen
    </button>

</form>
</div>

</body>
</html>