<?php
namespace Models;

class Booking {
    private $db;

    public function __construct() {
        $this->db = \Database::getInstance()->getConnection();
    }

    public function create($data) {
        $sql = "INSERT INTO bookings (store_id, shop_id, customer_id, service_id, booking_date, booking_time, duration_minutes, notes) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $shopId = $data['shop_id'] ?? null;
        $stmt->bind_param("iiiissii", $data['store_id'], $shopId, $data['customer_id'], $data['service_id'],
                         $data['booking_date'], $data['booking_time'], $data['duration_minutes'], $data['notes']);
        return $stmt->execute();
    }

    public function getAll($storeId = 1) {
        $sql = "SELECT b.*, c.name, c.phone, s.service_name, s.price, sh.shop_name, sh.address as shop_address
                FROM bookings b
                JOIN customers c ON b.customer_id = c.customer_id
                JOIN services s ON b.service_id = s.service_id
                LEFT JOIN shops sh ON b.shop_id = sh.shop_id
                WHERE b.store_id = ? ORDER BY b.booking_date DESC, b.booking_time DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $storeId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getBookingsByDate($date, $storeId = 1) {
        $sql = "SELECT b.*, c.name, c.phone, s.service_name, s.price, sh.shop_name, sh.address as shop_address
                FROM bookings b
                JOIN customers c ON b.customer_id = c.customer_id
                JOIN services s ON b.service_id = s.service_id
                LEFT JOIN shops sh ON b.shop_id = sh.shop_id
                WHERE b.store_id = ? AND b.booking_date = ?
                ORDER BY b.booking_time";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("is", $storeId, $date);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getAvailableTimes($date, $shopId = null, $storeId = 1) {
        $allTimes = ['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00'];
        
        if ($shopId) {
            $sql = "SELECT booking_time FROM bookings WHERE booking_date = ? AND shop_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("si", $date, $shopId);
        } else {
            $sql = "SELECT booking_time FROM bookings WHERE booking_date = ? AND store_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("si", $date, $storeId);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        $bookedTimes = [];
        while ($row = $result->fetch_assoc()) {
            $bookedTimes[] = substr($row['booking_time'], 0, 5); // Get HH:MM format
        }
        
        return array_diff($allTimes, $bookedTimes);
    }

    public function getById($bookingId) {
        $sql = "SELECT b.*, c.name, c.phone, s.service_name, s.price, sh.shop_name, sh.address as shop_address
                FROM bookings b
                JOIN customers c ON b.customer_id = c.customer_id
                JOIN services s ON b.service_id = s.service_id
                LEFT JOIN shops sh ON b.shop_id = sh.shop_id
                WHERE b.booking_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $bookingId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateStatus($bookingId, $status) {
        $sql = "UPDATE bookings SET status = ? WHERE booking_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("si", $status, $bookingId);
        return $stmt->execute();
    }

    public function update($bookingId, $data) {
        $sql = "UPDATE bookings SET shop_id = ?, booking_date = ?, booking_time = ?, notes = ? WHERE booking_id = ?";
        $stmt = $this->db->prepare($sql);
        $shopId = $data['shop_id'] ?? null;
        $stmt->bind_param("isssi", $shopId, $data['booking_date'], $data['booking_time'], $data['notes'], $bookingId);
        return $stmt->execute();
    }

    public function delete($bookingId) {
        $sql = "DELETE FROM bookings WHERE booking_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $bookingId);
        return $stmt->execute();
    }
}
?>
