<?php
namespace Models;

class Gallery {
    private $db;

    public function __construct() {
        $this->db = \Database::getInstance()->getConnection();
    }

    public function getAll($storeId = 1) {
        $sql = "SELECT * FROM gallery_images WHERE store_id = ? AND is_active = 1 ORDER BY display_order";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $storeId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($imageId) {
        $sql = "SELECT * FROM gallery_images WHERE image_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $imageId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($data) {
        $sql = "INSERT INTO gallery_images (store_id, image_url, image_title, description, display_order) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("isssi", $data['store_id'], $data['image_url'], 
                         $data['image_title'], $data['description'], $data['display_order']);
        return $stmt->execute();
    }

    public function update($imageId, $data) {
        $sql = "UPDATE gallery_images SET image_url = ?, image_title = ?, description = ?, display_order = ? 
                WHERE image_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sssii", $data['image_url'], $data['image_title'], 
                         $data['description'], $data['display_order'], $imageId);
        return $stmt->execute();
    }

    public function delete($imageId) {
        $sql = "UPDATE gallery_images SET is_active = 0 WHERE image_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $imageId);
        return $stmt->execute();
    }
}
?>
