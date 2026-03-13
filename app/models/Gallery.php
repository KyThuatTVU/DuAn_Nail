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
}
?>
