
<?php

class Database
{
    private string $host = "127.0.0.1";
    private string $port = "5432";
    private string $database = "finditcampus";
    private string $username = "postgres";

    public function connect(): PDO
    {
        // Read password from environment variable
        $password = getenv("FINDITCAMPUS_DB_PASSWORD");

        if ($password === false || $password === "") {
            throw new RuntimeException(
                "Database password is not configured. Set FINDITCAMPUS_DB_PASSWORD."
            );
        }

        $dsn = sprintf(
            "pgsql:host=%s;port=%s;dbname=%s",
            $this->host,
            $this->port,
            $this->database
        );

        try {
            $pdo = new PDO(
                $dsn,
                $this->username,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );

            return $pdo;

        } catch (PDOException $e) {
            error_log(
                "FindItCampus database connection failed: "
                . $e->getMessage()
            );

            throw new RuntimeException(
                "Database connection failed."
            );
        }
    }
}
