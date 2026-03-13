<?php
namespace Models;

class Customer {
    private $db;

    public function __construct() {
        $this->db = \Database::getInstance()->getConnection();
    }

    public function getOrCreate($phone, $name, $email = null) {
        $sql = "SELECT customer_id FROM customers WHERE phone = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if ($result) {
            return $result['customer_id'];
        }

        $sql = "INSERT INTO customers (phone, name, email) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sss", $phone, $name, $email);
        $stmt->execute();
        return $this->db->insert_id;
    }
}
?>
