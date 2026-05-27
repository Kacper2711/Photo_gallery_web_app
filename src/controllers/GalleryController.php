<?php
require_once '../views/GalleryView.php';
require_once '../views/RedirectView.php';
require_once '../models/gallerymodel.php';
require_once '../models/gallerymodel.php';
require_once '../models/paginatedmodel.php';
require_once '../models/loggedinmodel.php';
require_once '../buisnes/galleryservice.php';

class GalleryController{
    private $service;

    public function __construct() {
    $this->service = new galleryservice();
    }

    public function open($get) {
        if(isset($_GET['path'])){
            $path = $_GET['path'];
        return new RedirectView($path,303,new loggedinmodel());
        }
        $gallery = $this->service->getAll();
        $image_on_screen=2;
        $paginatedpage = isset($_GET['page'])  ? (int)$_GET['page'] : 1;
        //$paginatedpage=2;
        $info=$this->service->paginatedinfo($gallery,$paginatedpage,$image_on_screen);
        $paginatedgallery=$this->service->paginate($gallery,$info);
        
        return new GalleryView(new paginatedgallery($paginatedpage,ceil(count($gallery)/$image_on_screen),$paginatedgallery),new loggedinmodel());
      }

      
      
}