-- Migración: opción de Mi perfil para mostrar (o no) los precios de temporada
-- en la ficha pública. Encendida por defecto (se publican, como antes); al
-- apagarla, las temporadas se siguen usando para calcular el total.
-- Ejecutar UNA sola vez.

ALTER TABLE users
  ADD COLUMN mostrar_temporadas_publico TINYINT(1) NOT NULL DEFAULT 1;
