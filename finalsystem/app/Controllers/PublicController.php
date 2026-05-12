<?php 

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Core/Flash.php';

class PublicController extends Controller
{
    public function home()
    {
        $this->view('public/home');
    }

}
