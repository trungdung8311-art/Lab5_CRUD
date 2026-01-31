<?php
namespace App\Models;

use PDO;

class Product extends BaseModel {

    public function all() {
        $sql = "SELECT * FROM products";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $sql = "SELECT * FROM products WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($data){
        $sql = "INSERT INTO products (name, price) VALUES (:name, :price)";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':name'  => $data['name'],
            ':price' => $data['price']
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE products 
                SET name=:name, price=:price, description=:description
                WHERE id=:id";
        $data['id'] = $id;
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id) {
        $sql = "DELETE FROM products WHERE id=?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
}
