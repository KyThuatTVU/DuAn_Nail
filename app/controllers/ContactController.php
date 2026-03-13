<?php
namespace Controllers;

class ContactController extends \Controller {
    public function index() {
        $this->render('contact');
    }

    public function send() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Invalid request'], 400);
        }

        $data = json_decode(file_get_contents('php://input'), true);

        $sql = "INSERT INTO contacts (store_id, name, email, phone, message) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("issss", $storeId, $data['name'], $data['email'], $data['phone'], $data['message']);
        $storeId = 1;

        if ($stmt->execute()) {
            $this->json(['success' => true, 'message' => 'Gửi liên hệ thành công']);
        } else {
            $this->json(['error' => 'Lỗi khi gửi liên hệ'], 500);
        }
    }
}
?>
