<?php

namespace Davia\IntegracaoBancoPdo\Connection;
use PDO;

class Connection
{
    public static function createConnection() { 
        $dataBasePath = __DIR__ . '/banco.sqlite'; 
        $conn = new PDO('sqlite:' . $dataBasePath); 
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    }
}
