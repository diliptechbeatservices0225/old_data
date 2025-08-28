<?php
class Getdata_model extends CI_Model
{

    public function get_data_in_object($table,$where)
    {
        $query=$this->db->get_where($table,$where);
        if($query->num_rows()>0)
            return $query->row_array();
        else
            return [];
    }


    public function get_admin_role($record_id)
    {
        $query=$this->db->select('admin_role_id, role_name, role_description')
                        ->where('admin_role_id',$record_id)
                        ->get('administrator_roles');
        //print_r($this->db->last_query());
        //print_r($query->row_array());
        return $query->row_array();
    }

    public function get_admin_module($record_id)
    {
        $query=$this->db->select('admin_module_id, parent_menu, module_name,module_route,module_description')
                        ->where('admin_module_id',$record_id)
                        ->get('administrator_modules');
        //print_r($this->db->last_query());
        //print_r($query->row_array());
        return $query->row_array();
    }

    public function get_admin_user($record_id)
    {
        $query=$this->db->select('admin_uid, admin_name, admin_phone, admin_email, admin_username, admin_password, admin_role')
                        ->where('admin_uid',$record_id)
                        ->get('admin_users');
        // print_r($this->db->last_query());
        return $query->row_array();
    }

    public function get_master_billingcycle($record_id)
    {
        $query=$this->db->select('billing_cycle_id, billing_cycle_title, billing_cycle_dates')
                        ->where('billing_cycle_id',$record_id)
                        ->get('master_billing_cycle');
        // print_r($this->db->last_query());
        return $query->row_array();
    }

    public function get_master_codcycle($record_id)
    {
        $query=$this->db->select('cod_cycle_id, cod_cycle_title, cod_cycle_dates')
                        ->where('cod_cycle_id',$record_id)
                        ->get('master_cod_cycle');
        // print_r($this->db->last_query());
        return $query->row_array();
    }

    public function get_billingdates($record_id)
    {
        $query=$this->db->select('billing_cycle_dates')
                        ->where('billing_cycle_id',$record_id)
                        ->get('master_billing_cycle');
        // print_r($this->db->last_query());
        return $query->row_array();
    }

    public function get_coddates($record_id)
    {
        $query=$this->db->select('cod_cycle_dates')
                        ->where('cod_cycle_id',$record_id)
                        ->get('master_cod_cycle');
        // print_r($this->db->last_query());
        return $query->row_array();
    }

    public function get_master_transitpartner($record_id)
    {
        $query=$this->db->select('transitpartner_id, transitpartner_name,transitpartner_logo ,transitpartner_description')
                        ->where('transitpartner_id',$record_id)
                        ->get('master_transit_partners');
        // print_r($this->db->last_query());
        return $query->row_array();
    }

    public function get_master_transitpartner_account($record_id)
    {
        $query=$this->db->select('account_id, parent_id,account_name ,account_description,account_key,account_username,account_password,base_weight')
                        ->where('account_id',$record_id)
                        ->get('master_transitpartners_accounts');
        // print_r($this->db->last_query());
        return $query->row_array();
    }

    public function get_master_weightslab($record_id)
    {
        $query=$this->db->select('weightslab_id, slab_title, base_weight, additional_weight')
                        ->where('weightslab_id',$record_id)
                        ->get('master_weightslab');
        // print_r($this->db->last_query());
        return $query->row_array();
    }

    public function get_master_pincode($record_id)
    {
        $query=$this->db->select('pincode_id, pincode, pin_city,pin_state')
                        ->where('pincode_id',$record_id)
                        ->get('tbl_pincodes');
        // print_r($this->db->last_query());
        return $query->row_array();
    }

    public function get_master_zone($record_id)
    {
        $query=$this->db->select('zone_id, source_city, destination_pin,zone')
                        ->where('zone_id',$record_id)
                        ->get('tbl_zone');
        // print_r($this->db->last_query());
        return $query->row_array();
    }

    public function get_master_b2b_zone($record_id)
    {
        $query=$this->db->select('b2b_zone_id, source_city, destination_pin, dst_zone, src_zone')
                        ->where('b2b_zone_id',$record_id)
                        ->get('tbl_zoneb2b');
        // print_r($this->db->last_query());
        return $query->row_array();
    }

    public function get_pocdetails($record_id)
    {
        $query=$this->db->select('admin_email,admin_phone')
                        ->where('admin_uid',$record_id)
                        ->get('admin_users');
        // print_r($this->db->last_query());
        return $query->row_array();
    }


    

    public function get_coddata($postData)
    {
        return $this->db->get_where("shipments_cods",$postData)->row_array();
    }

    public function pincodelookup($record_id)
    {
        $query=$this->db->select('pin_city,pin_state')
                        ->where('pincode',$record_id)
                        ->limit(1)
                        ->get('tbl_pincodes');
        return $query->row_array();
    }

    public function get_allusers()
    {
        return $this->db->select('user_id')->get("users")->result_array();
    }

    public function get_users_module($record_id)
    {
        $query=$this->db->select('user_module_id, parent_menu, module_name,module_route,module_description')
                        ->where('user_module_id',$record_id)
                        ->get('userpanel_modules');
        //print_r($this->db->last_query());
        //print_r($query->row_array());
        return $query->row_array();
    }




    public function get_active_admin_users()
    {
        $query = $this->db->select('admin_uid as id, admin_name as name')
            ->where('admin_status', '1')
            ->where_not_in('admin_role', ['1'])
            ->get('admin_users');
            
        return $query->result();
    }

    public function get_users_ticketsrules($id)
    {
        $query = $this->db->select('ticket_rules_id, ticket_category, admin_id, priority, rule_status, assign_count')
            //->join('admin_users as au', 'au.admin_uid = users_tickets_rules.admin_id')
            ->where('ticket_category', $id)
            ->where('rule_status', '1')
            ->get('users_tickets_rules');
        return $query->result();
        //echo $this->db->last_query();exit;
    }
    public function get_users_tickets_replytemplates($record_id,$category_id)
    {
        $result = $this->get_parent_child_category($resultType='by_id',$category_id);
        $resultArray = $query = $this->db->select('replytemplate_id,replytemplate_title, replytemplate_message,ticket_category_id')
            ->where('replytemplate_id', $record_id)
            ->get('users_tickets_replytemplates')->row_array();
            if(is_array($result) && count($result)){
                $resultRow = $this->db->where('ticket_category_id',$category_id)->get('users_ticket_category')->row();
                if(!empty($resultRow) && $resultRow->parent_category == '0'){
                    $resultArray['parent_id']=$resultRow->ticket_category_id; 
                }else{
                    $resultArray['parent_id']=$resultRow->parent_category;
                }

                $resultArray['subcategory_ids'] = $this->get_parent_child_category($resultType='by_id',$id=$result[0]->parent_category_id);
                $resultArray['category_id']     =$result[0]->parent_category_id;
                $resultArray['subcategory_id']  =$result[0]->child_category_id;
            }
        return _json($resultArray);
    }

    public function getAssignedTicket($record_id)
    {
        $query = $this->db->select('replytemplate_id, replytemplate_message')
            ->where('replytemplate_id', $record_id)
            ->get('users_tickets_replytemplates');
        return _json($query->row_array());
    }


    public function get_ticket_details()
    {
        $ticketNumber = $this->input->post('ticket') ?? ($this->input->get('ticket') ?? 0);
        if (!empty($ticketNumber)) {
            $ticketNumber = base64_decode($ticketNumber);
        }
        $offset = $this->input->post('offset') ?? ($this->input->get('offset') ?? 0);
        if (empty($offset)) {
            $offset = 0;
        }
        $result = $this->db->select("tickets_messages_id, ticket_id, message_by, ifnull(`users`.fullname,`au`.admin_name) as username, message_from, message, attachment, utm.added_on")
            ->join('users', "users.user_id=utm.message_from and utm.message_by='user' ", 'left')
            ->join('admin_users au', "au.admin_uid=utm.message_from and utm.message_by='agent' ", 'left')
            ->where("ticket_id", $ticketNumber)
            ->order_by("utm.added_on", "desc")
            ->limit(10, ($offset * 10))
            ->get('users_tickets_messages utm');
        $data['count'] = $result->num_rows();
        $data['data'] = $result->result();

        return $data;
    }
    public function get_template()
    {
        $category_id = $this->input->post('category_id','');
        $template_id = $this->input->post('template_id') ?? ($this->input->get('template_id') ?? 0);

            $query = $this->db->select("replytemplate_id,ticket_category_id,replytemplate_title,replytemplate_message")
            ->where("replytemplate_status", "1");
            if( !empty($category_id) ){
                return $query->where("ticket_category_id", $category_id)->get('users_tickets_replytemplates utm')->result();
            }else if( !empty($template_id) ){
                return $query->where("replytemplate_id", $template_id)->get('users_tickets_replytemplates utm')->row_array();
            }   
    }
    public function get_ticket_by_id($ticket_id)
    {
        return $this->db->select('ticket_status,ticket_priority')
            ->where('ticket_id', $ticket_id)
            ->get('users_tickets')->row_array();
    }
    public function get_sub_categories($category_id,$type="all")
    {
        $query = $this->db->select('ticket_category_id,parent_category,ticket_category,estimated_tat,ticket_category_status');
        $query->where('parent_category', $category_id);
            if($type == 'active'){
                $query->where('ticket_category_status','1');
            }else if($type == 'not_deleted'){
                $query->where('ticket_category_status<>','2');
            }else if($type == 'inactive'){
                $query->where('ticket_category_status','0');
            }
           return $query->get('users_ticket_category')->result();
    }
    
    public function get_parent_child_category($resultType='only_active',$id=null){
        $query = $this->db->select("utc.ticket_category_id AS parent_category_id,
                                    utc.ticket_category AS parent_category,
                                    utc.ticket_category_status as parent_category_status,
                                    utc.estimated_tat as parent_estimated_tat,
                                    utc2.ticket_category_id AS child_category_id,
                                    utc2.ticket_category_status as child_category_status,
                                    utc2.ticket_category AS child_category,
                                    utc2.estimated_tat as child_estimated_tat")
        ->join('users_ticket_category utc2', "utc.ticket_category_id=utc2.parent_category", 'left')
        ->where('utc.parent_category','0');
        if($resultType != 'all' && $resultType=="only_active"){
            $query->where('utc.ticket_category_status','1');
        }if($resultType != 'all' && $resultType=="by_id" && !empty($id)){
            $query->where('utc.ticket_category_id',$id)
                  ->or_where('utc2.ticket_category_id',$id);
        }if($resultType == 'not_deleted'){
            $query->where('utc.ticket_category_status<>','2')
                  ->or_where('utc2.ticket_category_status<>','2');
        }      
        return $query->get('users_ticket_category utc')->result();
    }

    public function get_datacod_TRN($cod_trn)
    {
        return $cod_amount =$this->db->select('cod_amount,total_remitted,total_adjusted')
                    ->where('user_id',$cod_trn['user_id'])
                    ->where('cod_id',$cod_trn['cod_id'])
                    ->get('shipments_cods')
                    ->row_array();
    }

    public function get_remit_adjust($data)
    {
        $query=$this->db->where('cod_id',$data['cod_id'])
            ->where('user_id',$data['user_id'])
            ->where('action_type',$data['data_type'])
            ->get('shipments_cods_transactions');
        return $query->result();
    }

    public function get_ticket_template_by_admin_id($adminid){
        $query = $this->db->select("utr.replytemplate_id, utr.replytemplate_title, utr.replytemplate_message")
        ->join('users_ticket_category utc', "tr.ticket_category = utc.ticket_category_id")
        ->join('users_tickets_replytemplates utr', "tr.ticket_category = utr.ticket_category_id",'left')
        ->where('utc.ticket_category_status','1')
        ->where('tr.rule_status','1')
        ->where('tr.admin_id',$adminid);
        return $query->get('users_tickets_rules tr')->result();
    }

    public function getInvoiceDetails($user_id,$get_invoice_date){
        $query = $this->db->select('*')->from('shipments_invoices')->where(array('user_id'=>$user_id, 'invoice_type'=>'2','invoice_status'=>'2'))->where_in('invoice_date',$get_invoice_date)->order_by('px_invoice_number', 'desc')->get();
        return $query->result();
    }

    public function table_data_in_object($table,$where)
    {
        $query=$this->db->get_where($table,$where);
        if($query->num_rows()>0)
            return $query->row();
        else
            return false;
    }

    public function get_WA_SMS_data_for_pushAPI($awb_number)
    {
        $query = $this->db->select('S.user_id,S.consignee_name,S.consignee_mobile,S.waybill_number,S.shipment_id,S.added_on,U.surcharge_4, U.display_name, U.billing_type, U.fullname,U.token_key,UWS.enable_whatsapp,tracking_pickup,tracking_ofd,tracking_delivery,tracking_ndr,USMS.enable_sms,on_pickup,on_ofd,on_delivered')
                          ->join('users U ','S.user_id = U.user_id','inner')
                          ->join('users_whatsapp_settings UWS','S.user_id = UWS.user_id','left')
                          ->join('users_sms_settings USMS',' S.user_id = USMS.user_id','left')
                          ->where('S.waybill_number',$awb_number)
                          ->get('shipments S');
        return $query->row();
        // _print_r($this->db->last_query(),1); 
    }

    public function get_data_in_object_adv($data,$where,$join,$orderby,$table)
    {
        $this->db->select($data);
        if($join){
            foreach($join as $key => $val){
                $this->db->join($key,$val);
            }
        }
        if($orderby){
            $this->db->order_by($orderby);
        }
        $this->db->where($where);
        $query = $this->db->get($table);
        if($query->num_rows()>0)
            return $query->row();
        else
            return false;
    }

    public function get_data_in_array($select,$where,$join,$table){
        $this->db->select($select);
        if($join){
            foreach($join as $key => $val){
                $this->db->join($key,$val);
            }
        }
        $this->db->where($where);
        return $query = $this->db->get($table)->result();
    }

    public function fmbilling_transit_shipments()
    {
        $this->db->select('S.waybill_number,S.user_status,SB.updated_on,SS.recorded_on,MTA.account_name,S.shipment_type');
        $this->db->join('shipments_billing SB','SB.waybill_number= S.waybill_number');
        $this->db->join('shipments_status_logs SS','SS.waybill_number= S.waybill_number AND SS.px_statuscode = S.user_status');
        $this->db->join('master_transitpartners_accounts MTA','MTA.account_id= S.fulfilled_account');
        $this->db->where("SS.recorded_on BETWEEN DATE_SUB(now(), INTERVAL 1 DAY) AND now()");
        $this->db->where_in('S.user_status',['223','234','233','235','238','228','225','226']);
        $this->db->where('SB.billing_date IS NULL');
        // $this->db->where('S.shipment_type <>','reverse');
        $this->db->GROUP_BY('SS.waybill_number,SB.waybill_number');
        return $this->db->get('shipments S')->result();
        //  _print_r($this->db->last_query(),1);
    }
    public function get_category_by_id($category_id)
    {
        // $dbreport = $this->load->database('ReportingDB', TRUE);
        return $this->db->select('ticket_category_id,ticket_category')
            ->where('ticket_category_id',$category_id)
            ->get('users_ticket_category')->result();
    }

    public function get_user_ticket_rule($ticket_category)
    {
        $user_priority = $this->db->select('max(priority) as user_priority,count(ticket_rules_id) as nof_users')
        ->where('rule_status','1')
        ->where('ticket_category',$ticket_category)
        ->get('users_tickets_rules')->row();
       
        $totalUsers = 0;
        if( !empty($user_priority->user_priority) ){
            $totalUsers = $user_priority->user_priority;
        }

        $prvAssignedUser = $this->db->select('priority')->where('rule_status','1')->where('ticket_category',$ticket_category)->where('assign_count',1)->get('users_tickets_rules')->row();
        
        if( !empty($prvAssignedUser)  && $user_priority->nof_users > 1){ //Execute this code if at-least one ticket assignt to users of this category.
            if($totalUsers == $prvAssignedUser->priority){
                $this->db->set('assign_count', '1')->where('ticket_category',$ticket_category)->where('rule_status','1')->where('priority',0)->update('users_tickets_rules');
                $this->db->set('assign_count', '0')->where('ticket_category',$ticket_category)->where('rule_status','1')->where('priority',$prvAssignedUser->priority)->update('users_tickets_rules');
            }else{
                $this->db->set('assign_count', '1')->where('ticket_category',$ticket_category)->where('rule_status','1')->where('priority',$prvAssignedUser->priority +1)->update('users_tickets_rules');
                $this->db->set('assign_count', '0')->where('ticket_category',$ticket_category)->where('rule_status','1')->where('priority',$prvAssignedUser->priority)->update('users_tickets_rules');
            }
        }else{ //Execute this code if no assignt to users of this category.
            $this->db->set('assign_count', '1')->where('ticket_category',$ticket_category)->where('rule_status','1')->where('priority',0)
            ->update('users_tickets_rules');
        }
        return  $this->db->select('admin_id')->where('rule_status','1')->where('ticket_category',$ticket_category)->where('assign_count',1)->get('users_tickets_rules')->row();
    }

    public function get_admin_user_by_id($user_id)
    {
        return $query = $this->db->where('admin_uid', $user_id)->get('admin_users')->row();       
    }
    /**
     * weight_update function return the data on behalf of given filter inputs
     */
    public function weight_update($getCount = false)
    {

        $agent = ($this->input->post('users') ??'' );
        $wrr_id = ($this->input->post('wrr_id') ?? '');
        $waybill_number = ($this->input->post('waybill_number') ?? '');
        $waybill_number_arr = explode(",",$waybill_number);
        $request_status = ($this->input->post('request_status') ?? '');
        $added_by = ($this->input->post('added_by') ?? '');
        $from_date = ($this->input->post('from_date') ?? '');
        $to_date = ($this->input->post('to_date') ?? '');

        $admin_uid = $this->session->userdata('user_session')['admin_uid'];
        $offset = $this->input->post('offset') ?? ($this->input->get('offset') ?? 0);
        if (empty($offset)) { $offset = 0; }

        if (empty($from_date) || empty($to_date)) {
            $from_date = date('Y-m-d', strtotime(' - 3 days')) . " 00:00:00";
            $to_date = date('Y-m-d') . " 23:59:59";
        } else {
            $from_date = date('Y-m-d', strtotime($from_date)) . " 00:00:00";
            $to_date = date('Y-m-d', strtotime($to_date)) . " 23:59:59";
        }

        if ($getCount) {
            $query = $this->db->select('count(wrr_id) as totalCount');
        } else {
            $query = $this->db->select('*');
            $offset = $offset==0?1:$offset;
            $query->limit(100, ($offset * 100)-100);
        }
        if (!empty($waybill_number)){$query->where_in('waybill_number', $waybill_number_arr);}
        if ( in_array($request_status,['0','1','2','3']) ){$query->where('request_status', $request_status);}
        if (!empty($added_by)){$query->where('added_by', $added_by);}

        $dateField = 'twrr.added_on';
        $query->where(" $dateField between '$from_date' and '$to_date' ")->order_by($dateField, "desc");
        $result = $query->get('tbl_weight_reconcile_requests twrr');
        if ($getCount) {
            return  $result->row();
        } else {
            $data['count'] = $result->num_rows();
            $data['data']  = $result->result();
        }

        return $data;
    }
}
?>