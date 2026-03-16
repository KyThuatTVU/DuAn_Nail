<?php
namespace Models;

class Shop {
    private $db;

    public function __construct() {
        $this->db = \Database::getInstance()->getConnection();
    }

    public function getAll() {
        $sql = "SELECT * FROM shops WHERE is_active = 1 ORDER BY shop_name";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($shopId) {
        $sql = "SELECT * FROM shops WHERE shop_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $shopId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($data) {
        $sql = "INSERT INTO shops (shop_name, address, phone, opening_time, closing_time) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sssss", $data['shop_name'], $data['address'], $data['phone'],
                         $data['opening_time'], $data['closing_time']);
        return $stmt->execute();
    }

    public function update($shopId, $data) {
        $sql = "UPDATE shops SET shop_name = ?, address = ?, phone = ?, 
                opening_time = ?, closing_time = ? WHERE shop_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sssssi", $data['shop_name'], $data['address'], $data['phone'],
                         $data['opening_time'], $data['closing_time'], $shopId);
        return $stmt->execute();
    }

    public function delete($shopId) {
        $sql = "UPDATE shops SET is_active = 0 WHERE shop_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $shopId);
        return $stmt->execute();
    }
}
?>
