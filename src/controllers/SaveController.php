<?php
require_once '../buisnes/galleryservice.php';
require_once '../models/gallerymodel.php';
require_once '../views/RedirectView.php';
require_once '../views/SavedView.php';
require_once '../models/loggedinmodel.php';
class SaveController{
    private $service;
    public function __construct(){
        $this->service = new galleryservice;
    }
    public function open($get) {
       
        
        $gallery = $this->service->getAll();
        
        $saved=$this->service->showsaved($gallery);
        
        return new SavedView($saved,new loggedinmodel());
      }

    public function save($get){
        $gallery=$this->service->getAll();
        $image_on_screen=2;
        $paginatedpage = isset($_GET['page'])  ? (int)$_GET['page'] : 1;
        
        $info=$this->service->paginatedinfo($gallery,$paginatedpage,$image_on_screen);
        $paginatedgallery=$this->service->paginate($gallery,$info);
        foreach ($paginatedgallery as $image){
            
            $id=(string)$image->id;
          
            if(isset($_POST[$id])){
                
                $_SESSION[$id]=$_POST[$id];
            }
            else $_SESSION[$id]="false";
            
            
        }
        
        
        return new RedirectView('/gallery',303,new loggedinmodel());

    }
    public function delete($get){
        $gallery = $this->service->getAll();
        
        $saved=$this->service->showsaved($gallery);
        foreach ($saved as $image){
            $id=(string)$image->id;
          
            if(isset($_POST[$id])){
                
                $_SESSION[$id]=$_POST[$id];
            }
            else $_SESSION[$id]="true";
        }
        return new RedirectView('/gallery',303,new loggedinmodel());
    }

}