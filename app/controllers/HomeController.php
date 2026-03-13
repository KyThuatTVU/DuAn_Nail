<?php
namespace Controllers;

class HomeController extends \Controller {
    public function index() {
        $storeModel = new \Models\Store();
        $serviceModel = new \Models\Service();
        $galleryModel = new \Models\Gallery();

        $store = $storeModel->getById(1);
        $services = $serviceModel->getAll(1);
        $gallery = $galleryModel->getAll(1);

        $this->render('home', [
            'store' => $store,
            'services' => $services,
            'gallery' => $gallery
        ]);
    }
}
?>
