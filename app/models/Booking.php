<?php
namespace Models;

class Booking {
    private $db;

    public function __construct() {
        $this->db = \Database::getInstance()->getConnection();
    }

    public function create($data) {
        $sql = "INSERT INTO bookings (store_id, customer_id, service_id, booking_date, booking_time, duration_minutes, notes) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iiissii", $data['store_id'], $data['customer_id'], $data['service_id'],
                         $data['booking_date'], $data['booking_time'], $data['duration_minutes'], $data['notes']);
        return $stmt->execute();
    }

    public function getAll($storeId = 1) {
        $sql = "SELECT b.*, c.name, c.phone, s.service_name, s.price 
                FROM bookings b
                JOIN customers c ON b.customer_id = c.customer_id
                JOIN services s ON b.service_id = s.service_id
                WHERE b.store_id = ? ORDER BY b.booking_date DESC, b.booking_time DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $storeId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getBookingsByDate($date, $storeId = 1) {
        $sql = "SELECT b.*, c.name, c.phone, s.service_name, s.price 
                FROM bookings b
                JOIN customers c ON b.customer_id = c.customer_id
                JOIN services s ON b.service_id = s.service_id
                WHERE b.store_id = ? AND b.booking_date = ?
                ORDER BY b.booking_time";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("is", $storeId, $date);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getAvailableTimes($date, $storeId = 1) {
        $allTimes = ['09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '12:00', '13:00', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00', '16:30', '17:00'];
        
        $sql = "SELECT booking_time FROM bookings WHERE booking_date = ? AND store_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("si", $date, $storeId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $bookedTimes = [];
        while ($row = $result->fetch_assoc()) {
            $bookedTimes[] = $row['booking_time'];
        }
        
        return array_diff($allTimes, $bookedTimes);
    }
}
?>
