<?php
class Updations_model extends CI_Model
{
    public function update($table, $where,$data) {
        $this->db->where($where);
        $update = $this->db->update($table, $data); 
        return $update;
    }


    public function user_update($form_data_user,$form_data_kyc,$form_data_poc,$uid)
    {
        $this->db->trans_start();
            $this->db->where('user_id',$uid)->update('users',$form_data_user);
            $this->db->where('user_id',$uid)->update('users_kyc',$form_data_kyc);
            $this->db->where('user_id',$uid)->update('users_poc',$form_data_poc);
        $this->db->trans_complete();
        return ($this->db->trans_status() === TRUE ? '1'  : FALSE);
    }

    public function convert_billingtype($biling_type_data)
    {
        return $this->db->set('billing_type',$biling_type_data['new_status'])
                    ->set('codadjust',$biling_type_data['codadjust'])
                    ->set('updated_by',$this->session->userdata['user_session']['admin_username'])
                    ->where('user_id',$biling_type_data['record_id'])
                    ->update('users');
            // print_r($this->db->last_query());
    }

    public function ins_user_completeregis($form_data_user,$form_data_wtslab,$form_data_balances,$form_data_kyc,$form_data_poc,$uid, $users_temp)
    {
        $this->db->trans_start();
        $this->db->insert('users',$form_data_user);
        $user_id=$this->db->insert_id();

        $this->db->where('tmp_userid',$uid)->update('users_temp',$users_temp);

        $form_data_balances['user_id']=$user_id;
        $form_data_kyc['user_id']=$user_id;
        $form_data_poc['user_id']=$user_id;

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

    public function update_warehouse($formdata,$addr_id)
    {
        // _print_r($addr_id,1);
        return $this->db->where('user_address_id',$addr_id)
                        ->update('users_address',$formdata);
    }

     public function update_batch_data($table_name,$data,$id){
        return $this->db->update_batch($table_name,$data, $id);
    }

    public function updt_users_module($formdata,$rec_id)
    {
        return $this->db->where('user_module_id',$rec_id)
                        ->update('userpanel_modules',$formdata);
    }

    public function update_request($data,$where,$table)
    {
        return $this->db->set($data)
                        ->where($where)
                        ->update($table);
    }

    public function update_master_ticketcategory($formdata,$rec_id)
    {
        $estimated_tat = $formdata['estimated_tat'];
        unset($formdata['estimated_tat']);
        
        // $this->db->select('parent_category');
        // $this->db->where('ticket_category_id',$formdata['parent_category']);
        // $result = $this->db->get('users_ticket_category')->result();

        $result = $this->db->where('ticket_category_id',$rec_id)
                    ->update('users_ticket_category',$formdata);
        
        $result2= $this->db->where('ticket_category_id='. $formdata['parent_category'] . ' or parent_category='.$formdata['parent_category'])
                    ->update('users_ticket_category',['estimated_tat'=>$estimated_tat]);
                       
        return $result & $result2;


    }

    public function update_master_ticketcategory_template($formdata,$rec_id)
    {
        return $this->db->where('replytemplate_id',$rec_id)->update('users_tickets_replytemplates',$formdata);
    }
    
    public function update_request_data($data,$where,$where_col,$wherein_val,$table)
    {
        return $this->db->set($data)
        ->where($where)
        ->where_in($where_col,$wherein_val)
        ->update($table);
    }    

    public function update_user_ticket_attachment($ticket_id,$form_data_attachment){
        return $this->db->where('ticket_id', $ticket_id)->update('users_tickets', $form_data_attachment);
    }
}

?>