<?php

use Davia\IntegracaoBancoPdo\Books\Books;
use Davia\IntegracaoBancoPdo\Connection\Connection;
use Davia\IntegracaoBancoPdo\Model\Model;

require_once "vendor/autoload.php";

try{

    $book = new Books(4, "Coding", "PCTHEONE");
    $conn = Connection::createConnection();
    $model = new Model($conn);

    $model->deleteData($book);

} catch(\Exception $e){
    echo $e->getMessage();
}
