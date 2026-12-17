SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS tareas (
  id     INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(200) NOT NULL,
  hecho  TINYINT(1)   NOT NULL DEFAULT 0,
  creado TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tareas (titulo, hecho) VALUES
  ('Instalar Portainer', 1),
  ('Desplegar el stack LAMP', 0),
  ('Hacer la copia de seguridad', 0);
