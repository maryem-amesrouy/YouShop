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
    FOREIGN KEY (categorie_id) REFERENCES categorie(id) ON DELETE CASCADE

);



CREATE TABLE IF NOT EXISTS produit_tag (
    tags_id INT,
    produit_id INT,
    PRIMARY KEY (tags_id , produit_id),
    FOREIGN KEY (tags_id) REFERENCES tags (id) ON DELETE CASCADE ,
    FOREIGN KEY (produit_id) REFERENCES produit(id) ON DELETE CASCADE
);







INSERT INTO categorie (nom , descriptions) 
VALUE   ('Coffrets cadeaux', 'Ensemble de coffrets composés de plusieurs articles .'),
        ('Mode & Accessoires','Collection accessoires des sacs, des bracelets et autres articles.'),
        ('Parfumerie','Gamme de parfums et de fragrances  pour hommes et femmes.'),
        ('Beauté','Gamme de parfums et de fragrances pour hommes et femmes.'),
        ('Produits religieux','Articles religieux comprenant des tapis de prière des Corans et tasbihs.'),
        ('Décoration','Articles décoratifs destinés à embellir les espaces et créer une ambiance .'),
        ('Personnalisation','Produits personnalisables selon les préférences.'),
        ('Idées cadeaux','Sélection de produits originaux adaptés aux anniversaires.');
UPDATE categorie SET descriptions = 'Ensemble de coffrets composés de plusieurs articles .' WHERE id = 1;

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
VALUE (31,1),
      (39,2),
      (37,3),
      (34,4),
      (38,5),
      (39,6),
      (32,7),
      (35,8),
      (36,9),
      (31,10);
    






