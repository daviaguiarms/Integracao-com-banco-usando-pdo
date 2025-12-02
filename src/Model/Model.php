<?php

namespace Davia\IntegracaoBancoPdo\Model;

use PDO;

require_once "vendor/autoload.php";

class Model
{

    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function insertData($book)
    {
        $sql = "INSERT INTO books (id_book, name_book, autor_book) VALUES (:id, :name, :autor);";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $book->getId());
        $stmt->bindValue(':name', $book->getName());
        $stmt->bindValue(':autor', $book->getAutor());

        if ($stmt->execute()) {
            echo "Livro inserido";
        } else {
            throw new \Exception('Erro ao inserir Dados');
        }
    }

    public function fetchAllData($table)
    {
        $sql = "SELECT * FROM $table;";

        $stmt = $this->conn->query($sql);
        $allBooks = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($allBooks)) {
            throw new \Exception("Erro ao buscar dados");
        }

        return $allBooks;
    }

    public function deleteData($book)
    {
        $sql = "DELETE FROM books WHERE name_book = :name;";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':name', $book->getName());

        if ($stmt->execute()) {
            echo "Livro deletado com sucesso";
        }
    }

    public function updateData($book)
    {
        $sql = "UPDATE books
         SET name_book = :name
         WHERE id_book = :id;";  

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(":name", $book->getName());
        $stmt->bindValue(":id", $book->getId());
        if ($stmt->execute()) {
            echo "Livro atualizado com sucesso";
        }
    }
}
