<?php
namespace Controllers;

class ServiceController extends \Controller {
    public function index() {
        $serviceModel = new \Models\Service();
        $services = $serviceModel->getAll(1);

        $this->render('services', [
            'services' => $services
        ]);
    }
}
?>
