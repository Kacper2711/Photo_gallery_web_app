<?php
require_once '../DB.php';
class GalleryItem
    {
        public $author;
        public $id;
        public $title;
        public $miniImagePath;
        public $markedImagePath;
        public $private;
        public $saved;

        public function __construct($author,$title,$id,$private,$saved)
        {
            $this->author = $author;
            $this->title = $title;
            $this->id = $id;
            $this->private=$private;
            $this->saved=$saved;
            $this->miniImagePath = '/images/mini/' . $this->id . '.jpeg';
            $this->markedImagePath = '/images/marked/' . $this->id . '.jpeg';
            
        }
        
    }