<?php
namespace Controllers;

class AdminController extends \Controller {
    
    public function __construct() {
        parent::__construct();
        // Check if user is logged in for protected routes
        $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $publicPaths = ['/admin/login', '/admin/google-login', '/admin/google-callback'];
        
        $isPublicPath = false;
        foreach ($publicPaths as $path) {
            if (str_contains($currentPath, $path)) {
                $isPublicPath = true;
                break;
            }
        }
        
        if (!isset($_SESSION['admin_logged_in']) && !$isPublicPath) {
            header('Location: /DuAnWebDatLichNail/admin/login');
            exit;
        }
    }

    public function googleLogin() {
        // Load Google OAuth config from .env
        $clientId = $_ENV['GOOGLE_CLIENT_ID'] ?? '';
        $redirectUri = $_ENV['GOOGLE_REDIRECT_URI'] ?? 'http://localhost/DuAnWebDatLichNail/admin/google-callback';
        
        // Build Google OAuth URL
        $params = [
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'email profile',
            'access_type' => 'online'
        ];
        
        $authUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
        header('Location: ' . $authUrl);
        exit;
    }

    public function googleCallback() {
        if (!isset($_GET['code'])) {
            header('Location: /DuAnWebDatLichNail/admin/login');
            exit;
        }

        $code = $_GET['code'];
        $clientId = $_ENV['GOOGLE_CLIENT_ID'] ?? '';
        $clientSecret = $_ENV['GOOGLE_CLIENT_SECRET'] ?? '';
        $redirectUri = $_ENV['GOOGLE_REDIRECT_URI'] ?? 'http://localhost/DuAnWebDatLichNail/admin/google-callback';

        // Exchange code for access token
        $tokenUrl = 'https://oauth2.googleapis.com/token';
        $tokenData = [
            'code' => $code,
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri' => $redirectUri,
            'grant_type' => 'authorization_code'
        ];

        $ch = curl_init($tokenUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($tokenData));
        $response = curl_exec($ch);
        curl_close($ch);

        $tokenInfo = json_decode($response, true);
        
        if (isset($tokenInfo['access_token'])) {
            // Get user info
            $userInfoUrl = 'https://www.googleapis.com/oauth2/v2/userinfo';
            $ch = curl_init($userInfoUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $tokenInfo['access_token']
            ]);
            $userResponse = curl_exec($ch);
            curl_close($ch);

            $userInfo = json_decode($userResponse, true);
            
            // Set session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $userInfo['email'];
            $_SESSION['admin_name'] = $userInfo['name'];
            $_SESSION['admin_picture'] = $userInfo['picture'] ?? '';
            
            header('Location: /DuAnWebDatLichNail/admin/dashboard');
            exit;
        }

        header('Location: /DuAnWebDatLichNail/admin/login?error=google_auth_failed');
        exit;
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            // Simple authentication (you should use database and password_hash in production)
            if ($username === 'admin' && $password === 'admin123') {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $username;
                header('Location: /DuAnWebDatLichNail/admin/dashboard');
                exit;
            } else {
                $this->render('admin/login', ['error' => 'Invalid username or password']);
                return;
            }
        }

        // Show login form
        $this->render('admin/login');
    }

    public function logout() {
        unset($_SESSION['admin_logged_in']);
        unset($_SESSION['admin_username']);
        header('Location: /DuAnWebDatLichNail/admin/login');
        exit;
    }

    public function dashboard() {
        $this->render('admin/dashboard');
    }

    public function bookings() {
        $bookingModel = new \Models\Booking();
        $shopModel = new \Models\Shop();
        $bookings = $bookingModel->getAll(1);
        $shops = $shopModel->getAll();

        $this->render('admin/bookings', [
            'bookings' => $bookings,
            'shops' => $shops
        ]);
    }

    public function services() {
        $serviceModel = new \Models\Service();
        $services = $serviceModel->getAll(1);

        $this->render('admin/services', [
            'services' => $services
        ]);
    }

    public function gallery() {
        $galleryModel = new \Models\Gallery();
        $gallery = $galleryModel->getAll(1);

        $this->render('admin/gallery', [
            'gallery' => $gallery
        ]);
    }

    public function contactSettings() {
        $storeModel = new \Models\Store();
        $store = $storeModel->getContactInfo();

        $this->render('admin/contact-settings', [
            'store' => $store
        ]);
    }

    public function updateContactSettings() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $phone = $_POST['phone'] ?? '';
            $zalo = $_POST['zalo'] ?? '';
            $facebook = $_POST['facebook'] ?? '';

            $storeModel = new \Models\Store();
            $result = $storeModel->updateContactInfo($phone, $zalo, $facebook);

            if ($result) {
                $_SESSION['success'] = 'Cập nhật cài đặt liên hệ thành công!';
            } else {
                $_SESSION['error'] = 'Không thể cập nhật cài đặt liên hệ.';
            }

            header('Location: /DuAnWebDatLichNail/admin/contact-settings');
            exit;
        }
    }

    // Service Management
    public function createService() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $imageUrl = null;
            
            // Handle file upload
            if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/services/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileExtension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
                
                if (in_array($fileExtension, $allowedExtensions)) {
                    $fileName = uniqid() . '_' . time() . '.' . $fileExtension;
                    $targetPath = $uploadDir . $fileName;
                    
                    if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetPath)) {
                        $imageUrl = '/' . $targetPath;
                    }
                }
            }
            
            $data = [
                'store_id' => 1,
                'service_name' => $_POST['service_name'] ?? '',
                'description' => $_POST['description'] ?? '',
                'image_url' => $imageUrl,
                'price' => $_POST['price'] ?? 0,
                'duration_minutes' => $_POST['duration_minutes'] ?? 0
            ];

            $serviceModel = new \Models\Service();
            if ($serviceModel->create($data)) {
                echo json_encode(['success' => true, 'message' => 'Thêm dịch vụ thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Không thể thêm dịch vụ.']);
            }
            exit;
        }
    }

    public function updateService() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $serviceId = $_POST['service_id'] ?? 0;
            $imageUrl = $_POST['image_url'] ?? null; // Keep existing image
            
            // Handle file upload
            if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/services/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileExtension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
                
                if (in_array($fileExtension, $allowedExtensions)) {
                    $fileName = uniqid() . '_' . time() . '.' . $fileExtension;
                    $targetPath = $uploadDir . $fileName;
                    
                    if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetPath)) {
                        // Delete old image if exists
                        if ($imageUrl && file_exists(ltrim($imageUrl, '/'))) {
                            unlink(ltrim($imageUrl, '/'));
                        }
                        $imageUrl = '/' . $targetPath;
                    }
                }
            }
            
            $data = [
                'service_name' => $_POST['service_name'] ?? '',
                'description' => $_POST['description'] ?? '',
                'image_url' => $imageUrl,
                'price' => $_POST['price'] ?? 0,
                'duration_minutes' => $_POST['duration_minutes'] ?? 0
            ];

            $serviceModel = new \Models\Service();
            if ($serviceModel->update($serviceId, $data)) {
                echo json_encode(['success' => true, 'message' => 'Cập nhật dịch vụ thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Không thể cập nhật dịch vụ.']);
            }
            exit;
        }
    }

    public function deleteService() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $serviceId = $_POST['service_id'] ?? 0;
            $serviceModel = new \Models\Service();
            if ($serviceModel->delete($serviceId)) {
                echo json_encode(['success' => true, 'message' => 'Xóa dịch vụ thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Không thể xóa dịch vụ.']);
            }
            exit;
        }
    }

    // Gallery Management
    public function createGallery() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $imageUrl = null;
            
            // Handle file upload
            if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/gallery/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileExtension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
                
                if (in_array($fileExtension, $allowedExtensions)) {
                    $fileName = uniqid() . '_' . time() . '.' . $fileExtension;
                    $targetPath = $uploadDir . $fileName;
                    
                    if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetPath)) {
                        $imageUrl = '/' . $targetPath;
                    }
                }
            }
            
            if (!$imageUrl) {
                echo json_encode(['success' => false, 'message' => 'Vui lòng chọn hình ảnh.']);
                exit;
            }
            
            $data = [
                'store_id' => 1,
                'image_url' => $imageUrl,
                'image_title' => $_POST['image_title'] ?? '',
                'description' => $_POST['description'] ?? '',
                'display_order' => $_POST['display_order'] ?? 0
            ];

            $galleryModel = new \Models\Gallery();
            if ($galleryModel->create($data)) {
                echo json_encode(['success' => true, 'message' => 'Thêm ảnh thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Không thể thêm ảnh.']);
            }
            exit;
        }
    }

    public function updateGallery() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $imageId = $_POST['image_id'] ?? 0;
            $imageUrl = $_POST['image_url'] ?? null; // Keep existing image
            
            // Handle file upload
            if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/gallery/';
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileExtension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
                
                if (in_array($fileExtension, $allowedExtensions)) {
                    $fileName = uniqid() . '_' . time() . '.' . $fileExtension;
                    $targetPath = $uploadDir . $fileName;
                    
                    if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetPath)) {
                        // Delete old image if exists
                        if ($imageUrl && file_exists(ltrim($imageUrl, '/'))) {
                            unlink(ltrim($imageUrl, '/'));
                        }
                        $imageUrl = '/' . $targetPath;
                    }
                }
            }
            
            $data = [
                'image_url' => $imageUrl,
                'image_title' => $_POST['image_title'] ?? '',
                'description' => $_POST['description'] ?? '',
                'display_order' => $_POST['display_order'] ?? 0
            ];

            $galleryModel = new \Models\Gallery();
            if ($galleryModel->update($imageId, $data)) {
                echo json_encode(['success' => true, 'message' => 'Cập nhật ảnh thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Không thể cập nhật ảnh.']);
            }
            exit;
        }
    }

    public function deleteGallery() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $imageId = $_POST['image_id'] ?? 0;
            $galleryModel = new \Models\Gallery();
            if ($galleryModel->delete($imageId)) {
                echo json_encode(['success' => true, 'message' => 'Xóa ảnh thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Không thể xóa ảnh.']);
            }
            exit;
        }
    }

    // Booking Management
    public function updateBooking() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $bookingId = $_POST['booking_id'] ?? 0;
            $data = [
                'shop_id' => $_POST['shop_id'] ?? null,
                'booking_date' => $_POST['booking_date'] ?? '',
                'booking_time' => $_POST['booking_time'] ?? '',
                'notes' => $_POST['notes'] ?? ''
            ];

            $bookingModel = new \Models\Booking();
            if ($bookingModel->update($bookingId, $data)) {
                echo json_encode(['success' => true, 'message' => 'Cập nhật lịch hẹn thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Không thể cập nhật lịch hẹn.']);
            }
            exit;
        }
    }

    public function updateBookingStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $bookingId = $_POST['booking_id'] ?? 0;
            $status = $_POST['status'] ?? '';

            $bookingModel = new \Models\Booking();
            if ($bookingModel->updateStatus($bookingId, $status)) {
                echo json_encode(['success' => true, 'message' => 'Cập nhật trạng thái thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Không thể cập nhật trạng thái.']);
            }
            exit;
        }
    }

    public function deleteBooking() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $bookingId = $_POST['booking_id'] ?? 0;
            $bookingModel = new \Models\Booking();
            if ($bookingModel->delete($bookingId)) {
                echo json_encode(['success' => true, 'message' => 'Xóa lịch hẹn thành công!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Không thể xóa lịch hẹn.']);
            }
            exit;
        }
    }
}
?>
