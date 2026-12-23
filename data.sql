CREATE DATABASE IF NOT EXISTS youshop;
USE  youshop;
CREATE TABLE IF NOT EXISTS categorie(
    id INT AUTO_INCREMENT PRIMARY KEY ,
    nom VARCHAR (200),
    descriptions VARCHAR (200)
);


CREATE TABLE IF NOT EXISTS tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR (200),
    descriptions VARCHAR (200)
);


CREATE TABLE IF NOT EXISTS produit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR (200) NOT NULL,
    prix DECIMAL (10,2) NOT NULL,
    quantite INT NOT NULL ,
    descriptions VARCHAR (200),
    categorie_id INT NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)

);

CREATE TABLE IF NOT EXISTS produit_tag (
    tags_id INT,
    produit_id INT,
    PRIMARY KEY (tags_id , produit_id),
    FOREIGN KEY (tags_id) REFERENCES tags (id),
    FOREIGN KEY (produit_id) REFERENCES produit(id)
);


INSERT INTO categorie (nom , descriptions) 
VALUE   ('Coffrets cadeaux', 'Ensemble de coffrets composés de plusieurs articles soigneusement sélectionnés pour offrir lors de différentes occasions.'),
        ('Mode & Accessoires','Collection accessoires de mode comprenant des montres, des sacs, des bracelets et autres articles pour compléter une tenue.'),
        ('Parfumerie','Gamme de parfums et de fragrances proposant différentes senteurs pour hommes et femmes.'),
        ('Beauté','Gamme de parfums et de fragrances proposant différentes senteurs pour hommes et femmes.'),
        ('Produits religieux','Articles religieux comprenant des tapis de prière, des Corans, des tasbihs et autres accessoires spirituels.'),
        ('Décoration','Articles décoratifs destinés à embellir les espaces et créer une ambiance agréable, comme les bougies parfumées.'),
        ('Personnalisation','Produits personnalisables selon les préférences, les besoins et les demandes spécifiques des clients.'),
        ('Idées cadeaux','Sélection de produits originaux adaptés aux anniversaires, fêtes, célébrations et occasions spéciales.');

INSERT INTO produit (nom , prix , quantite , categorie_id ,descriptions )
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

INSERT INTO tags (nom , descriptions)
VALUE   ('Nouveau Produit' ,'récemment ajouté au catalogue.'),
    	('Promotion'	,'Produit proposé avec une réduction de prix.'),
    	('Best-seller' ,'Produit parmi les plus vendus.'),
    	('Tendance' ,'Produit populaire sur les réseaux sociaux.'),
    	('Personnalisable','Produit pouvant être personnalisé selon le client.'),
    	('Fait main','Produit fabriqué artisanalement.'),
    	('Idée cadeau','Produit idéal pour offrir.'),
    	('Édition limitée','Produit disponible en quantité limitée.'),
    	('Disponible','Produit actuellement en stock.'),
    	('Rupture de stock','Produit temporairement indisponible.');

INSERT IGNORE INTO produit_tag ( tags_id,produit_id)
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
    






