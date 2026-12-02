<?php
class Careers extends Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    { 
        $this->view->title = "Careers";
        $this->view->render("careers/index");
    }
    public function apply($jobId = null)
    { 
        $this->view->title = "Careers";
        $this->view->render("careers/apply");
    }





    //
}
