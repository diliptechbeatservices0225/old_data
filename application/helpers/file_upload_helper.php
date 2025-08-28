<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function excel_upload($field,$path,$filename)
{
    $ci =& get_instance();
    // echo "fileupload -> field=>". $field . "<br/>path=>".$path."\nfilename=>".$filename;
    $config['upload_path']   = FCPATH."/assets/fileuploads/".$path;
    $config['allowed_types'] = "csv";
    //$config['encrypt_name'] = TRUE;
    $config['file_name']      = $filename;
    // $config['file_name'] = $ci->session->userdata['user_session']['user_id'].'-'.random_string('alnum', 25);
    $ci->load->library('upload', $config);
    $ci->upload->initialize($config);
    if(!$ci->upload->do_upload($field)) {
        $output['error'] = true;
        $output['title'] = 'Error';
        $output['message'] = $ci->upload->display_errors();
        // print_r($_FILES);
        // print_r($ci->upload->data());
        return $output;
    }
    else {
        $data = array('upload_data' => $ci->upload->data()); 
        $output['title'] = 'Success';
        $output['message'] = $data['upload_data']['full_path'];
        $output['file_name'] = $config['file_name'].'.csv';
        // $output['message'] = $ci->upload->display_errors();
        return $output;
        // return $data['upload_data']['full_path'];
    }
}

function file_upload($field,$path,$filename)
{
    $ci =& get_instance();
	// echo "fileupload -> field=>". $field . " path=>".$path." filename=>".$filename;
    // $config['upload_path']   = "https://tracking.intargos.com/".$path;
    $config['upload_path']   = FCPATH."/assets/uploads/".$path;
    $config['allowed_types'] = "jpg|jpeg|png";
    // echo "<br>Path11:".$config['upload_path'];
    // $config['file_name']        = $filename;
    $config['file_name']        = $ci->session->userdata['user_session']['user_id'].'-'.$field;
    $ci->load->library('upload', $config);
    $ci->upload->initialize($config);
    if(!$ci->upload->do_upload($field)) {
        // $error = array('error' => $ci->upload->display_errors());
        // $output['error'] = true;
        $output['response'] = 'Error';
        $output['message'] = $ci->upload->display_errors().' - '.$path;
        return $output;
    }
    else {
    	$data = array('upload_data' => $ci->upload->data());
    	$output['response'] = 'Success';
        $output['message'] = $data['upload_data']['file_name'];
        return $output;
    }
}
?>