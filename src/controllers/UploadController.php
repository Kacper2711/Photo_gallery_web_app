<?php

require_once '../models/gallerymodel.php';
require_once '../models/errormodel.php';
require_once '../models/loggedinmodel.php';
require_once '../views/UploadView.php';
require_once '../views/GalleryView.php';
require_once '../views/RedirectView.php';
require_once '../buisnes/uploadservice.php';

class UploadController {

  private $service;

  public function __construct() {
    $this->service = new UploadService();
}

  public function new($get) {
    if (isset($_SESSION['error'])) {
      $model = new errormodel(false,$_SESSION['error']);
      unset($_SESSION['error']); 
  }
  else $model=new loggedinmodel();
  return new UploadView($model);
  }

  public function add($get) {
    //echo $_POST['watermark'];
    $watermark = $_POST['watermark'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    if(isset($_SESSION['user_id']))
   $private=$_POST['private'];
  else $private="false";
  
  if ((empty($_POST['watermark'])  || empty($_POST['title']) || empty($_POST['author']))) {
    $model = new errormodel(false, "All fildes must be filled");
    $_SESSION['error']=$model->message;  
                return new RedirectView('/photo/new', 303,$model);
  }
    
    if (isset($_FILES['file'])) {
        $fileError = $_FILES['file']['error'];
        if ($fileError === UPLOAD_ERR_OK) {
            
            try {
                $this->service->upload($_FILES['file'],$watermark,$title,$author,$private);
            } catch (Exception $err) {
              
             $model=new errormodel(false,$err->getMessage());
              $_SESSION['error']=$model->message;  
                return new RedirectView('/photo/new', 303,$model);
            }
            $model=new loggedinmodel();
            return new RedirectView('/photo/new', 303,$model);
        } else {
          $model=new errormodel(false,"Unexpected error during file upload");
          $_SESSION['error']=$model->message;  
            return new RedirectView('/photo/new', 303,$model);
        }
    }
    return new RedirectView('/photo/new', 303,new loggedinmodel());
}

  
}
