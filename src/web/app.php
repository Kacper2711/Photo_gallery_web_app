<?php
require '../vendor/autoload.php';
require '../Router.php';
require_once '../models/loggedinmodel.php';

$router = new Router();
$router->get('/photo/new', 'UploadController::new');
$router->get('/gallery', 'GalleryController::open');
//$router->get('/images', 'GalleryController::show');
$router->get('/register/new','RegisterController::new');
$router->get('/login/new','LoginController::new');
$router->get('/logout','LogoutController::logout');
$router->get('/saved', 'SaveController::open');
$router->post('/photo', 'UploadController::add');
$router->post('/save/add', 'SaveController::save');
$router->post('/save/delete', 'SaveController::delete');
$router->post('/register', 'RegisterController::registeruser');
$router->post('/login', 'LoginController::login');
$router->_404('ErrorController::_404');

$view = $router->dispatch();
//$model=new loggedinmodel();
$view->render();
