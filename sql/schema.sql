CREATE TABLE categorie (id INTEGER PRIMARY KEY AUTOINCREMENT, nom TEXT NOT NULL);
CREATE TABLE produit (
  id INTEGER PRIMARY KEY AUTOINCREMENT, nom TEXT NOT NULL, prix REAL,
  description TEXT, note INTEGER, photo TEXT,
  categorie_id INTEGER REFERENCES categorie(id));
CREATE TABLE photo_produit (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  produit_id INTEGER REFERENCES produit(id), fichier TEXT);
INSERT INTO categorie (nom) VALUES ('Men''s'),('Women''s'),('Kid''s');
-- + au moins 3 produits par catégorie (men-01.jpg, women-01.jpg, kid-01.jpg...)