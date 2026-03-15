<?php
namespace Controllers;

class BookingController extends \Controller {
    public function index() {
        $serviceModel = new \Models\Service();
        $services = $serviceModel->getAll(1);
        
        $shopModel = new \Models\Shop();
        $shops = $shopModel->getAll();

        $this->render('booking', [
            'services' => $services,
            'shops' => $shops
        ]);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Invalid request'], 400);
        }

        $data = json_decode(file_get_contents('php://input'), true);

        $customerModel = new \Models\Customer();
        $bookingModel = new \Models\Booking();

        $customerId = $customerModel->getOrCreate(
            $data['phone'],
            $data['name'],
            $data['email'] ?? null
        );

        $bookingData = [
            'store_id' => 1,
            'shop_id' => $data['shop_id'],
            'customer_id' => $customerId,
            'service_id' => $data['service_id'],
            'booking_date' => $data['booking_date'],
            'booking_time' => $data['booking_time'],
            'duration_minutes' => $data['duration_minutes'],
            'notes' => $data['notes'] ?? ''
        ];

        if ($bookingModel->create($bookingData)) {
            $this->json(['success' => true, 'message' => 'Đặt lịch thành công']);
        } else {
            $this->json(['error' => 'Lỗi khi đặt lịch'], 500);
        }
    }
}
?>
