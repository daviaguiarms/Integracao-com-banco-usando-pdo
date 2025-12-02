<?php


use Davia\IntegracaoBancoPdo\Connection\Connection;
use Davia\IntegracaoBancoPdo\Model\Model;

require_once "vendor/autoload.php";

try {

    $connection = Connection::createConnection();
    $model = new Model($connection);
    $allBooks = $model->fetchAllData('books');

    var_dump($allBooks);

} catch (Exception $e) {
    echo $e->getMessage();
}
