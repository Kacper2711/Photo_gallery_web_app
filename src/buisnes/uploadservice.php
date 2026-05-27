<?php
 require_once '../DB.php';




 class Uploadservice
 {
    private function scale_image($image)
    {
        return imagescale($image, 200, 125);
    }
   
   private function save_image($image, $path, $quality = 100, $move = false)
   {
       $directory = dirname($path);
       // Tworzymy katalog, jeśli nie istnieje
       if (!is_dir($directory)) {
           mkdir($directory, 0755, true);
       }
   
       if (!$move) {
           // Zapisujemy obraz w formacie JPEG
           imagejpeg($image, $path, $quality);
       } else {
           // Przenosimy przesłany plik
           if (!move_uploaded_file($image, $path)) {
               throw new Exception("Failed to move uploaded file to {$path}");
           }
       }
   }
    private function addwatermark($image, $watermark)
   {
       
       $imageWidth = imagesx($image);
       $imageHeight = imagesy($image);
   
       
       $fontSize = 5; 
       $textColor = imagecolorallocatealpha($image, 255, 255, 255, 50); 
       $margin = 10; 
   
       
       $textBoxWidth = imagefontwidth($fontSize) * strlen($watermark);
       $textBoxHeight = imagefontheight($fontSize);
   
       
       $xPosition = $imageWidth - $textBoxWidth - $margin;
       $yPosition = $imageHeight - $textBoxHeight - $margin;
   
       
       imagestring($image, $fontSize, $xPosition, $yPosition, $watermark, $textColor);
   }

    private function fileUpload($uploadId, $file, $watermark)
    {
        
        $image = null;
        $path = $file['tmp_name'];
        switch ($file['type']) {
            case 'image/png':
            {
                $image = imagecreatefrompng($path);
                break;
            }
            case 'image/jpeg':
            {
                $image = imagecreatefromjpeg($path);
                break;
            }
            default:
            {
                 if($file['size']>1024*1024){
                    throw new Exception("file size and file type");
                }
                throw new Exception("file type");
            }
        }
        if($file['size']>1024*1024){
            switch ($file['type']) {
                case 'image/png':
                {
                    $image = imagecreatefrompng($path);
                    break;
                }
                case 'image/jpeg':
                {
                    $image = imagecreatefromjpeg($path);
                    break;
                }
                default:
                {
                     
                    throw new Exception("file size and file type");
                }
            }
            throw new Exception("file size");
        }
       
        if (is_string($watermark)) {
            self::addwatermark($image,$watermark);
        }
        $markedPath = '../web/images/marked/' . $uploadId . '.jpeg';
        $miniPath = '../web/images/mini/' . $uploadId . '.jpeg';
        $originalPath = '../web/images/original/' . $uploadId . '.jpeg';
    
        // Zapisywanie obrazów
        self::save_image($image, $markedPath, 80);
        self::save_image(self::scale_image($image), $miniPath, 75);
        imagedestroy($image); // Zwolnienie zasobów
        self::save_image($path, $originalPath, 100, true);
    }

    public function upload($file,$watermark,$title,$author,$private){

       
        $response = DB::get()->image->insertOne([
            'title' => $title,
            'author' => $author,
            'original_name' => $file['name'],
            'private'=> $private
          ]);
            
            
            
            
            
            $id = $response->getInsertedId();
            try {
                self::fileUpload($id, $file, $watermark);
            } catch (Exception $ex) {
                $deletion=DB::get()->image;
                $deletion->deleteOne(['_id' => $id]);
                throw $ex;
            }
            /*$collection = DB::get()->image;
            $collection->deleteMany([]);  */
    }
 }