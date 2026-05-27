<?php
class paginatedgallery{
    public $page;
    public $gallery;
    public $lastpage;
    public function __construct($page,$lastpage,$gallery){
        $this->page=$page;
        $this->gallery=$gallery;
        $this->lastpage=$lastpage;
    }
}
