<?php
class Insertions_model extends CI_Model
{

    public function insert($table,$data)
    {
        $this->db->insert($table,$data);
        $insert_id  = $this->db->insert_id();
        return $insert_id;
    }

    public function ins_subjects($tbl_subject,$university_id)
    {
        if(!$this->db->get_where('university', array('subjects !=' => NULL,'university_id'=>$university_id))->num_rows())
            $this->db->set('subjects',$tbl_subject)->where('university_id',$university_id)->update('university');
        else
            $this->db->set('subjects','CONCAT(subjects,"'.$tbl_subject.'")',FALSE)->where('university_id',$university_id)->update('university');

        return $this->db->affected_rows();
    }

    
    /* For Admin Roles */
    public function ins_admin_role($formdata)
    {
        return $this->db->insert('administrator_roles',$formdata);
    }

    /* For Module */
    public function ins_admin_modules($formdata)
    {
        return $this->db->insert('administrator_modules',$formdata);
    }

    /* For Admin User */
    public function ins_admin_user($formdata)
    {
        return $this->db->insert('admin_users',$formdata);
    }

    /* For Billing Cycle */
    public function ins_master_billingcycle($formdata)
    {
        return $this->db->insert('master_billing_cycle',$formdata);
    }

    /* For COD Cycle */
    public function ins_master_codcycle($formdata)
    {
        return $this->db->insert('master_cod_cycle',$formdata);
    }

    /* For Transit Partner */
    public function ins_master_transitpartner($formdata)
    {
        return $this->db->insert('master_transit_partners',$formdata);
    }

    /* For Transit Partner accounts */
    public function ins_master_transitpartner_account($formdata)
    {
        if($formdata['parent_id']=='1' || $formdata['parent_id']=='13' || $formdata['parent_id']=='7' || $formdata['parent_id']=='14')
            $this->db->query("UPDATE users_address set registered_status='0' WHERE address_status <> '2'");

        return $this->db->insert('master_transitpartners_accounts',$formdata);
    }

    /* For Pincode */
    public function ins_master_pincode($formdata)
    {
        return $this->db->insert('tbl_pincodes',$formdata);
    }

    /* For Pin Services */
    public function ins_master_pinservices($formdata)
    {
        $this->db->trans_start();
            $this->db->delete('master_pincodeserviceability', array('account_id' => $formdata[0]['account_id']));
            $this->db->insert_batch('master_pincodeserviceability',$formdata);
        $this->db->trans_complete();
        return ($this->db->trans_status() === TRUE ? '1'  : FALSE);
    }

    /* For weightslab */
    public function ins_master_weightslab($formdata)
    {
        return $this->db->insert('master_weightslab',$formdata);
    }

    /* For Zone */
    public function ins_master_zones($formdata)
    {
        return $this->db->insert_batch('tbl_zone',$formdata);
        // print_r($this->db->last_query());
    }

    /* For B2B Zone */
    public function ins_master_b2b_zones($formdata)
    {
        return $this->db->insert_batch('tbl_zoneb2b',$formdata);
        // print_r($this->db->last_query());
    }
    /* For ODB Pincodes */
    public function ins_oda_pincodes($formdata,$account_id)
    {

        $pincode_arr_chunk = array_chunk(array_column($formdata,'oda_pincode'),100); 

        foreach($pincode_arr_chunk as $chunk_arr){
            $this->db->set('oda_status', '0');
            $this->db->where('account_id', $account_id);
            $this->db->where_in('oda_pincode', $chunk_arr);
            $this->db->update('tbl_oda_pincodes');
        }
        return $this->db->insert_batch('tbl_oda_pincodes',$formdata);
        // print_r($this->db->last_query());
    }

    /* For User's Complete Registration  */
    public function ins_user_completeregis($form_data_user,$form_data_wtslab,$form_data_balances,$form_data_kyc,$form_data_poc)
    {
        // $passkey = random_string('alpha', 6);
        // $passkey = random_string('alpha', 6);
        // $token_key = strtoupper(random_string('alnum', 30));
        // $passhash= password_hash($passkey, PASSWORD_BCRYPT);

        $this->db->trans_start();

        // $form_data_user['password']=$passhash;
        // $form_data_user['passkey']=$passkey;
        // $form_data_user['token_key']=$token_key;
        
        $this->db->insert('users',$form_data_user);
        $user_id=$this->db->insert_id();

        $form_data_balances['user_id']=$user_id;
        // $form_data_cp['user_id']=$user_id;
        $form_data_kyc['user_id']=$user_id;
        $form_data_poc['user_id']=$user_id;
        // $form_data_rates[0]['user_id']=$user_id;
        // $form_data_rates[1]['user_id']=$user_id;
        // $form_data_rates[2]['user_id']=$user_id;

        for($i=0; $i<count($form_data_wtslab); $i++)
        {
            $form_data_wtslab[$i]['user_id'] = $user_id;
        }

        $this->db->insert_batch('users_weightslabs',$form_data_wtslab);
        $this->db->insert('users_balances',$form_data_balances);
        $this->db->insert('users_kyc',$form_data_kyc);
        $this->db->insert('users_poc',$form_data_poc);
        // print_r($this->db->last_query());
        $this->db->trans_complete();

        return ($this->db->trans_status() === TRUE ? '1'  : FALSE);
    }

    /* For Adding Users Weight slab */
    public function ins_user_weightSlab($data)
    {
        return $this->db->insert_batch('users_weightslabs',$data);
    }

    /* For Rates */
    public function ins_user_ratechart($formdata)
    {
        // $this->db->trans_start();
        //     $this->db->delete('users_rates', array('user_id' => $formdata[0]['user_id']));
        //     $this->db->insert_batch('users_rates',$formdata);
        // $this->db->trans_complete();
        // return ($this->db->trans_status() === TRUE ? '1'  : FALSE);

        $this->db->set('rate_status','0')
                 ->where('user_id',$formdata[0]['user_id'])
                 ->update('users_rates');
        // print_r($this->db->last_query());
        // die();
        return $this->db->insert_batch('users_rates',$formdata);
        // print_r($this->db->last_query());
    }

    /* For Priority */
    public function ins_user_courierpriority($formdata)
    {
        $this->db->trans_start();
            // $this->db->set('priority_status','0')->where('user_id',$formdata[0]['user_id'])->update('users_courier_priority');
            $this->db->delete('users_courier_priority', array('user_id' => $formdata[0]['user_id']));
            $this->db->insert_batch('users_courier_priority',$formdata);
        $this->db->trans_complete();
        return ($this->db->trans_status() === TRUE ? '1'  : FALSE);
    }

    /* For Uploading AWBs */
    public function ins_upoad_awbs($formdata)
    {
        return $this->db->insert_batch('pregenerated_awbs',$formdata);
        // print_r($this->db->last_query());
    }

    /* For Remit Cods */
    public function ins_remit_cod($formdata,$cod_amount)
    {
        $action_amount = $this->db->select_sum('action_amount')->where('cod_id',$formdata['cod_id'])->where('user_id',$formdata['user_id'])->where('action_type','remitted')->get('shipments_cods_transactions')->row_array();
        $totalAmount_remitted =$action_amount['action_amount'] + $formdata['action_amount'];
        $remit_amt = $formdata['action_amount'];

        $this->db->trans_start();
            $this->db->insert('shipments_cods_transactions',$formdata);
            $this->db->set('total_remitted',"total_remitted + $remit_amt",false);
            if($cod_amount == $remit_amt || $cod_amount == $totalAmount_remitted) 
            {
                $this->db->set('cod_status','1'); 
            }
            else
            {
                $this->db->set('cod_status','4'); 
            }
            $this->db->where('cod_id',$formdata['cod_id']);
            $this->db->where('user_id',$formdata['user_id']);
            $this->db->update('shipments_cods');
        $this->db->trans_complete();
        return ($this->db->trans_status() === TRUE ? '1'  : FALSE);        
    }

    /* For Tracking Admin Activities */
    public function activity_logs($formdata)
    {
        return $this->db->insert('admin_activity_logs',$formdata);
    }

    

    public function insert_batch($table,$data)
    {
        return $this->db->insert_batch($table,$data);
    }

    public function bulk_master_pincodes($formdata)
    {
        return $this->db->insert_batch('tbl_pincodes',$formdata);
        // print_r($this->db->last_query());
    }

    public function reorder_failedshipments($shipment, $products)
    {
        $this->db->trans_start();
        
            $this->db->insert('shipments',$shipment);
            $insert_id  = $this->db->insert_id();
        
            for($i=0; $i<count($products); $i++)
            {
                unset($products[$i]->shipment_product_id);
                $products[$i]->shipment_id = $insert_id;
            }
            $this->db->insert_batch('shipments_products',$products);
        $this->db->trans_complete();

        return ($this->db->trans_status() === TRUE ? '1'  : FALSE);
    }

    public function bulk_remit_cods($formdata,$cod_amount)
    {
        $action_amount = $this->db->select_sum('action_amount')->where('cod_id',$formdata['cod_id'])->where('user_id',$formdata['user_id'])->where('action_type','remitted')->get('shipments_cods_transactions')->row_array();
        $totalAmount_remitted =$action_amount['action_amount'] + $formdata['action_amount'];
        $remit_amt = $formdata['action_amount'];
        $this->db->trans_start();
            $this->db->insert('shipments_cods_transactions',$formdata);
            $this->db->set('total_remitted',"total_remitted + $remit_amt",false);
            if($cod_amount == $remit_amt || $cod_amount == $totalAmount_remitted) 
            {
                $this->db->set('cod_status','1'); 
            }
            else
            {
                $this->db->set('cod_status','4'); 
            }
            $this->db->where('cod_id',$formdata['cod_id']);
            $this->db->where('user_id',$formdata['user_id']);
            $this->db->update('shipments_cods');
        $this->db->trans_complete();

        return ($this->db->trans_status() === TRUE ? '1'  : FALSE);
    }

    /*Common Function For bulk Adding Default Settings - WeightSlab, Rate, Priority */
    public function insert_default_data($table,$data,$update_column_name)
    {
        $this->db->trans_start();
            $this->db->set($update_column_name,'0')->where($update_column_name,'1')->update($table);
            $this->db->insert_batch($table,$data);
        $this->db->trans_complete();
        return ($this->db->trans_status() === TRUE ? '1'  : FALSE);
    }

    public function portal_site_manage($formdata)
    {
        // _print_r($formdata,1);
        $this->db->trans_start();
        if($formdata['update_type'] == 'wallpaper')
        {
            $this->db->set('update_status','0')
                    ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                    ->where('site_type',$formdata['site_type'])
                    ->where('update_type',$formdata['update_type'])
                    ->update('tbl_sitemanagement');
        }
        else if($formdata['update_type'] == 'notice')
        {
            $this->db->set('update_status','0')
                    ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                    ->where('site_type',$formdata['site_type'])
                    ->where('update_type',$formdata['update_type'])
                    ->update('tbl_sitemanagement');
        }
        $this->db->insert('tbl_sitemanagement',$formdata);
        $this->db->trans_complete();
        return ($this->db->trans_status() === TRUE ? '1'  : FALSE);
        // print_r($this->db->last_query());
    }

    public function ins_master_ticketcategory($formdata)
    {
        return $this->db->insert('users_ticket_category',$formdata);
    }
    public function ins_master_ticketcategory_template($formdata)
    {
        return $this->db->insert('users_tickets_replytemplates',$formdata);
    }
    public function save_user_ticket_assign_rule($data,$ticketCategory){
        
        $this->db->set('rule_status','0')
                    ->where('ticket_category',$ticketCategory)
                    ->where('rule_status','1')
                    ->update('users_tickets_rules');

        return $this->db->insert_batch('users_tickets_rules', $data);
        
    }
    public function save_post($data){
        if($this->db->insert('users_tickets_messages', $data)){
            return  $this->db->insert_id();
        }else{
            return  false;
        }
    }
   
    /*Common Function For bulk Adding and update based on dyanamic status */
    public function insert_update_default_data($table,$data,$set_data,$where)
    {
        $this->db->trans_start();
            $this->db->set($set_data)->where($where)->update($table);
            $this->db->insert_batch($table,$data);
        $this->db->trans_complete();
        return ($this->db->trans_status() === TRUE ? '1'  : FALSE);
    }

    /* User Courier Priority New*/
    public function ins_user_courierpriority_new($formdata)
    {
        $this->db->trans_start();
            $this->db->set('priority_status','0')->where('priority_status','1')->where('user_id',$formdata[0]['user_id'])->update('users_courier_priority');
            $this->db->set('assigned_status','0')->where('assigned_status','1')->where('user_id',$formdata[0]['user_id'])->update('users_courier_assigned');
            $this->db->insert_batch('users_courier_priority',$formdata);
        $this->db->trans_complete();
        return ($this->db->trans_status() === TRUE ? '1'  : FALSE);
    }

    /* User Rates new*/
    public function ins_user_ratechart_new($formdata)
    {
        $this->db->trans_start();
            $getZone = array_column($formdata, 'zone');
            $this->db->set('rate_status','0')
                    ->where('userslab_id',$formdata[0]['userslab_id'])
                    ->where('user_id',$formdata[0]['user_id'])
                    ->where('account_id',$formdata[0]['account_id'])
                    ->where('rate_status','1')
                    ->where('express',$formdata[0]['express'])
                    ->where_in('zone',$getZone)
                    ->update('users_rates_accountwise');
            $this->db->insert_batch('users_rates_accountwise',$formdata);
        $this->db->trans_complete();
        return ($this->db->trans_status() === TRUE ? '1'  : FALSE);
    }

    /* User Rates new*/
    public function ins_user_b2bratechart($formdata)
    {
        $this->db->trans_start();
            $getZone = array_column($formdata, 'zone');
            $this->db->set('rate_status','0')
                    ->where('userslab_id',$formdata[0]['userslab_id'])
                    ->where('user_id',$formdata[0]['user_id'])
                    ->where('account_id',$formdata[0]['account_id'])
                    ->where('rate_status','1')
                    ->where('express',$formdata[0]['express'])
                    ->where_in('zone',$getZone)
                    ->update('users_rates_accountwise');
            $this->db->insert_batch('users_rates_accountwise',$formdata);
        $this->db->trans_complete();
        return ($this->db->trans_status() === TRUE ? '1'  : FALSE);
    }

    public function ins_warehouse_modules($formdata)
    {
        $insert_query = $this->db->insert_string('users_address', $formdata);
        $insert_query = str_replace('INSERT INTO', 'INSERT IGNORE INTO', $insert_query);
        return $this->db->query($insert_query);

    }
}
?>