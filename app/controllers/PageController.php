<?php
namespace Controllers;

class PageController extends \Controller {
    public function about() {
        $storeModel = new \Models\Store();
        $store = $storeModel->getById(1);

        $this->render('about', [
            'store' => $store
        ]);
    }
}
?>
