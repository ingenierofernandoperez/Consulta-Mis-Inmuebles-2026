DELIMITER //
DROP TRIGGER IF EXISTS insert_title_subtitle_property//
CREATE TRIGGER insert_title_subtitle_property
AFTER INSERT ON properties
FOR EACH ROW
BEGIN
DECLARE v_title VARCHAR(255);
DECLARE v_subtitle VARCHAR(255);
IF EXISTS(
    SELECT properties.title, properties.subtitle FROM properties WHERE properties.title = NEW.title AND properties.subtitle = NEW.subtitle
    )
THEN
SET v_title = (
    SELECT (CONCAT(status.name,' ',categories.name,' en el barrio ',neighborhoods.neighborhood_name,' de ',cities.city_name,', ',states.state_name,' - ',countries.country_name)) FROM properties
    INNER JOIN countries ON (properties.country_code = countries.country_code)
    INNER JOIN states ON (properties.state_code = states.state_code)
    INNER JOIN cities ON (properties.city_code = cities.city_code)
    INNER JOIN neighborhoods ON (properties.neighborhood_id = neighborhoods.id)
    INNER JOIN status ON (properties.status_id = status.id)
    INNER JOIN categories ON (properties.category_id = categories.id)
    WHERE properties.title IS NULL
    ORDER BY properties.id DESC
    LIMIT 1
    );
SET v_subtitle = (
    SELECT users.id, CONCAT('Por: ',users.fullname) FROM properties
    INNER JOIN users ON (properties.agent_id = users.id)
    WHERE properties.subtitle IS NULL
    ORDER BY users.id DESC
    LIMIT 1
    );
UPDATE properties SET properties.title = v_title AND properties.subtitle = v_subtitle WHERE properties.title=NEW.title AND properties.subtitle=NEW.subtitle;
END IF;
END //
DELIMITER ;
