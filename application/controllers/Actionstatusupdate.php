<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Actionstatusupdate extends CI_Controller
{
    public function __construct()
    {
      parent::__construct();
      $this->load->model('statusupdate_model', 'statusupdate');
      if(!$this->session->has_userdata('user_session'))
		exit();
    }

    public function users()
    {
        
        if($this->statusupdate->status_user($this->input->post('record_id'),$this->input->post('new_status')))
        {
            $output['message'] = 'User Status updated Successfully.';
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo json_encode($output);
    }

    public function administrator_modules()
    {
        $logdata='Status of admin_module_id '.$this->input->post('record_id').' changed to '.$this->input->post('new_status');
        if($this->statusupdate_model->status_admin_module($this->input->post('record_id'),$this->input->post('new_status')) && $this->updations_model->activity_logs('status_update_admin_module',$logdata))
        {
            $output['message'] = 'Module Status updated Successfully.';
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo json_encode($output);
    }


    public function administrator_users()
    {
        $logdata='Status of admin_uid '.$this->input->post('record_id').' changed to '.$this->input->post('new_status');
        if($this->statusupdate_model->status_admin_user($this->input->post('record_id'),$this->input->post('new_status')) && $this->updations_model->activity_logs('status_update_admin_user',$logdata))
        {
            $output['message'] = 'Sub-Admin Status updated Successfully.';
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo json_encode($output);
    }


    public function master_billingcycles()
    {
        $logdata='Status of billing_cycle_id '.$this->input->post('record_id').' changed to '.$this->input->post('new_status');
        if($this->statusupdate_model->status_master_billingcycle($this->input->post('record_id'),$this->input->post('new_status')) && $this->updations_model->activity_logs('status_update_billing_cycle',$logdata))
        {
            $output['message'] = 'Billing Cycle Status updated Successfully.';
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo json_encode($output);
    }


    public function master_codcycles()
    {
        $logdata='Status of cod_cycle_id '.$this->input->post('record_id').' changed to '.$this->input->post('new_status');
        if($this->statusupdate_model->status_master_codcycle($this->input->post('record_id'),$this->input->post('new_status')) && $this->updations_model->activity_logs('status_update_cod_cycle',$logdata))
        {
            $output['message'] = 'COD Cycle Status updated Successfully.';
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo json_encode($output);
    }

    public function master_transitpartners()
    {
        $logdata='Status of transitpartner_id '.$this->input->post('record_id').' changed to '.$this->input->post('new_status');
        if($this->statusupdate_model->status_master_transitpartner($this->input->post('record_id'),$this->input->post('new_status')) && $this->updations_model->activity_logs('status_update_transitpartner',$logdata))
        {
            $output['message'] = 'Transit Partner Status updated Successfully.';
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo json_encode($output);
    }

    public function master_transitpartners_accounts()
    {
        $logdata='Status of transitpartner_accounts_id '.$this->input->post('record_id').' changed to '.$this->input->post('new_status');
        if($this->statusupdate_model->status_master_transitpartner_account($this->input->post('record_id'),$this->input->post('new_status')) && $this->updations_model->activity_logs('status_update_transitpartner',$logdata))
        {
            $output['message'] = 'Transit Partner account Status updated Successfully.';
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo json_encode($output);
    }


    public function master_weightslabs()
    {
        $logdata='Status of weightslab_id '.$this->input->post('record_id').' changed to '.$this->input->post('new_status');
        if($this->statusupdate_model->status_master_weightslab($this->input->post('record_id'),$this->input->post('new_status')) && $this->updations_model->activity_logs('status_update_weightslab',$logdata))
        {
            $output['message'] = 'Weight-slab Status updated Successfully.';
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo json_encode($output);
    }


    public function master_users()
    {
        $logdata='Status of user_id '.$this->input->post('record_id').' changed to '.$this->input->post('new_status');
        if($this->statusupdate_model->status_master_user($this->input->post('record_id'),$this->input->post('new_status')) && $this->updations_model->activity_logs('status_update_user',$logdata))
        {
            $output['message'] = 'User Status updated Successfully.';
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo json_encode($output);
    }

    public function users_modules()
    {
        $logdata='Status of admin_module_id '.$this->input->post('record_id').' changed to '.$this->input->post('new_status');
        if($this->statusupdate_model->status_users_module($this->input->post('record_id'),$this->input->post('new_status')) && $this->updations_model->activity_logs('status_update_admin_module',$logdata))
        {
            $output['message'] = 'Users Module Status updated Successfully.';
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo json_encode($output);
    }

    public function agreement_status()
    {
        $logdata='Status of agreement '.$this->input->post('record_id').' changed to '.$this->input->post('new_status');
        // _print_r($logdata,1);
        if($this->statusupdate_model->agreement_status($this->input->post('record_id'),$this->input->post('new_status')) && $this->updations_model->activity_logs('status_update_users_module',$logdata))
        {
            $output['message'] = 'Agreement Status updated Successfully.';
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo json_encode($output);
    }

    public function app_notifications()
    {
        $logdata='Status of notification_id '.$this->input->post('record_id').' changed to '.$this->input->post('new_status');
        if($this->statusupdate_model->status_app_notifications($this->input->post('record_id'),$this->input->post('new_status')) && $this->updations_model->activity_logs('status_app_notifications',$logdata))
        {
            $output['message'] = 'Status updated Successfully.';
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo json_encode($output);
    }

    public function site_manage_status()
    {
        // _print_r($this->input->post(),1);
        $logdata='Status of sitemanage_id '.$this->input->post('record_id').' changed to '.$this->input->post('new_status');
        // _print_r($logdata,1);
        if($this->statusupdate_model->site_manage_status($this->input->post('record_id'),$this->input->post('new_status')) && $this->updations_model->activity_logs('status_update_site_manage',$logdata))
        {
            $output['message'] = 'Site-manage Status updated Successfully.';
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo json_encode($output);
    }
    public function status_master_ticket_category()
    {
        $new_status = $this->input->post('new_status');
        $result = $this->db->select("parent_category")->where("ticket_category_id",$this->input->post('record_id'))->get('users_ticket_category')->row();
        $type = "Category";
       if($result != null && $result->parent_category==0){
        $type = "Category";
       }else{
        $type = "Sub-Category";
       }
        $logdata='Status of ticket_category_id '.$this->input->post('record_id').' changed to '.$this->input->post('new_status');
        if($new_status == 2){
            $output['message'] = 'Congrats. Ticket ' . $type .' deleted successfully.';
        }
        if($new_status == 1){
            $output['message'] = 'Congrats. Ticket ' . $type .' status active successfully.';
        }
        if($new_status == 0){
            $output['message'] = 'Congrats. Ticket ' . $type .' status inactive successfully.';
        }

        if($this->statusupdate_model->status_master_ticket_category($this->input->post('record_id'),$this->input->post('new_status')) && $this->updations_model->activity_logs('status_update_master_ticket_category',$logdata))
        {
            // $output['message'] = 'Master Ticket Category Status updated Successfully.';
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo json_encode($output);
    }
    public function master_ticket_templates_updatestatus()
    {       
        $new_status = $this->input->post('new_status');
        $output = [];
        $logdata='Status of replytemplate_id '. $this->input->post('record_id') .' changed to '. $this->input->post('new_status');

        if($new_status == 2){
            $output['message'] = 'Congrats. Ticket Template Deleted Successfully..';
        }
        if($new_status == 1){
            $output['message'] = 'Congrats. Ticket Template Status Active Successfully.';
        }
        if($new_status == 0){
            $output['message'] = 'Congrats. Ticket Template Status Inactive Successfully.';
        }

        if($this->statusupdate_model->status_master_ticket_category_templates($this->input->post('record_id'),$this->input->post('new_status')) && $this->updations_model->activity_logs('status_update_master_ticket_templates',$logdata))
        {
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo _json($output);
    }
    public function ticket_priority_status_update()
    {
        $this->form_validation->set_rules('ticket_id', 'Ticket Id', 'required|trim|numeric');
        $this->form_validation->set_rules('ticket_status', 'Ticket status', 'required|trim');
        $this->form_validation->set_rules('type', 'Type', 'required|trim');

        $type = $this->input->post('type');
        $ticket_id = $this->input->post('ticket_id');
        $ticket_status = $this->input->post('ticket_status');

        // $logdata="Status of {$type} ". $this->input->post('ticket_id') .' changed to '.$this->input->post('ticket_status');
        if($type=='priority'){
            $logType='TICKET_PRIORITY_UPDATE';
        }else{
            $logType='TICKET_STATUS_UPDATE';
        }

        $log_data = array(
            'log_type' => $logType,
            'log_data' => json_encode($this->input->post()),
            'logged_by' => $this->session->userdata('user_session')['admin_uid'] ?? 'session-fail',
        );
        if($this->statusupdate_model->ticket_status_and_priority_update($type,$ticket_id,$ticket_status) && $this->insertions_model->insert('users_tickets_logs', $log_data))
        {
            if($ticket_status == 'resolved'){
                $ticketDetails = $this->db->where('ticket_id',$ticket_id)->get('users_tickets')->row();
            
                $category = !empty($ticketDetails->ticket_category) ? $ticketDetails->ticket_category : $ticketDetails->$ticketDetails->ticket_category;
                $user_ticket_rule = $this->getdata_model->get_user_ticket_rule($category);
                
                $ticket_cotegory_details = $this->getdata_model->get_category_by_id($category);
                
                $ticket_assigned_to = 0;
                if(!empty($user_ticket_rule)){
                    $ticket_assigned_to = $user_ticket_rule->admin_id;
                }

                $admin_name  = "";
                $admin_email = "";
                if(!empty($ticket_assigned_to)){
                    $admin_user = $this->getdata_model->get_admin_user_by_id($ticket_assigned_to);
                    $admin_name = $admin_user->admin_name;
                    $admin_email = $admin_user->admin_email;
                }

                $alertsDataUser = array(
                    'fullname'              => $admin_name,                    
                    'email_id'              => $admin_email,
                    'ticket_id'             => $ticket_id,
                    'category_name'         => !empty($ticket_cotegory_details) ? $ticket_cotegory_details[0]->ticket_category : '' ,
                    'sub_category'          =>  '',
                );
                $this->sendalerts_model->trigger_alerts('self_user_ticket_resolved',$alertsDataUser);
            
                $alertsDataUser = [];
                $userData = $this->db->select("username,email_id,user_id,fullname")->where("user_id",$ticketDetails->user_id)->get("users")->row();

                $alertsDataUser = array(
                    'fullname'        => $userData->fullname,                    
                    'email_id'        => $userData->username,
                    'ticket_id'       => $ticketDetails->ticket_id,
                    'category_name'   => !empty($ticket_cotegory_details) ? $ticket_cotegory_details[0]->ticket_category : '' ,
                    'sub_category'    => '',
                    //'ticket_description'    => $this->input->post('ticket_description'),
                );
                $this->sendalerts_model->trigger_alerts('self_user_ticket_resolved',$alertsDataUser);
            }

            $output['data']['status']=$ticket_status;
            $output['status']=true;
            $output['message'] = "Ticket $type updated Successfully.";
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['status'] = false;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        return _json($output);
    }
    public function ticket_reassign_update()
    {
        $this->session_role = !empty($this->session->userdata('user_session')['role_name'])?strtoupper($this->session->userdata('user_session')['role_name']):'';
        if($this->session->has_userdata('user_session')){
			if($this->session_role == 'SUPERADMIN' || $this->permissions_model->check_permission('all_tickets'))
			{
                $this->form_validation->set_rules('ticket_id', 'Ticket Id', 'required|trim|numeric');
                $this->form_validation->set_rules('user_id', 'User Id', 'required|trim');
                // $this->form_validation->set_rules('username', 'Username', 'required|trim');
                // $this->form_validation->set_rules('type', 'Type', 'required|trim');

                $ticket_id = $this->input->post('ticket_id');
                $user_id   = $this->input->post('user_id');
                // $username  = $this->input->post('username');

                $logType='TICKET_REASSIGN';        

                $log_data = array(
                    'log_type' => $logType,
                    'log_data' => json_encode($this->input->post()),
                    'logged_by' => $this->session->userdata('user_session')['admin_uid'],
                );
                if($this->statusupdate_model->ticket_reassign($ticket_id,$user_id) && $this->insertions_model->insert('users_tickets_logs', $log_data))
                {
                    $output['data']['ticket_id']=$ticket_id;
                    $output['data']['user_id']=$user_id;
                    $output['status']=true;
                    $output['message']="Ticket re-assigned successfully.";
                    $output['title']='Congrats';
                }
                else
                {
                    $output['status'] = false;
                    $output['title'] = 'Error';
                    $output['message'] = 'Some Error occurred, Try again.';
                }
                return _json($output);
            }else{
                redirect('unauthorised');
            }
        }else{
            redirect('/');
        }
    }

    public function update_ststusnoti()
    {
        $logdata='Status of updates_id '.$this->input->post('record_id').' changed to '.$this->input->post('new_status');
        if($this->statusupdate_model->update_ststusnoti($this->input->post('record_id'),$this->input->post('new_status')) && $this->updations_model->activity_logs('Update_status_notifications',$logdata))
        {
            $output['message'] = 'Status updated Successfully.';
            $output['title'] = 'Congrats';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo json_encode($output);
    }

    public function update_status_codtally()
    {
        $logdata='Status of codtally_id '.$this->input->post('record_id').' changed to '.$this->input->post('new_status');
        if($this->statusupdate_model->update_status_codtally($this->input->post('record_id'),$this->input->post('new_status')) && $this->updations_model->activity_logs('COD_tally_delete',$logdata))
        {
            $output['title'] = 'Congrats';
            $output['message'] = 'COD tally deleted successfully.';
        }
        else
        {
            $output['error'] = true;
            $output['title'] = 'Error';
            $output['message'] = 'Some Error occurred, Try again.';
        }
        echo json_encode($output);
    }
}
?>