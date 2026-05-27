<?php

class RedirectView {
  private $path;
  private $code;
  private $model;

  public function __construct($path, $code,$model) {
    $this->path = $path;
    $this->code = $code;
    $this->model = $model;
    //echo $model instanceof errormodel;
  }

  public function render() {
    http_response_code($this->code);
    /*if($this->model instanceof errormodel)
      $this->path=$this->path . '/error';*/
    header("Location: {$this->path}");
  }
}
