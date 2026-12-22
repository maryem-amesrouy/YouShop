CREATE DATABASE youshop;
USE  youshop;
CREATE TABLE categorie(
    id INT AUTO_INCREMENT PRIMARY KEY ,
    nom VARCHAR(200)
);

CREATE TABLE tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(200)
    descriptions VARCHAR(200)
);

CREATE TABLE produit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(200) NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    quantité INT NOT NULL ,
    descriptions VARCHAR(200),
    categorie_id INT NOT NULL,
    FOREIGN KEY categorie_id REFERENCES categorie(id),

);

CREATE TABLE produit_tag (
    tags_id,
    produit_id,
    PRIMARY KEY (tags_id , produit_id),
    FOREIGN KEY tags_id REFERENCES tags (id),
    FOREIGN KEY categorie_id REFERENCES categorie(id),
);

INSERT INTO categorie (nom) 
VALUE   ('Coffrets cadeaux'),
        ('Mode & Accessoires'),
        ('Parfumerie'),
        ('Beauté'),
        ('Produits religieux'),
        ('Décoration'),
        ('Personnalisation'),
        ('Idées cadeaux');

INSERT INTO produit (nom , prix , quantité , categorie_id ,descriptions )
VALUE   ('Box Cadeau Homme',250,15,1,'Coffret contenant une montre, un parfum et des accessoires.'),
    	('Montre classique',150,10,2,'Montre élégante adaptée à toutes les occasions.'),
    	('Box Cadeau Femme',200,20,1,'Coffret avec des accessoires et des produits de beauté.'),
    	('Parfum Oud',120,8,3,'Parfum aux notes orientales et boisées.'),
    	('Coffret Ramadan',180,12,5,'Coffret contenant un tapis de prière, un Coran et un tasbih.'),
    	('Sac à main',220,7,2,'Sac moderne et pratique pour femme.'),
    	('Bracelet doré',80,25,2,'Bracelet élégant pour compléter une tenue.'),
    	('Box Mystère',300,5,1,'Coffret surprise personnalisé selon les préférences du client.'),
    	('Bougie parfumée',60,18,6,'Bougie décorative avec un parfum agréable.'),
    	('Porte-clés personnalisé',40,30,7,'Porte-clés personnalisable selon les demandes du client.');

INSERT INTO tag (nom , descriptions)
VALUE   ('Nouveau Produit' 'récemment ajouté au catalogue.'),
    	('Promotion'	,'Produit proposé avec une réduction de prix.'),
    	('Best-seller' ,'Produit parmi les plus vendus.'),
    	('Tendance' ,'Produit populaire sur les réseaux sociaux.'),
    	('Personnalisable','Produit pouvant être personnalisé selon le client.'),
    	('Fait main','Produit fabriqué artisanalement.'),
    	('Idée cadeau','Produit idéal pour offrir.'),
    	('Édition limitée','Produit disponible en quantité limitée.'),
    	('Disponible','Produit actuellement en stock.'),
    	('Rupture de stock','Produit temporairement indisponible.');

INSERT INTO produit_tag ( tags_id,produit_id)
VALUE (3,1),
      (9,2),
      (7,3),
      (4,4),
      (8,5),
      (9,6),
      (2,7),
      (5,8),
      (6,9),
      (1,10);
      



