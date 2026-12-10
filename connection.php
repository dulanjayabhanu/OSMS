<?php

    class Database{
        public static $connection;

        public static function setUpConnection() {
            if(!isset(Database::$connection)){
                Database::$connection = new mysqli(
                    getenv("DB_HOST") ?: "localhost",
                    getenv("DB_USER") ?: "root",
                    getenv("DB_PASS") !== false ? getenv("DB_PASS") : "",
                    getenv("DB_NAME") ?: "osms",
                    "3306"
                );
                Database::$connection->set_charset("utf8mb4");
            }
        }

        public static function query($sql, $types = "", $params = []){
            Database::setUpConnection();

            $types = str_repeat("s", count($params));

            if(substr_count($sql, "?") !== count($params)){
                error_log("SQL bind mismatch in: " . $sql);
                return false;
            }

            $statement = Database::$connection->prepare($sql);
            if(!$statement){
                error_log("SQL prepare failed: " . Database::$connection->error);
                return false;
            }

            if($types !== ""){
                $statement->bind_param($types, ...$params);
            }

            if(!$statement->execute()){
                error_log("SQL execute failed: " . $statement->error);
                $statement->close();
                return false;
            }

            $result = $statement->get_result();

            if($result === false){
                $affected = $statement->affected_rows;
                $statement->close();
                return $affected;
            }

            $statement->close();
            return $result;
        }

        // wrapper method with new $types, $params paramter list (still support for old search and insertUpdateDelete method calls)
        public static function search($q, $types = "", $params = []){
            return Database::query($q, $types, $params);
        }
            
        // wrapper method with new $types, $params paramter list (still support for old search and insertUpdateDelete method calls)
        public static function insertUpdateDelete($q, $types = "", $params = []){
            return Database::query($q, $types, $params);
        }
    }

?>