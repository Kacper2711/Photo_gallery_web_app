<?php
class SavedView {
    
  private $gallery;
  private $model;
  
  public function __construct($gallery,$model) {
    $this->gallery = $gallery;
    $this->model = $model;
  }

  public function render() {
    $model=$this->model;
    
    $photos = $this->gallery; ?>
    <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <?php include '../layouts/style.php' ?>
  </style>
</head>
<body>
<?php include '../layouts/navbar.php' ?>
<form action="/save/delete" method="POST">
<div id="galeria">
    <?php foreach ($photos as $image){ 
      
      ?>
    
      
      
      
     
     <div class="gallery">
        <a href="?path=<?= $image->markedImagePath ?>"> <img src=<?= $image->miniImagePath ?>> </a>
          <div class="desc"><?= $image->author ?> <?= $image->title ?>  </div>
          unsave:<input type="checkbox" name= <?= (string)$image->id ?> value="false" />
          
          
      </div>
    
      
    
    
    <?php }
    ?> </div> <input type="submit"></form>
    
  
</body>
</html>

  <?php  
  }
}

