<?php
require_once '../DB.php';
class galleryservice {
    public static  function getAll() {
        $response = DB::get()->image->find([]);
       
        $gallery = [];
        foreach ($response as $galleryitem) {
            $id=(string)$galleryitem['_id'];
            if(isset($_SESSION[$id])){
                $saved=$_SESSION[$id];
            }
            else {
                $saved="false";
            }
            if($galleryitem['private']=="true"){
                if(isset($_SESSION['user_id'])){
                    if($_SESSION['username']==$galleryitem['author']){
                        $gallery[] = new GalleryItem($galleryitem['author'], $galleryitem['title'],$galleryitem['_id'],$galleryitem['private'],$saved);
                    }
            }   
            }
            
            else
                $gallery[] = new GalleryItem($galleryitem['author'], $galleryitem['title'],$galleryitem['_id'],$galleryitem['private'],$saved);
        }
    
        return $gallery;
      }
      public function paginate($gallery,$info){
        
            $paginatedgallery=[];
            $firstphoto=$info['lastimage']-$info['number'];
            for($i=$firstphoto;$i<$info['lastimage'];$i++){
                $paginatedgallery[]=$gallery[$i];
            }
            return $paginatedgallery;
      }
    public function paginatedinfo($gallery,$page,$number){
        $info=[];
        if($page*$number>count($gallery)){
            $info['lastimage']=count($gallery);
            $info['number']=$number+(count($gallery)-($page*$number));
        }
        else {
            $info['lastimage']=$page*$number;
            $info['number']=$number;
        }
        return $info;
        
        
    }
    public function showsaved($gallery){
        $saved=[];
        foreach ($gallery as $photo){
            if($photo->saved=="true"){
                $saved[]=$photo;
            }
        }
        return $saved;
    }
}