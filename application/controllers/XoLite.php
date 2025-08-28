<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class XoLite extends CI_Controller {

	/**
	 ***** This to be Used for Users/Employee
	*/


	public function index()
	{
		$this->load->view('welcome_message');
	}
}
