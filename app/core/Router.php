<?php
class Router {
    private $routes = [];

    public function __construct() {
        $this->registerRoutes();
    }

    private function registerRoutes() {
        // Public routes
        $this->get('/', 'HomeController@index');
        $this->get('/about', 'PageController@about');
        $this->get('/services', 'ServiceController@index');
        $this->get('/gallery', 'GalleryController@index');
        $this->get('/booking', 'BookingController@index');
        $this->post('/booking/create', 'BookingController@create');
        $this->get('/contact', 'ContactController@index');
        $this->post('/contact/send', 'ContactController@send');
        
        // Admin routes
        $this->get('/admin', 'AdminController@dashboard');
        $this->get('/admin/login', 'AdminController@login');
        $this->post('/admin/login', 'AdminController@login');
        $this->get('/admin/google-login', 'AdminController@googleLogin');
        $this->get('/admin/google-callback', 'AdminController@googleCallback');
        $this->get('/admin/logout', 'AdminController@logout');
        $this->get('/admin/dashboard', 'AdminController@dashboard');
        $this->get('/admin/bookings', 'AdminController@bookings');
        $this->get('/admin/services', 'AdminController@services');
        $this->get('/admin/gallery', 'AdminController@gallery');
        $this->get('/admin/contact-settings', 'AdminController@contactSettings');
        $this->post('/admin/contact-settings/update', 'AdminController@updateContactSettings');
        
        // Admin CRUD routes - Services
        $this->post('/admin/create-service', 'AdminController@createService');
        $this->post('/admin/update-service', 'AdminController@updateService');
        $this->post('/admin/delete-service', 'AdminController@deleteService');
        
        // Admin CRUD routes - Gallery
        $this->post('/admin/create-gallery', 'AdminController@createGallery');
        $this->post('/admin/update-gallery', 'AdminController@updateGallery');
        $this->post('/admin/delete-gallery', 'AdminController@deleteGallery');
        
        // Admin CRUD routes - Bookings
        $this->post('/admin/update-booking', 'AdminController@updateBooking');
        $this->post('/admin/update-booking-status', 'AdminController@updateBookingStatus');
        $this->post('/admin/delete-booking', 'AdminController@deleteBooking');
    }

    public function get($path, $action) {
        $this->routes['GET'][$path] = $action;
    }

    public function post($path, $action) {
        $this->routes['POST'][$path] = $action;
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $path = str_replace('/DuAnWebDatLichNail', '', $path) ?: '/';

        if (isset($this->routes[$method][$path])) {
            $action = $this->routes[$method][$path];
            [$controller, $method] = explode('@', $action);
            
            $controllerClass = 'Controllers\\' . $controller;
            $controller = new $controllerClass();
            $controller->$method();
        } else {
            http_response_code(404);
            echo "404 Not Found";
        }
    }
}
?>
