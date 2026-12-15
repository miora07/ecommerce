create table Categorie(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);
INSERT INTO categorie (nom) VALUES ('MEN'),('WOMEN'),('KID');

create table produit(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL,
    description TEXT,
    note INTEGER,
    photo TEXT,
    categorie_id INTEGER
)

insert into produit (nom,prix,description,note,categorie_id) VALUES('short',25000,'short de sport',1)