<?php
namespace Models;

class Service {
    private $db;

    public function __construct() {
        $this->db = \Database::getInstance()->getConnection();
    }

    public function getAll($storeId = 1) {
        $sql = "SELECT * FROM services WHERE store_id = ? AND is_active = 1 ORDER BY service_name";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $storeId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($serviceId) {
        $sql = "SELECT * FROM services WHERE service_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $serviceId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($data) {
        $sql = "INSERT INTO services (store_id, service_name, description, image_url, price, duration_minutes) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $imageUrl = $data['image_url'] ?? null;
        $stmt->bind_param("isssdi", $data['store_id'], $data['service_name'], 
                         $data['description'], $imageUrl, $data['price'], $data['duration_minutes']);
        return $stmt->execute();
    }

    public function update($serviceId, $data) {
        $sql = "UPDATE services SET service_name = ?, description = ?, image_url = ?, price = ?, duration_minutes = ? 
                WHERE service_id = ?";
        $stmt = $this->db->prepare($sql);
        $imageUrl = $data['image_url'] ?? null;
        $stmt->bind_param("sssdii", $data['service_name'], $data['description'], $imageUrl,
                         $data['price'], $data['duration_minutes'], $serviceId);
        return $stmt->execute();
    }

    public function delete($serviceId) {
        $sql = "UPDATE services SET is_active = 0 WHERE service_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $serviceId);
        return $stmt->execute();
    }
}
?>
