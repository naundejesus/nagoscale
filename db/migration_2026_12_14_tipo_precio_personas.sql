-- Tipo de inmueble (cabaña, apartamento, alojamiento) y precio según el número de personas.
-- Solo para instalaciones que ya existen; una instalación nueva usa db/schema.sql.
-- personas_incluidas: cuántas personas cubre el precio por noche.
-- precio_persona_adicional: lo que se suma por cada persona extra, por noche.
ALTER TABLE apartamentos
  ADD COLUMN tipo VARCHAR(20) NULL AFTER nombre,
  ADD COLUMN personas_incluidas SMALLINT UNSIGNED NULL AFTER precio_fin_semana,
  ADD COLUMN precio_persona_adicional DECIMAL(12,2) NULL AFTER personas_incluidas,
  ADD INDEX idx_apartamentos_tipo (tipo);
