<?php
class RegisterView{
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
  <form action="/register" method="POST" >
    email:<input type="email" name="email" >
    login:<input type="text" name="login" >
    password:<input type="password" name="pass" >
    repeat password:<input type="password"  name="repass">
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