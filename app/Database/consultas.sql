
use superhero;


CREATE VIEW total_por_publisher_especificos AS
SELECT p.publisher_name, COUNT(*) AS total
FROM superhero s
JOIN publisher p ON s.publisher_id = p.id
WHERE s.publisher_id IN (2, 3, 5,25)
GROUP BY p.publisher_name;

-- Para consultar la vista:
SELECT * FROM total_por_publisher_especificos;


CREATE TABLE superhero.superhero (
  id INT NOT NULL AUTO_INCREMENT,
  superhero_name VARCHAR(200) DEFAULT NULL,
  full_name VARCHAR(200) DEFAULT NULL,
  gender_id INT DEFAULT NULL,
  eye_colour_id INT DEFAULT NULL,
  hair_colour_id INT DEFAULT NULL,
  skin_colour_id INT DEFAULT NULL,
  race_id INT DEFAULT NULL,
  publisher_id INT DEFAULT NULL,
  alignment_id INT DEFAULT NULL,
  height_cm INT DEFAULT NULL,
  weight_kg INT DEFAULT NULL,
  CONSTRAINT pk_superhero PRIMARY KEY (id),
  CONSTRAINT fk_sup_align FOREIGN KEY (alignment_id) REFERENCES superhero.alignment (id),
  CONSTRAINT fk_sup_eyecol FOREIGN KEY (eye_colour_id) REFERENCES superhero.colour (id),
  CONSTRAINT fk_sup_gen FOREIGN KEY (gender_id) REFERENCES superhero.gender (id),
  CONSTRAINT fk_sup_haircol FOREIGN KEY (hair_colour_id) REFERENCES superhero.colour (id),
  CONSTRAINT fk_sup_pub FOREIGN KEY (publisher_id) REFERENCES superhero.publisher (id),
  CONSTRAINT fk_sup_race FOREIGN KEY (race_id) REFERENCES superhero.race (id),
  CONSTRAINT fk_sup_skincol FOREIGN KEY (skin_colour_id) REFERENCES superhero.colour (id)
);


SELECT*FROM superhero;

CREATE VIEW superhero.promedio_peso_publisher AS
SELECT  
    p.publisher_name,
    AVG(s.weight_kg) AS promedio_peso
FROM  
    superhero.superhero s
JOIN 
    superhero.publisher p
ON 
    s.publisher_id = p.id
GROUP BY 
    p.publisher_name;

SELECT*FROM superhero.promedio_peso_publisher;