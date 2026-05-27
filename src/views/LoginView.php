<?php
class LoginView{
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
  <form action="/login" method="POST" >
    
    Login:<input type="text" name="login" >
    Passwordd:<input type="password" name="pass" >
    
    <input type="submit">

  </form>
  <?php
  if($model instanceof errormodel){
    
    if($model->error==false){
      echo $model->message;
    }
  }
    ?>
</body>
</html>
    <?php }
}