-- Immo basisdatabase
-- Importeren in phpMyAdmin:
-- 1. Maak een database aan, bv. immo_db
-- 2. Ga naar Importeren
-- 3. Upload dit .sql bestand

DROP TABLE IF EXISTS property_photos;
DROP TABLE IF EXISTS properties;

CREATE TABLE properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    property_type ENUM('huis', 'appartement', 'studio', 'villa', 'grond', 'kantoor') NOT NULL,
    goal ENUM('te koop', 'te huur') NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    city VARCHAR(100) NOT NULL,
    zip VARCHAR(10) NOT NULL,
    street VARCHAR(120) NOT NULL,
    house_number VARCHAR(20) NOT NULL,
    country VARCHAR(80) DEFAULT 'België',
    bedrooms INT DEFAULT 0,
    bathrooms INT DEFAULT 0,
    toilets INT DEFAULT 0,
    surface_living INT DEFAULT NULL,
    surface_total INT DEFAULT NULL,
    surface_garden INT DEFAULT NULL,
    surface_terrace INT DEFAULT NULL,
    has_garden BOOLEAN DEFAULT FALSE,
    has_terrace BOOLEAN DEFAULT FALSE,
    has_garage BOOLEAN DEFAULT FALSE,
    has_parking BOOLEAN DEFAULT FALSE,
    construction_year INT DEFAULT NULL,
    epc_label VARCHAR(5) DEFAULT NULL,
    energy_performance INT DEFAULT NULL,
    available_from DATE DEFAULT NULL,
    status ENUM('beschikbaar', 'verkocht', 'verhuurd', 'in optie') DEFAULT 'beschikbaar',
    description TEXT,
    main_photo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE property_photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    photo_url VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 1,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

INSERT INTO properties
(title, property_type, goal, price, city, zip, street, house_number, bedrooms, bathrooms, toilets,
 surface_living, surface_total, surface_garden, surface_terrace, has_garden, has_terrace, has_garage,
 has_parking, construction_year, epc_label, energy_performance, available_from, status, description, main_photo)
VALUES
('Gezellige gezinswoning met tuin', 'huis', 'te koop', 365000, 'Leuven', '3000', 'Naamsestraat', '124', 3, 1, 2, 145, 280, 110, 18, TRUE, TRUE, TRUE, TRUE, 1998, 'B', 145, '2026-08-01', 'beschikbaar', 'Instapklare woning met lichtrijke leefruimte, ruime tuin en garage.', 'https://images.unsplash.com/photo-1568605114967-8130f3a36994'),
('Modern appartement centrum', 'appartement', 'te huur', 950, 'Mechelen', '2800', 'Bruul', '8', 2, 1, 1, 88, NULL, NULL, 12, FALSE, TRUE, FALSE, TRUE, 2016, 'A', 86, '2026-07-01', 'beschikbaar', 'Modern appartement vlak bij winkels, station en openbaar vervoer.', 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267'),
('Ruime villa in groene buurt', 'villa', 'te koop', 725000, 'Gent', '9000', 'Parklaan', '45', 4, 2, 3, 260, 850, 500, 35, TRUE, TRUE, TRUE, TRUE, 2007, 'B', 132, '2026-09-15', 'beschikbaar', 'Luxueuze villa met veel privacy, grote tuin en dubbele garage.', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c'),
('Studio nabij universiteit', 'studio', 'te huur', 620, 'Brussel', '1000', 'Kardinaal Mercierstraat', '17', 1, 1, 1, 42, NULL, NULL, 4, FALSE, TRUE, FALSE, FALSE, 2012, 'C', 211, '2026-06-15', 'beschikbaar', 'Compacte studio ideaal voor student of starter.', 'https://images.unsplash.com/photo-1493809842364-78817add7ffb'),
('Halfopen bebouwing met garage', 'huis', 'te koop', 410000, 'Hasselt', '3500', 'Kempische Steenweg', '203', 3, 1, 2, 155, 390, 160, 20, TRUE, TRUE, TRUE, TRUE, 1987, 'C', 230, '2026-10-01', 'in optie', 'Goed onderhouden halfopen woning met garage en zonnige tuin.', 'https://images.unsplash.com/photo-1570129477492-45c003edd2be'),
('Nieuwbouwappartement met terras', 'appartement', 'te koop', 298000, 'Antwerpen', '2000', 'Lange Leemstraat', '76', 2, 1, 1, 92, NULL, NULL, 16, FALSE, TRUE, FALSE, TRUE, 2024, 'A', 45, '2026-12-01', 'beschikbaar', 'Energiezuinig nieuwbouwappartement met ondergrondse parking.', 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688'),
('Charmante woning nabij centrum', 'huis', 'te koop', 289000, 'Kortrijk', '8500', 'Doorniksewijk', '55', 2, 1, 1, 118, 210, 70, 10, TRUE, TRUE, FALSE, FALSE, 1965, 'D', 352, '2026-08-15', 'beschikbaar', 'Charmante woning met renovatiemogelijkheden op goede locatie.', 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6'),
('Kantoorruimte met parking', 'kantoor', 'te huur', 1450, 'Roeselare', '8800', 'Industrieweg', '12', 0, 1, 2, 180, NULL, NULL, NULL, FALSE, FALSE, FALSE, TRUE, 2005, 'B', 158, '2026-07-15', 'beschikbaar', 'Professionele kantoorruimte met vergaderzaal en meerdere parkeerplaatsen.', 'https://images.unsplash.com/photo-1497366754035-f200968a6e72'),
('Bouwgrond residentiële ligging', 'grond', 'te koop', 185000, 'Aalst', '9300', 'Groenstraat', '91', 0, 0, 0, NULL, 620, NULL, NULL, FALSE, FALSE, FALSE, FALSE, NULL, NULL, NULL, NULL, 'beschikbaar', 'Mooi perceel bouwgrond geschikt voor open bebouwing.', 'https://images.unsplash.com/photo-1500382017468-9049fed747ef'),
('Penthouse met groot terras', 'appartement', 'te koop', 595000, 'Oostende', '8400', 'Zeedijk', '101', 3, 2, 2, 135, NULL, NULL, 48, FALSE, TRUE, FALSE, TRUE, 2019, 'A', 72, '2026-09-01', 'beschikbaar', 'Stijlvol penthouse met zeezicht, groot terras en hoogwaardige afwerking.', 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c');

INSERT INTO property_photos (property_id, photo_url, sort_order) VALUES
(1, 'https://images.unsplash.com/photo-1568605114967-8130f3a36994', 1),
(1, 'https://images.unsplash.com/photo-1600585154526-990dced4db0d', 2),
(2, 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267', 1),
(2, 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688', 2),
(3, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c', 1),
(3, 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3', 2),
(4, 'https://images.unsplash.com/photo-1493809842364-78817add7ffb', 1),
(5, 'https://images.unsplash.com/photo-1570129477492-45c003edd2be', 1),
(6, 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688', 1),
(7, 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6', 1),
(8, 'https://images.unsplash.com/photo-1497366754035-f200968a6e72', 1),
(9, 'https://images.unsplash.com/photo-1500382017468-9049fed747ef', 1),
(10, 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c', 1),
(10, 'https://images.unsplash.com/photo-1600566752355-35792bedcfea', 2);
