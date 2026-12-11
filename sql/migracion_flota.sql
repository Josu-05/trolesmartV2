-- TroleSmart V2 · seguimiento de flota y expresos por congestión
-- Ejecutar UNA sola vez en tu base (la de la nube y, si usas, la local), ANTES de copiar el código nuevo.
-- Cada sentencia por separado para que sea compatible con MySQL, MariaDB y TiDB.

-- 1) Estaciones: marca las terminales
ALTER TABLE estaciones ADD COLUMN es_terminal TINYINT(1) NOT NULL DEFAULT 0 AFTER ubicacion;

UPDATE estaciones SET es_terminal = 1 WHERE nombre IN ('El Labrador', 'El Recreo', 'Quitumbe');

-- 2) Unidades: datos del recorrido en curso (NULL = la unidad no está en recorrido)
ALTER TABLE unidades ADD COLUMN inicio_viaje DATETIME NULL AFTER estacion_actual_id;

ALTER TABLE unidades ADD COLUMN estacion_destino_id INT(11) NULL AFTER inicio_viaje;

ALTER TABLE unidades ADD COLUMN estacion_congestion_id INT(11) NULL AFTER estacion_destino_id;

-- Comprobación (debe mostrar 3 terminales):
-- SELECT id, nombre, es_terminal FROM estaciones WHERE es_terminal = 1;
