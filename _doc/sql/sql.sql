CREATE DATABASE forecast;
CREATE USER 'andrey'@'localhost' IDENTIFIED BY 'password!';
GRANT ALL PRIVILEGES ON forecast.* TO 'andrey'@'localhost';
FLUSH PRIVILEGES;
EXIT;

CREATE TABLE user (
    id int PRIMARY KEY AUTO_INCREMENT,
    login varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    password_hash varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    active tinyint(1) NOT NULL default 1,
    created_on DATETIME default NULL
) ENGINE = InnoDB;

INSERT INTO `user` (`login`, `password_hash`, `active`, `created_on`)
 VALUES ('DemoUser', '$2y$12$.snRzgKHGZ/JeS6gmVDB3eKDzUTO7mrswCs/7GfYgszxZuPcgGVp.', 1, NOW());

CREATE TABLE search_history (
    id tinyint PRIMARY KEY AUTO_INCREMENT,
    user_id int UNSIGNED NOT NULL,
    location_code MEDIUMINT UNSIGNED NOT NULL,
    updated_on DATETIME default NULL
)ENGINE = InnoDB;

CREATE TABLE session (
    id int PRIMARY KEY AUTO_INCREMENT,
    identity int UNSIGNED NOT NULL,
    cookie_hash CHAR(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    seconds_valid int NOT NULL,
    updated_on DATETIME default NULL
)ENGINE = InnoDB;
