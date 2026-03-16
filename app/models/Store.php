<?php
namespace Models;

class Store {
    private $db;

    public function __construct() {
        $this->db = \Database::getInstance()->getConnection();
    }

    public function getById($storeId = 1) {
        $sql = "SELECT * FROM stores WHERE store_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $storeId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getStoreInfo($storeId = 1) {
        return $this->getById($storeId);
    }

    public function updateContactInfo($phone, $zalo, $facebook, $storeId = 1) {
        $sql = "UPDATE stores SET phone = ?, zalo = ?, facebook_url = ? WHERE store_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sssi", $phone, $zalo, $facebook, $storeId);
        return $stmt->execute();
    }
    
    public function getContactInfo($storeId = 1) {
        $sql = "SELECT phone, zalo, facebook_url as facebook FROM stores WHERE store_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $storeId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result;
    }
}
?>
