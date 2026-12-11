-- TroleSmart V2 · ajustes: sentido de rutas y reportes, expresos sin ruta fija
-- Ejecutar UNA sola vez, sentencia por sentencia, ANTES de copiar el código nuevo.

-- 1) Rutas: sentido de cada recorrido
ALTER TABLE rutas ADD COLUMN sentido ENUM('Norte-Sur','Sur-Norte') NULL AFTER nombre;

-- La C3 tenía los nombres invertidos: Quitumbe (sur) -> Colón (norte) es Sur-Norte.
-- (los patrones evitan tildes para que funcionen con cualquier codificación del cliente)
UPDATE rutas SET nombre = REPLACE(nombre, 'C3 Norte-Sur', 'C3 Sur-Norte') WHERE nombre LIKE 'C3 Norte-Sur | Quitumbe%';
UPDATE rutas SET nombre = REPLACE(nombre, 'C3 Sur-Norte', 'C3 Norte-Sur') WHERE nombre LIKE 'C3 Sur-Norte | %Quitumbe';

UPDATE rutas SET sentido = 'Norte-Sur' WHERE nombre LIKE '% Norte-Sur |%';
UPDATE rutas SET sentido = 'Sur-Norte' WHERE nombre LIKE '% Sur-Norte |%';

-- 2) Reportes: sentido de la estación (NULL = sin especificar o no aplica)
ALTER TABLE reportes ADD COLUMN sentido ENUM('Norte-Sur','Sur-Norte') NULL AFTER tipo;

-- 3) Unidades: la ruta solo existe mientras la unidad va en recorrido
ALTER TABLE unidades MODIFY COLUMN ruta_id INT(11) NULL;

UPDATE unidades SET ruta_id = NULL WHERE inicio_viaje IS NULL;

-- Comprobaciones:
-- SELECT id, nombre, sentido FROM rutas;        -- las 6 rutas con sentido; C3 corregida
-- SELECT codigo, estado, ruta_id FROM unidades; -- ruta_id vacío salvo las que van en servicio
