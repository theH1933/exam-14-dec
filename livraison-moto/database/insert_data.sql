USE livraison_moto;

-- Données de référence (nécessaires au formulaire de saisie des tournées)
INSERT INTO MOTO (MARQUE, KILOMETRAGE, IMMATRICULATION) VALUES
    ('Honda',   12000, '1234 TBA'),
    ('Yamaha',   8500, '5678 TBB'),
    ('Suzuki',  15300, '9012 TBC'),
    ('TVS',      3200, '3456 TBD');

INSERT INTO LIVREUR (NOM, PRENOM) VALUES
    ('Rakoto',   'Andry'),
    ('Rabe',     'Mialy'),
    ('Randria',  'Tiana'),
    ('Razafy',   'Hery');

INSERT INTO DEPOT (LIEU) VALUES
    ('Dépôt Behoririka'),
    ('Dépôt Ankorondrano');

INSERT INTO ZONE (NOM) VALUES
    ('Analakely'),
    ('Ivandry'),
    ('Ambohijatovo'),
    ('Ankadifotsy');

-- km aller pour chaque couple (dépôt, zone)
INSERT INTO DISTANCE (ID_DEPOT, ID_ZONE, KM) VALUES
    (1, 1, 2.5), (1, 2, 6.0), (1, 3, 3.0), (1, 4, 2.0),
    (2, 1, 5.0), (2, 2, 2.5), (2, 3, 5.5), (2, 4, 4.0);

-- Tournées, pannes, paramètres : à compléter (partie 2 du TODO)
