<?php

class Statusupdate_model extends CI_Model
{
    public function status_user($record_id,$new_status)
    {
        return $this->db->set('status',$new_status)
                        ->where('uid',$record_id)
                        ->update('users');
    }


    public function status_admin_module($record_id,$new_status)
    {
        return $this->db->set('module_status',$new_status)
                        ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                        ->where('admin_module_id',$record_id)
                        ->update('administrator_modules');
    }

    public function status_admin_user($record_id,$new_status)
    {
        return $this->db->set('admin_status',$new_status)
                        ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                        ->where('admin_uid',$record_id)
                        ->update('admin_users');
    }

    public function status_master_billingcycle($record_id,$new_status)
    {
        return $this->db->set('billing_cycle_status',$new_status)
                        ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                        ->where('billing_cycle_id',$record_id)
                        ->update('master_billing_cycle');
    }


    public function status_master_codcycle($record_id,$new_status)
    {
        return $this->db->set('cod_cycle_status',$new_status)
                        ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                        ->where('cod_cycle_id',$record_id)
                        ->update('master_cod_cycle');
    }


    public function status_master_transitpartner($record_id,$new_status)
    {
        // return $this->db->set('transitpartner_status',$new_status)
        //                 ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
        //                 ->where('transitpartner_id',$record_id)
        //                 ->update('master_transit_partners');

        $this->db->trans_start();
        $this->db->set('transitpartner_status',$new_status)
                ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                ->where('transitpartner_id',$record_id)
                ->update('master_transit_partners');
        
        $this->db->set('account_status',$new_status)
                ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                ->where('parent_id',$record_id)
                ->update('master_transitpartners_accounts');
        $this->db->trans_complete();
        return ($this->db->trans_status() === TRUE ? '1'  : FALSE);
    }

    public function status_master_transitpartner_account($record_id,$new_status)
    {
        return $this->db->set('account_status',$new_status)
                        ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                        ->where('account_id',$record_id)
                        ->update('master_transitpartners_accounts');
    }


    public function status_master_weightslab($record_id,$new_status)
    {
        return $this->db->set('slab_status',$new_status)
                        ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                        ->where('weightslab_id',$record_id)
                        ->update('master_weightslab');
    }

    public function status_master_user($record_id,$new_status)
    {
        return $this->db->set('account_status',$new_status)
                        ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                        ->where('user_id',$record_id)
                        ->update('users');
    }

    public function status_users_module($record_id,$new_status)
    {
        return $this->db->set('module_status',$new_status)
                        ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                        ->where('user_module_id',$record_id)
                        ->update('userpanel_modules');
    }

    public function agreement_status($record_id,$new_status)
    {
        return $this->db->set('agreement_status',$new_status)
                        ->where('agreement_id',$record_id)
                        ->update('tbl_agreements');
    }

    public function status_app_notifications($record_id,$new_status)
    {
        return $this->db->set('notification_status',$new_status)
                        ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                        ->where('notification_id',$record_id)
                        ->update('tbl_notifications');
    }

    public function site_manage_status($record_id,$new_status)
    {
        $result=$this->db->select('site_type,update_type')->where('sitemgmt_id',$record_id)->get('tbl_sitemanagement')->row();
        // print_r($this->db->last_query());
        // _print_r($result,1);
        $this->db->trans_start();
        $this->db->set('update_status','0')
                    ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                    ->where('site_type',$result->site_type)
                    ->where('update_type',$result->update_type)
                    ->update('tbl_sitemanagement');
        $this->db->set('update_status',$new_status)
                        ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                        ->where('sitemgmt_id',$record_id)
                        ->update('tbl_sitemanagement');

        $this->db->trans_complete();
        return ($this->db->trans_status() === TRUE ? '1'  : FALSE);
    }
    public function status_master_ticket_category($record_id,$new_status)   {        
        if($new_status<2){
            $result = $this->db->select('ticket_category_id,parent_category,ticket_category_status')
                    ->where('ticket_category_status<>','2')
                    ->where('ticket_category_id',$record_id)
                    ->get('users_ticket_category')->row();
            if(!empty($result)){
                if($result->parent_category != 0 && $new_status){
                    $parentRow = $this->db->select('ticket_category_id,parent_category,ticket_category_status')
                    ->where('ticket_category_status<>','2')
                    ->where('ticket_category_id',$result->parent_category)
                    ->get('users_ticket_category')->row();

                    if($parentRow->ticket_category_status == 0 && $new_status){
                        $this->db->set('ticket_category_status',$new_status)
                        ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                        ->where('ticket_category_id',$parentRow->ticket_category_id)
                        ->update('users_ticket_category');
                    }
                }else if($result->parent_category != 0  && $new_status == 0){
                    $nofActiveSubCategory = $this->db->select(' count(ticket_category_id) count')
                    ->where('ticket_category_status','1')
                    ->where('parent_category', $result->parent_category)
                    ->get('users_ticket_category')->row();

                    if(!empty($nofActiveSubCategory) && $nofActiveSubCategory->count == 1){
                        $this->db->set('ticket_category_status',$new_status)
                            ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                            ->where('ticket_category_id',$result->parent_category)
                            ->update('users_ticket_category');
                    }
                }else if($result->parent_category == 0  && $new_status == 0){
                    $this->db->set('ticket_category_status',$new_status)
                        ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                        ->where('parent_category',$result->ticket_category_id)
                        ->update('users_ticket_category');
                }
            }
        }else if($new_status==2){
            $results = $this->db->select('ticket_category_id')
                    // ->where('ticket_category_status','2')
                    ->where('parent_category',$record_id)
                    ->get('users_ticket_category')->result();
            $tempArr = [];
            if(is_array($results) && count($results)>0){
                foreach($results as $value){
                    $tempArr[] = $value->ticket_category_id;
                } 
            }
            if(is_array($tempArr) && count($tempArr)>0){
                $this->db->set('ticket_category_status',$new_status)
                ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                ->where_in('ticket_category_id',$tempArr)
                ->update('users_ticket_category');
            }
        }

        return $this->db->set('ticket_category_status',$new_status)
                        ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                        ->where('ticket_category_id',$record_id)
                        ->update('users_ticket_category');
    }
    public function status_master_ticket_category_templates($record_id,$new_status)   {
        return $this->db->set('replytemplate_status',$new_status)
                        ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                        ->where('replytemplate_id',$record_id)
                        ->update('users_tickets_replytemplates');
    }
    public function ticket_status_and_priority_update($type,$id,$new_status)   {
        if($type=='priority'){
            $query = $this->db->set('ticket_priority',$new_status);
        }else if($type=='status'){
            $query = $this->db->set('ticket_status',$new_status);
        }else{
            return false;
        }
        return $query->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                        ->where('ticket_id',$id)
                        ->update('users_tickets');
                        
    }
    
    public function ticket_reassign($ticket_id,$user_id)   {
       
                $query = $this->db->set('ticket_assigned_to',$user_id);        
        return $query->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                        ->where('ticket_id',$ticket_id)
                        ->update('users_tickets');
                        
    }
    
    public function update_ststusnoti($updates_id,$update_status)   {
       
        $query = $this->db->set('update_status',$update_status);        
        return $query->set('added_by',$this->session->userdata['user_session']['admin_username'])
                    ->where('updates_id',$updates_id)
                    ->update('tbl_modalupdates');
                        
        }

    public function update_status_codtally($codtally_id,$codtally_status)   
    {
        $query = $this->db->set('codtally_status',$codtally_status);        
        return $query->set('added_by',$this->session->userdata['user_session']['admin_username'])
                    ->where('codtally_id',$codtally_id)
                    ->update('users_codtally');
    }
    
}




?>