<?php
//Para utilizar db en otros archivos
//$db= Db:getInstance();

require_once 'config.php';
use PDO;
use PDOException;


class Db
{
    private static ?Db $instance = null;
    private static ?PDO $pdo =null;

    private function __construct(){
        self::conectar();
    }
    public static function getInstance(): self{
        if(self::$instance ===null) {
            self::$instance =new Db();
        }
        return self::$instance;
    }
    private static function conectar(): void{
        $dns = "mysql:host=" . HOSTNAME . ";dbname=" . DBNAME;
        try{
            if (self::$pdo == null) {
                self::$pdo = new PDO(
                    $dns,
                    USERNAME,
                    PASSWORD,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                );
            }
        } catch (PDOException $e) {
            throw new PDOException($e->getMessage());
        }
    }
    public function getConnection(): PDO
    {
        return self::$pdo;
    }

    /*
    |--------------------------------------------------------------------------
    | FUNCIONALIDADES GENERALES
    |--------------------------------------------------------------------------
    */

    public function select(string $sql, array $parametros = []): array
    {
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchAll();
    }

    public function selectOne(string $sql, array $parametros = []): array|false
    {
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetch();
    }

    public function insert(string $sql, array $parametros = []): int
    {
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute($parametros);

        return (int) self::$pdo->lastInsertId();
    }

    public function update(string $sql, array $parametros = []): bool
    {
        $stmt = self::$pdo->prepare($sql);

        return $stmt->execute($parametros);
    }

    public function delete(string $sql, array $parametros = []): bool
    {
        $stmt = self::$pdo->prepare($sql);

        return $stmt->execute($parametros);
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSACCIONES
    |--------------------------------------------------------------------------
    */

    public function beginTransaction(): bool
    {
        return self::$pdo->beginTransaction();
    }

    public function commit(): bool
    {
        return self::$pdo->commit();
    }

    public function rollBack(): bool
    {
        return self::$pdo->rollBack();
    }
}
