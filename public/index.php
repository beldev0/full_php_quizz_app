<?php
session_start();
require __DIR__ . '/../vendor/autoload.php';
use App\Router;
use App\Models\User;

define('VIEW_PATH', __DIR__ . '/../views');
define('URL_BASE', '/quizzApp/public');
define('UPLOAD', __DIR__);
// var_dump($_SERVER);
$router = new Router();

$router->get('/', 'HomeController@goHome')
        ->get('/home', 'HomeController@showHome')
        ->get('/register', 'AuthController@showRegisterForm')
        ->post('/register', 'AuthController@Register')
        ->get('/login', 'AuthController@showLoginForm')
        ->post('/login', 'AuthController@login')
        ->get('/logout', 'AuthController@logout')
        ->get('/settings', 'UserController@showSettings')
        ->post('/settings/updateInfo', 'UserController@updateInfo')
        ->post('/settings/updatePassword', 'UserController@updatePassword')
        ->post('/settings/updateProfil', 'UserController@updateProfil')
        ->get('/createQuizz', 'QuizzController@showHome')
        ->post('/createQuizz/addCategory', 'QuizzController@addCategory')
        ->get('/createQuizz/editCategory/[i:id]', 'QuizzController@loadCategory')
        ->post('/createQuizz/editCategory/[i:id]', 'QuizzController@editCategory')
        ->post('/createQuizz/newQuizz', 'QuizzController@newQuizz')
        ->get('/createQuizz/[i:id]', 'QuizzController@showFill')
        ->get('/editQuizz/[i:id]', 'QuizzController@loadQuizz')
        ->post('/editQuizz/[i:id]', 'QuizzController@editQuizz')
        ->post('/createQuizz/[i:id]/addQuestion', 'QuizzController@addQuestion')
        ->get('/createQuizz/[i:id]/editQuestion/[i:q]', 'QuizzController@loadQuestion')
        ->post('/createQuizz/[i:id]/editQuestion/[i:q]', 'QuizzController@editQuestion')
        ->get('/createQuizz/[i:id]/deleteQuestion/[i:q]', 'QuizzController@deleteQuestion')
        ->get('/submitQuizz/[i:id]', 'QuizzController@submitQuizz')
        ->get('/admin', 'AdminController@showHome')
        ->get('/admin/unauthorizedCategory/[i:id]', 'AdminController@showReasonForm')
        ->post('/admin/validateCategory', 'AdminController@okCategory')
        ->post('/admin/addReason/[i:id]', 'AdminController@addReason')
        ->get('/admin/validateQuizz/[i:id]', 'AdminController@showvalidateQuizz')
        ->get('/admin/authorizedQuizz/[i:id]', 'AdminController@okQuizz')
        ->post('/admin/banQuizz/[i:id]', 'AdminController@banQuizz')
        ->get('/dashbord', 'DashbordController@home')
        ->get('/dashbord/history', 'DashbordController@showHistory')
        ->get('/dashbord/viewQuizz/[i:id]', 'DashbordController@viewQuizz')
        ->post('/playQuizz/[i:id]', 'PlayQuizzController@correctQuizz')
        ->get('/playQuizz/[i:id]', 'PlayQuizzController@showQuizz')
        ->get('/leaderbord', 'LeaderbordController@showRank')
        ->run();

?>