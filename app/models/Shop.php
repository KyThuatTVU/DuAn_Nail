<?php
namespace Models;

class Shop {
    private $db;

    public function __construct() {
        $this->db = \Database::getInstance()->getConnection();
    }

    public function getAll() {
        $sql = "SELECT * FROM shops WHERE is_active = TRUE ORDER BY shop_id ASC";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($shopId) {
        $sql = "SELECT * FROM shops WHERE shop_id = ? AND is_active = TRUE";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $shopId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>
