<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Immo - Woning Aanmaken</title>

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

    <h1>Woning Aanmaken</h1>

    <form method="POST" action="../includes/propertyAdd.php">

        <div class="field">
            <label for="title">Titel</label>
            <input type="text" id="title" name="title" placeholder="Titel" required>
        </div>

        <div class="field">
            <label for="property_type">Type</label>
            <select name="property_type" id="property_type">
                <option value="huis">Huis</option>
                <option value="appartement">Appartement</option>
                <option value="studio">Studio</option>
                <option value="villa">Villa</option>
                <option value="grond">Grond</option>
                <option value="kantoor">Kantoor</option>
            </select>
        </div>

        <div class="field">
            <label>Te koop / Te huur</label>

            <div class="radio-group">
                <input type="radio" id="tekoop" name="goal" value="tekoop">
                <label for="tekoop">Te koop</label>

                <input type="radio" id="tehuur" name="goal" value="tehuur">
                <label for="tehuur">Te huur</label>
            </div>
        </div>

        <div class="field">
            <label for="price">Prijs</label>
            <input type="number" step="0.01" id="price" name="price" placeholder="Prijs">
        </div>

        <div class="field">
            <label for="city">Stad</label>
            <input type="text" id="city" name="city" placeholder="Stad">
        </div>

        <div class="field">
            <label for="zip">Postcode</label>
            <input type="text" id="zip" name="zip" placeholder="Postcode">
        </div>

        <div class="field">
            <label for="street">Straat</label>
            <input type="text" id="street" name="street" placeholder="Straat">
        </div>

        <div class="field">
            <label for="house_number">Huisnummer</label>
            <input type="text" id="house_number" name="house_number" placeholder="Huisnummer">
        </div>

        <div class="field">
            <label for="country">Land</label>
            <input type="text" id="country" name="country" placeholder="Land">
        </div>

        <div class="field">
            <label for="bedrooms">Slaapkamers</label>
            <input type="number" id="bedrooms" name="bedrooms" placeholder="Slaapkamers">
        </div>

        <div class="field">
            <label for="bathrooms">Badkamers</label>
            <input type="number" id="bathrooms" name="bathrooms" placeholder="Badkamers">
        </div>

        <div class="field">
            <label for="toilets">Toiletten</label>
            <input type="number" id="toilets" name="toilets" placeholder="Toiletten">
        </div>

        <div class="field">
            <label for="surface_living">Woonoppervlakte</label>
            <input type="number" step="0.01" id="surface_living" name="surface_living" placeholder="Woonoppervlakte">
        </div>

        <div class="field">
            <label for="surface_total">Grondoppervlakte</label>
            <input type="number" step="0.01" id="surface_total" name="surface_total" placeholder="Grondoppervlakte">
        </div>

        <div class="field">
            <label for="surface_garden">Tuinoppervlakte</label>
            <input type="number" step="0.01" id="surface_garden" name="surface_garden" placeholder="Tuinoppervlakte">
        </div>

        <div class="field">
            <label for="surface_terrace">Terrasoppervlakte</label>
            <input type="number" step="0.01" id="surface_terrace" name="surface_terrace" placeholder="Terrasoppervlakte">
        </div>

        <div class="field">
            <label>Tuin</label>

            <div class="radio-group">
                <input type="radio" id="tuin" name="has_garden" value="1">
                <label for="tuin">Tuin</label>

                <input type="radio" id="geenTuin" name="has_garden" value="0">
                <label for="geenTuin">Geen tuin</label>
            </div>
        </div>

        <div class="field">
            <label>Terras</label>

            <div class="radio-group">
                <input type="radio" id="terras" name="has_terrace" value="1">
                <label for="terras">Terras</label>

                <input type="radio" id="geenTerras" name="has_terrace" value="0">
                <label for="geenTerras">Geen terras</label>
            </div>
        </div>

        <div class="field">
            <label>Garage</label>

            <div class="radio-group">
                <input type="radio" id="garage" name="has_garage" value="1">
                <label for="garage">Garage</label>

                <input type="radio" id="geenGarage" name="has_garage" value="0">
                <label for="geenGarage">Geen garage</label>
            </div>
        </div>

        <div class="field">
            <label>Parking</label>

            <div class="radio-group">
                <input type="radio" id="parking" name="has_parking" value="1">
                <label for="parking">Parking</label>

                <input type="radio" id="geenParking" name="has_parking" value="0">
                <label for="geenParking">Geen parking</label>
            </div>
        </div>

        <div class="field">
            <label for="construction_year">Bouwjaar</label>
            <input type="number" id="construction_year" name="construction_year" placeholder="Bouwjaar">
        </div>

        <div class="field">
            <label for="epc_label">EPC-label</label>
            <input type="text" id="epc_label" name="epc_label" placeholder="EPC-label">
        </div>

        <div class="field">
            <label for="energy_performance">Energieverbruik</label>
            <input type="number" step="0.01" id="energy_performance" name="energy_performance" placeholder="Energieverbruik">
        </div>

        <div class="field">
            <label for="available_from">Beschikbaar vanaf</label>
            <input type="date" id="available_from" name="available_from">
        </div>

        <div class="field">
            <label>Status</label>

            <div class="radio-group">
                <input type="radio" id="beschikbaar" name="status" value="beschikbaar">
                <label for="beschikbaar">Beschikbaar</label>

                <input type="radio" id="verkocht" name="status" value="verkocht">
                <label for="verkocht">Verkocht</label>

                <input type="radio" id="verhuurd" name="status" value="verhuurd">
                <label for="verhuurd">Verhuurd</label>

                <input type="radio" id="inOptie" name="status" value="inOptie">
                <label for="inOptie">In optie</label>
            </div>
        </div>

        <div class="field">
            <label for="description">Beschrijving</label>
            <textarea id="description" name="description" placeholder="Beschrijving"></textarea>
        </div>

        <div class="field">
            <label for="main_photo">Hoofdfoto</label>
            <input
                type="url"
                id="main_photo"
                name="main_photo"
                placeholder="https://images.unsplash.com/..."
            >
        </div>

        <button type="submit">Voeg pand toe</button>

    </form>

</div>

</body>
</html>