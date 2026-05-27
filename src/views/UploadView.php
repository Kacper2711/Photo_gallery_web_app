<?php

class UploadView {
  private $model;
  public function __construct($model){
    $this->model=$model;
      

  }
  public function render() {
    $model=$this->model;
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title></title>
</head>
<body>
  <?php include '../layouts/navbar.php' ?>
  <form action="/photo" method="POST" enctype="multipart/form-data">
    watermark:<input type="text" name="watermark" >
    title:<input type="text" name="title" >
    <?php 
    if (isset($model->user_id)){
      
    ?>
    
    <input type="radio" name="private" value="true" required> Private
    
    
    <input type="radio" name="private" value="false" checked> Public
    
    author<input type="text" name="author" value="<?= $_SESSION['username'] ?>" readonly>
    <?php } else { ?>
    author:<input type="text" name="author" >
    <?php } ?>
    <input type="file" id="file" name="file">
    
    
    <input type="submit">
    
  </form>
  <?php
  
  if($model instanceof errormodel){
    
    if($model->error==false){
      echo $model->message;
    }
 }  ?>
  
</body>
</html>

    <?php
  }
}
