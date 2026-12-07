-- Horario opcional de colación para contratos individuales y masivos.
SET @existe_inicio = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contratos' AND COLUMN_NAME = 'hora_inicio_colacion'
);
SET @sql_inicio = IF(
    @existe_inicio = 0,
    'ALTER TABLE contratos ADD COLUMN hora_inicio_colacion TIME NULL AFTER colacion_imputable_tiempo',
    'SELECT 1'
);
PREPARE stmt_inicio FROM @sql_inicio;
EXECUTE stmt_inicio;
DEALLOCATE PREPARE stmt_inicio;

SET @existe_termino = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'contratos' AND COLUMN_NAME = 'hora_termino_colacion'
);
SET @sql_termino = IF(
    @existe_termino = 0,
    'ALTER TABLE contratos ADD COLUMN hora_termino_colacion TIME NULL AFTER hora_inicio_colacion',
    'SELECT 1'
);
PREPARE stmt_termino FROM @sql_termino;
EXECUTE stmt_termino;
DEALLOCATE PREPARE stmt_termino;
