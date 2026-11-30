-- Catálogo inicial: 20 productos de las 4 líneas, con su ficha técnica.
-- Marcas y productos de ejemplo para el prototipo. Compatible con MySQL y SQLite (pruebas).
-- imagen_url: fotos reales de Wikimedia Commons con licencia libre (créditos en frontend/creditos.html).
-- Si una foto no carga, la página muestra la ilustración frontend/img/productos/N.svg.
-- Para usar una foto propia: guardarla en frontend/img/productos/ y ejecutar, por ejemplo,
-- UPDATE productos SET imagen_url = 'img/productos/1.jpg' WHERE id_producto = 1;

INSERT INTO productos (id_producto, id_categoria, nombre, marca, precio, stock, estado, imagen_url) VALUES
 (1, 1, 'Proteína Whey Core 2 lb', 'Core Nutrition', 189900, 25, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Orgain_organic_protein_powder.jpg?width=800'),
 (2, 1, 'Proteína Whey Core 5 lb', 'Core Nutrition', 389900, 12, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Apollo_Chocolate_Peanut_Butter_Protein_Powder.jpg?width=800'),
 (3, 1, 'Creatina monohidratada 300 g', 'Core Nutrition', 99900, 40, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Creatine_monohydrate_powder.jpg?width=800'),
 (4, 1, 'Pre-entreno Ignite 30 servicios', 'Volt Labs', 119900, 18, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Protein_Powder_in_a_Blender_Bottle_%2844547157820%29.jpg?width=800'),
 (5, 1, 'Bebida hidratante en polvo 1 kg', 'Volt Labs', 54900, 30, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Power_Pro_-_Whey_Protein.jpg?width=800'),
 (6, 2, 'Camiseta dry-fit hombre', 'Athletic Core', 69900, 50, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Ironed_black_T-shirt_%28002%29.JPG?width=800'),
 (7, 2, 'Licra de compresión mujer', 'Athletic Core', 89900, 35, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Woman-in-black-tank-top-and-black-leggings-doing-yoga-3823063.jpg?width=800'),
 (8, 2, 'Pantaloneta de entrenamiento', 'Pulse Wear', 59900, 40, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Pro_Volleyball_Shorts.jpg?width=800'),
 (9, 2, 'Tenis de entrenamiento cross', 'Pulse Wear', 289900, 15, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/On_Cloudflow_running_shoes.jpg?width=800'),
 (10, 2, 'Buzo con capota', 'Athletic Core', 129900, 20, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/White_hoodie_made_by_COQ_manufacture.jpg?width=800'),
 (11, 3, 'Mancuernas hexagonales 10 kg (par)', 'Iron Base', 229900, 8, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Gym_Dumbbells_For_Working_Out_%28193383405%29.jpeg?width=800'),
 (12, 3, 'Disco olímpico 20 kg', 'Iron Base', 259900, 6, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Weight_plates.jpg?width=800'),
 (13, 3, 'Kit de bandas elásticas x5', 'FlexPro', 64900, 45, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Resistance_Band.jpg?width=800'),
 (14, 3, 'Kettlebell 12 kg', 'Iron Base', 149900, 10, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Competition_kettlebell_16_kilo.jpg?width=800'),
 (15, 3, 'Lazo de velocidad con rodamientos', 'FlexPro', 39900, 60, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Exercise_equipment_%28rubber_ball%2C_light-weight_dumbbells%2C_jump_rope%29.jpg?width=800'),
 (16, 4, 'Guantes de boxeo 12 oz', 'Strike Gear', 179900, 14, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Boxing_gloves_Bail_10-OZ_%281%29.jpg?width=800'),
 (17, 4, 'Guantes de boxeo 16 oz', 'Strike Gear', 199900, 3, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Black_boxing_gloves.jpg?width=800'),
 (18, 4, 'Vendas de boxeo 4,5 m (par)', 'Strike Gear', 24900, 80, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Official_bandage_for_amateur_boxing_in_Japan.jpg?width=800'),
 (19, 4, 'Protector bucal termoformable', 'Strike Gear', 19900, 70, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Mouthguard_boxing.jpg?width=800'),
 (20, 4, 'Balón de fútbol N.º 5', 'Pulse Wear', 99900, 25, 'ACTIVO', 'https://commons.wikimedia.org/wiki/Special:FilePath/Just_a_soccer_ball_%2834782492153%29.jpg?width=800');

INSERT INTO ficha_tecnica (id_producto, tabla_nutricional_json, talla, peso_kg, onzas, sabor) VALUES
 (1, '{"porcion": "30 g", "calorias": 120, "proteina_g": 24, "carbohidratos_g": 3, "grasa_g": 1.5, "porciones": 30}', NULL, 0.91, NULL, 'Chocolate'),
 (2, '{"porcion": "30 g", "calorias": 120, "proteina_g": 24, "carbohidratos_g": 3, "grasa_g": 1.5, "porciones": 75}', NULL, 2.27, NULL, 'Vainilla'),
 (3, '{"porcion": "5 g", "calorias": 0, "creatina_g": 5, "porciones": 60}', NULL, 0.3, NULL, 'Sin sabor'),
 (4, '{"porcion": "11 g", "calorias": 10, "cafeina_mg": 200, "beta_alanina_g": 3.2, "porciones": 30}', NULL, 0.33, NULL, 'Frutos rojos'),
 (5, '{"porcion": "35 g", "calorias": 130, "carbohidratos_g": 32, "sodio_mg": 300, "porciones": 28}', NULL, 1.0, NULL, 'Limón'),
 (6, NULL, 'S, M, L, XL', NULL, NULL, NULL),
 (7, NULL, 'S, M, L', NULL, NULL, NULL),
 (8, NULL, 'S, M, L, XL', NULL, NULL, NULL),
 (9, NULL, '37, 38, 39, 40, 41, 42, 43', NULL, NULL, NULL),
 (10, NULL, 'S, M, L, XL', NULL, NULL, NULL),
 (11, NULL, NULL, 20.0, NULL, NULL),
 (12, NULL, NULL, 20.0, NULL, NULL),
 (13, NULL, NULL, 0.6, NULL, NULL),
 (14, NULL, NULL, 12.0, NULL, NULL),
 (15, NULL, NULL, 0.2, NULL, NULL),
 (16, NULL, NULL, NULL, 12, NULL),
 (17, NULL, NULL, NULL, 16, NULL),
 (18, NULL, NULL, NULL, NULL, NULL),
 (19, NULL, NULL, NULL, NULL, NULL),
 (20, NULL, NULL, 0.43, NULL, NULL);
