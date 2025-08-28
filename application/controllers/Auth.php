<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	/**
	 ***** This to be Used as Default
	*/


	public function index()
	{
		
		if($this->session->has_userdata('user_session') && $_SESSION['user_session']['role_id'] == '1')
			redirect('XO-Admin');
		elseif($this->session->has_userdata('user_session') && $_SESSION['user_session']['role_id'] == '2')
			redirect('XO-Lite');
		else
			$this->load->view('login');
	}

	// public function dashboard()
	// {
	// 	$this->load->view('dashboard');
	// }

	public function validateUser()
	{
		// _print_r($this->input->post(),1);
		$this->form_validation->set_rules('username', 'Username', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

		if($this->form_validation->run())
		{
			$logged_user = $this->auth_model->login($this->input->post());
			// _print_r($logged_user);

			if(!empty($logged_user) && isset($logged_user['user_role']) && !isset($logged_user['otp_verified']))
	        {
				// Generate OTP & Send Email
				$this->db->set('otp',rand(100000,99999999))->where('email','admin@admin.com')->update('multi_otp');

				if($this->db->affected_rows() > 0)
				{
					$output['message'] = 'Please enter OTP sent on admin email.';
					$output['title'] = 'Require OTP';
				}
				else
				{
					$output['error'] = true;
					$output['title'] = 'Sorry';
					$output['message'] = 'Error generating OTP, pls contact admin.';

				}				
			}
			else if(!empty($logged_user) && isset($logged_user['role_id']) && $logged_user['otp_verified'])
			{
				if($this->input->post('loginotp') == $logged_user['otp'])
				{
					$this->session->set_userdata('user_session', $logged_user);
					$this->auth_model->loginlogs();

					$output['message'] = 'Login Successfull.';
					$output['title'] = 'Welcome';
					$output['otpstatus'] = true;
				}
				else
				{
					$output['error'] = true;
					$output['title'] = 'Sorry, Invalid OTP';
					$output['message'] = 'Please enter correct OTP';
				}
			}
	        else
	        {
				$output['error'] = true;
				$output['title'] = 'Sorry';
				$output['message'] = 'Invalid username or password.';
			}
			// echo json_encode($output);
		}
		else
		{
			$output['error'] = true;
			$output['title'] = 'Error';
			$output['message'] = validation_errors();
		}

		// //Updating Login Response
		// $this->updations_model->update('users_loginlogs',['loginlog_id'=>$logId],['login_status'=>$login_status,'login_response'=>json_encode($output)]);

		echo json_encode($output);
		
	}

	public function logmeout()
    {
		$this->session->unset_userdata('user_session');
        $this->session->sess_destroy();
		redirect('/');
	}

	public function unauthorised()
	{
		if($this->session->has_userdata('user_session'))
			$this->load->view('unauthorised');
		else
			redirect('/');
	}


/* ******************** XO-Admin URLs START *********************************************** */

	public function xoadmin()
	{
		if($this->session->has_userdata('user_session'))
		{
			// $this->load->view('dashboard');
			if($_SESSION['user_session']['role_id'] == '1')
				$this->load->view('dashboard');
			else
				redirect('unauthorised');
		}
		else
			redirect('/');
	}


	public function university()
	{
		if($this->session->has_userdata('user_session'))
		{
			if($_SESSION['user_session']['role_id'] == '1')
				$this->load->view('university');
			else
				redirect('unauthorised');
		}
		else
			redirect('/');
	}

	public function subjects()
	{
		if($this->session->has_userdata('user_session'))
		{
			if($_SESSION['user_session']['role_id'] == '1')
				$this->load->view('subject');
			else
				redirect('unauthorised');
		}
		else
			redirect('/');
	}

	public function users()
	{
		if($this->session->has_userdata('user_session'))
		{
			if($_SESSION['user_session']['role_id'] == '1')
				$this->load->view('users');
			else
				redirect('unauthorised');
		}
		else
			redirect('/');
	}
/* ******************** XO-Admin URLs END *********************************************** */



/* ******************** XO-Users/XO-Lite URLs START *********************************************** */

	public function xolite()
	{
		if($this->session->has_userdata('user_session'))
		{
			// $this->load->view('dashboard');
			if($_SESSION['user_session']['role_id'] == '2')
				$this->load->view('dashboard');
			else
				redirect('unauthorised');
		}
		else
			redirect('/');
	}


	public function sessions()
	{
		if($this->session->has_userdata('user_session'))
		{
			if($_SESSION['user_session']['role_id'] == '2')
				$this->load->view('sessions');
			else
				redirect('unauthorised');
		}
		else
			redirect('/');
	}




























}
