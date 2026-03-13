<?php
namespace Controllers;

class GalleryController extends \Controller {
    public function index() {
        $galleryModel = new \Models\Gallery();
        $gallery = $galleryModel->getAll(1);

        $this->render('gallery', [
            'gallery' => $gallery
        ]);
    }
}
?>
