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
        $bookings = $bookingModel->getAll(1);

        $this->render('admin/bookings', [
            'bookings' => $bookings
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
}
?>
