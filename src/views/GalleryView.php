<?php

class GalleryView {
  private $gallery;
  private $model;
  
  public function __construct($gallery,$model) {
    $this->gallery = $gallery;
    $this->model = $model;
  }

  public function render() {
    $model=$this->model;
    //db.nazwa_kolekcji.deleteMany({});
    $photos = $this->gallery->gallery;
    $page=$this->gallery->page;
    $lastpage=$this->gallery->lastpage; ?>
    <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <?php include '../layouts/style.php' ?>
  </style>
</head>
<body>
<?php include '../layouts/navbar.php' ?>
<form action="/save/add?page=<?= $page ?>" method="POST">
<div id="galeria">
    <?php foreach ($photos as $image){ 
      //echo $image->saved;
      ?>
    
      
      
      
     
     <div class="gallery">
        <?php 
        if($image->private=="true") echo "Photo is private"; ?>
        <a href="?path=<?= $image->markedImagePath ?>"> <img src=<?= $image->miniImagePath ?>> </a>
          <div class="desc"><?= $image->author ?> <?= $image->title ?>  </div>
          save:<input type="checkbox" name= <?= (string)$image->id ?> value="true" <?php 
          
          if ($image->saved=="true")
          echo "checked"; ?>
          />
      </div>
    
      
    
    
    <?php }
    ?> </div> <input type="submit"></form><?php
     if ($page > 1){ ?>
      <a href="?page=<?php echo $page - 1; ?>">« Poprzednia</a>
  <?php } ?>
  <?php if ($page < $lastpage){ ?>
        <a href="?page=<?php echo $page + 1; ?>">Następna »</a>
    <?php } ?>
    <a href="/saved">show saved</a>
  
</body>
</html>
<?php
  }
}
