<?php
class Model {
    protected static $pdo = null;

    // Llamar desde index.php una vez: Model::setConnection($pdo);
    public static function setConnection(PDO $pdo) {
        self::$pdo = $pdo;
    }

    // ✅ CAMBIAR DE protected A public
    public static function getConnection() {
        if (!self::$pdo) {
            // Intento de fallback a variable global por si alguien la dejó allí
            if (isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) {
                self::$pdo = $GLOBALS['pdo'];
            } else {
                throw new Exception("No hay conexión a la base de datos. Llama a Model::setConnection(\$pdo) antes de usar los modelos.");
            }
        }
        return self::$pdo;
    }
}