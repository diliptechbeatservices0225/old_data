<?php
class Exportdata_model extends CI_Model
{
    public function searched_invoices($fields)
    {
        if(!empty($fields["px_invoice_number"]))
            $this->db->where('px_invoice_number', $fields["px_invoice_number"]);
        if(!empty($fields["username"]))
            $this->db->where('username', $fields["username"]);
        if(!empty($fields["business_name"]))
            $this->db->where('business_name', $fields["business_name"]);
        if(!empty($fields["billing_type"]))
            $this->db->where('billing_type', $fields["billing_type"]);
        if(!empty($fields["invoice_status"]) || $fields["invoice_status"] == '0')
            $this->db->where('shipments_invoices.invoice_status', $fields["invoice_status"]);
        if(!empty($fields["from_date"]) && !empty($fields["to_date"]))
            $this->db->where("shipments_invoices.invoice_date BETWEEN '".date('Y-m-d', strtotime($fields["from_date"])). "' AND '".date('Y-m-d', strtotime($fields["to_date"]))."'");

        $this->db->select("shipments_invoices.*, email_id,contact,alt_contact,username, business_name,billing_type,billing_state,kyc_gst_reg,kyc_doc_number,credit_period");
        $this->db->join('users','users.user_id=shipments_invoices.user_id','LEFT');
        $this->db->join('users_kyc','users_kyc.user_id=shipments_invoices.user_id','LEFT');
        $query = $this->db->get('shipments_invoices');
        
        // print_r($this->db->last_query());
        return $query->result();
    }

    public function download_invoice_awbs($invoice_number)
    {
        if($invoice_number != "")
            $query = $this->db->select('S.shipment_id,S.shipment_type,S.waybill_number,payment_mode,consignee_name,consignee_city,consignee_state,consignee_pincode,order_date,S.total_amount as order_amt,S.cod_amount,shipment_length,shipment_width,shipment_height,express_type,user_status,address_title,addressee,pincode,SB.*,SS.status_title')
                        ->where('SB.invoice_number',$invoice_number)
                        ->join('shipments_billing SB','SB.shipment_id=S.shipment_id','LEFT')
                        ->join('users_address UA','S.pick_address_id=UA.user_address_id','LEFT')
                        ->join('shipments_status SS','S.user_status=SS.status_id','LEFT')
                        ->order_by('S.shipment_id', 'ASC')
                        ->get('shipments S');
        // print_r($this->db->last_query());
        return $query->result();
    }

    public function download_cod_awbs($cod_id)
    {
        if(!empty($cod_id))
            $query = $this->db->select('SB.shipment_id, SB.waybill_number, SB.invoice_number, billing_date, SB.cod_amount, cod_gap, cod_status, cod_date, cod_eligible_date, cod_cycle_date, cod_trn,previous_codtrn,account_name')
                        ->where('cod_trn',$cod_id)
                        ->join('shipments S','S.shipment_id=SB.shipment_id','LEFT')
                        ->join('master_transitpartners_accounts MTPA','MTPA.account_id=S.fulfilled_account','LEFT')
                        // ->group_by('cod_trn')
                        ->get('shipments_billing SB');
        // print_r($this->db->last_query());
        return $query->result();
    }

    public function searched_cods($fields)
    {
        if(!empty($fields["business_name"]))
            $this->db->where('business_name', $fields["business_name"]);
        if(!empty($fields["cod_id"]))
            $this->db->where('cod_id', $fields["cod_id"]);
        if(!empty($fields["username"]))
            $this->db->where('username', $fields["username"]);
        if(!empty($fields["codadjust"]))
            $this->db->where('codadjust', $fields["codadjust"]);
        if(!empty($fields["billing_type"]))
            $this->db->where('billing_type', $fields["billing_type"]);
        if(!empty($fields["cod_status"]) || $fields["cod_status"] == '0')
            $this->db->where('cod_status', $fields["cod_status"]);
        if(!empty($fields["from_date"]) && !empty($fields["to_date"]))
            $this->db->where("shipments_cods.cod_cycle_date BETWEEN '".date('Y-m-d', strtotime($fields["from_date"])). "' AND '".date('Y-m-d', strtotime($fields["to_date"]))."'");

        $this->db->select("shipments_cods.*, codadjust,email_id,contact,alt_contact, business_name,billing_type,beneficiary_name, account_number, ifsc_code, bank_name, branch_name, credit_period");
        $this->db->join('users','users.user_id=shipments_cods.user_id','LEFT');
        $query = $this->db->get('shipments_cods');
        
        // print_r($this->db->last_query());
        return $query->result();
    }

    public function reports_shipments($fields)
    {
        $this->db->select('username,fullname,business_name,contact,shipment_type,shipment_id,waybill_number,payment_mode,consignee_name,consignee_mobile, consignee_address1, consignee_address2, consignee_pincode, consignee_city,consignee_state,order_date,shipment_length,shipment_width,shipment_height,shipment_weight,express_type,fulfilled_by,user_status,status_title,cod_amount,remark_1,account_name');
        if (!empty($fields["username"]))
            $this->db->where('username', $fields["username"]);
        if (!empty($fields["business_name"]))
            $this->db->where('business_name', $fields["business_name"]);
        if (!empty($fields["shipment_type"]))
            $this->db->where('shipment_type', $fields["shipment_type"]);
        if (!empty($fields["shipment_id"]))
            $this->db->where('shipment_id', $fields["shipment_id"]);
        if (!empty($fields["waybill_number"]))
            $this->db->where('waybill_number', $fields["waybill_number"]);
        if (!empty($fields["payment_mode"]))
            $this->db->where('payment_mode', $fields["payment_mode"]);
        if (!empty($fields["express_type"]))
            $this->db->where('express_type', $fields["express_type"]);
        if (!empty($fields["fulfilled_account"]))
            $this->db->where('fulfilled_account', $fields["fulfilled_account"]);
        if (!empty($fields["user_status"]))
            $this->db->where_in('user_status', $fields["user_status"]);
        if (!empty($fields["from_date"]) && !empty($fields["to_date"]))
            $this->db->where("order_date BETWEEN '".date('Y-m-d',strtotime($fields["from_date"])). "' AND '".date('Y-m-d',strtotime($fields["to_date"]))."'");
        
        $this->db->join('shipments_status SS','SS.status_id=S.user_status');
        $this->db->join('users U','U.user_id=S.user_id');
        $this->db->join('master_transitpartners_accounts MTPA','MTPA.account_id=S.fulfilled_account');
        $this->db->order_by('S.shipment_id', 'DESC');
        $query = $this->db->get('shipments S');
        // print_r($this->db->last_query());
        return $query->result();
    }

    public function reports_mis($action,$fields=null,$file_type=null)
    {
        if(isset($fields["address_title"]) && strpos($fields["address_title"], " (")){
            $fields["address_title"] = substr($fields["address_title"],0,strpos($fields["address_title"], " ("));
        }

        if(isset($fields["from_date"]) && isset($fields["to_date"]))
        {
            $to_date = new DateTime($fields["to_date"]);
            $from_date = new DateTime($fields["from_date"]);
        }
        
        if($action=='single')
        {
            if(!empty($fields["from_date"]) && !empty($fields["to_date"]) && $to_date->diff($from_date)->format("%a") <= 31)
            {
                #old mis report
                #$this->db->select('username,business_name,fullname,contact,shipment_type,S.shipment_id,S.waybill_number,payment_mode,consignee_name,consignee_mobile, consignee_address1, consignee_address2, consignee_pincode, consignee_city,consignee_state,S.order_date,S.added_on,shipment_length,shipment_width,shipment_height,shipment_weight,express_type,fulfilled_by,user_status,status_title,S.cod_amount,remark_1,account_name,address_title,S.invoice_number,zone,UA.phone, UA.full_address,UA.pincode, UA.address_city,UA.address_state,ssl.ofd1_on,ssl.ofd2_on,ssl.ofd3_on,ssl.ofd_all,ssl.pod,ssl.picked_on,ssl.last_scan_on,ssl.last_scan_location,ssl.last_scan_remark,ssl.ofd_attempts,sb.billing_weight,sb.forward_charges,sb.rto_charges,sb.cod_charges,sb.fov_charges,sb.fsc_charges,sb.surcharge_1,sb.surcharge_2,sb.surcharge_3,sb.ndd_charges,sb.awb_charges,sb.charges_total,sb.gst_amount,sb.total_amount');

                $this->db->select('username,business_name,fullname,contact,shipment_type,S.shipment_id,S.waybill_number,payment_mode,consignee_name,consignee_mobile, consignee_address1, consignee_address2, consignee_pincode, consignee_city,consignee_state,S.order_date,S.added_on,shipment_length,shipment_width,shipment_height,shipment_weight,express_type,fulfilled_by,user_status,status_title,S.cod_amount,remark_1,account_name,UA.address_title,S.invoice_number,zone,UA.phone, UA.full_address,UA_return.full_address as rto_full_address,UA.pincode, UA.address_city,UA.address_state,ssl.ofd1_on,ssl.ofd2_on,ssl.ofd3_on,ssl.ofd_all,ssl.pod,ssl.picked_on,ssl.last_scan_on,ssl.last_scan_location,ssl.last_scan_remark,ssl.ofd_attempts,ssl.expected_pickup,ssl.expected_delivery,ssl.expected_dd,ssl.promised_dd,ssl.delivered_on,ssl.rtomarked_on,ssl.rto_remark,
                MAX(sb.billing_id) AS billing_id,
                SUM(sb.forward_charges) AS forward_charges,
                SUM(sb.rto_charges) AS rto_charges,
                SUM(sb.cod_charges) AS cod_charges,
                SUM(sb.fov_charges) AS fov_charges,
                SUM(sb.fsc_charges) AS fsc_charges,
                SUM(sb.surcharge_1) AS surcharge_1,
                SUM(sb.surcharge_2) AS surcharge_2,
                SUM(sb.surcharge_3) AS surcharge_3,
                SUM(sb.ndd_charges) AS ndd_charges,
                SUM(sb.awb_charges) AS awb_charges,
                SUM(sb.charges_total) AS charges_total,
                SUM(sb.gst_amount) AS gst_amount,
                SUM(sb.total_amount) AS total_amount,
                (SELECT GROUP_CONCAT(DISTINCT CONCAT("Product-", product_name, ", Qty-", SP.product_quantity, ", Price-", SP.product_value) SEPARATOR ", ") FROM shipments_products SP WHERE SP.shipment_id=S.shipment_id AND SP.user_id=S.user_id ) AS product_details',FALSE);
            
                // $this->db->select('GROUP_CONCAT(DISTINCT CONCAT("Product-", product_name, ", Qty-", product_quantity, ", Price-", SP.product_value) SEPARATOR ", ") AS product_details', FALSE);

                if (!empty($fields["username"]))
                    $this->db->like('username', $fields["username"]);
                if (!empty($fields["waybill_number"]))
                    $this->db->like('SP.waybill_number', $fields["waybill_number"]);      
                if (!empty($fields["shipment_id"]))
                    $this->db->where('SP.shipment_id', $fields["shipment_id"]); 
                if (!empty($fields["address_title"]))
                    $this->db->where('UA.address_title', $fields["address_title"]); 
                if (!empty($fields["user_status"]))
                    $this->db->where_in('user_status', $fields["user_status"]);
                if (!empty($fields["shipment_type"]))
                    $this->db->where('shipment_type', $fields["shipment_type"]);
                if (!empty($fields["fulfilled_account"]))
                    $this->db->where('fulfilled_account', $fields["fulfilled_account"]);
                if (!empty($fields["from_date"]) && !empty($fields["to_date"]) && !empty($fields["order_date"]))
                {
                    if(!empty($fields["user_status"]) && $fields['order_date'] == 'status_date'){
                        $this->db->where("sslogs.recorded_on BETWEEN '".date('Y-m-d H:i:s',strtotime($fields["from_date"])). "' AND '".date('Y-m-d H:i:s',strtotime($fields["to_date"]))."'");
                        $this->db->join('shipments_status_logs sslogs','S.waybill_number=sslogs.waybill_number AND sslogs.shipment_id=S.shipment_id AND S.user_status = sslogs.px_statuscode');
                    }elseif($fields['order_date'] == 'picked')
                        $this->db->where("ssl.picked_on BETWEEN '".date('Y-m-d H:i:s',strtotime($fields["from_date"])). "' AND '".date('Y-m-d H:i:s',strtotime($fields["to_date"]))."'");
                    elseif($fields['order_date'] == 'placed')
                        $this->db->where("S.added_on BETWEEN '".date('Y-m-d H:i:s',strtotime($fields["from_date"])). "' AND '".date('Y-m-d H:i:s',strtotime($fields["to_date"]))."'");
                }
                
                $this->db->join('shipments_status SS','SS.status_id=S.user_status','left');
                $this->db->join('users U','U.user_id=S.user_id','inner');
                $this->db->join('users_address UA','UA.user_address_id=S.pick_address_id AND UA.user_id=S.user_id','inner');
                $this->db->join('users_address UA_return','UA_return.user_address_id=S.return_address_id AND UA_return.user_id=S.user_id','inner');
                //$this->db->join('shipments_products SP','SP.shipment_id=S.shipment_id AND SP.waybill_number=S.waybill_number AND SP.user_id=S.user_id','inner');
                $this->db->join('master_transitpartners_accounts MTPA','MTPA.account_id=S.fulfilled_account','left');
                $this->db->join('shipments_statuses_logs ssl','S.waybill_number=ssl.waybill_number AND ssl.shipment_id=S.shipment_id','left');
                $this->db->join('shipments_billing sb','S.shipment_id=sb.shipment_id AND sb.waybill_number=S.waybill_number AND sb.user_id=S.user_id','inner');
                $this->db->where_not_in('user_status','200,220,229', false);
                $this->db->where('S.is_mps','0');
                $this->db->group_by('S.shipment_id');
                $query = $this->db->get('shipments S');
                // return $query->result();
                $rawSubQuery = $this->db->last_query();
                return $this->db->query("SELECT  X.*, SB.billing_weight FROM($rawSubQuery) X INNER JOIN shipments_billing SB ON X.billing_id = SB.billing_id")->result();

            }
        }
        elseif($action=='bulk')
        {
            $returns=array();
            $handle=fopen($fields, 'r');
            $bulk_filter_by = [];
            $bool = true;
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)
            {
                if($bool){
                    $bool = false; continue;
                }
                $bulk_filter_by[] = $data[0];
            }

            if(count($bulk_filter_by) > 0){
                $chunks = array_chunk($bulk_filter_by,100);
                $resultArr = [];
                foreach($chunks as $data){
                if($file_type=='waybill_number'){
                    $this->db->where_in('S.waybill_number',$data);
                }elseif($file_type=='shipment_id'){
                    $this->db->where_in('S.shipment_id',$data);
                }else{
                    $this->db->where_in('S.invoice_number',$data);
                }
                #$this->db->select('username,business_name,fullname,contact,shipment_type,S.shipment_id,S.waybill_number,payment_mode,consignee_name,consignee_mobile, consignee_address1, consignee_address2, consignee_pincode, consignee_city,consignee_state,S.order_date,S.added_on,shipment_length,shipment_width,shipment_height,shipment_weight,express_type,fulfilled_by,user_status,status_title,S.cod_amount,remark_1,account_name,address_title,S.invoice_number,zone,UA.phone, UA.full_address,UA.pincode, UA.address_city,UA.address_state,ssl.ofd1_on,ssl.ofd2_on,ssl.ofd3_on,ssl.ofd_all,ssl.pod,ssl.picked_on,ssl.last_scan_on,ssl.last_scan_location,ssl.last_scan_remark,ssl.ofd_attempts,sb.billing_weight,sb.forward_charges,sb.rto_charges,sb.cod_charges,sb.fov_charges,sb.fsc_charges,sb.surcharge_1,sb.surcharge_2,sb.surcharge_3,sb.ndd_charges,sb.awb_charges,sb.charges_total,sb.gst_amount,sb.total_amount');

                $this->db->select('username,business_name,fullname,contact,shipment_type,S.shipment_id,S.waybill_number,payment_mode,consignee_name,consignee_mobile, consignee_address1, consignee_address2, consignee_pincode, consignee_city,consignee_state,S.order_date,S.added_on,shipment_length,shipment_width,shipment_height,shipment_weight,express_type,fulfilled_by,user_status,status_title,S.cod_amount,remark_1,account_name,UA.address_title,S.invoice_number,zone,UA.phone, UA.full_address,UA_return.full_address as rto_full_address,UA.pincode, UA.address_city,UA.address_state,ssl.ofd1_on,ssl.ofd2_on,ssl.ofd3_on,ssl.ofd_all,ssl.pod,ssl.picked_on,ssl.last_scan_on,ssl.last_scan_location,ssl.last_scan_remark,ssl.ofd_attempts,ssl.expected_pickup,ssl.expected_delivery,ssl.expected_dd,ssl.promised_dd,ssl.delivered_on,ssl.rtomarked_on,ssl.rto_remark,
                MAX(sb.billing_id) as billing_id,
                SUM(sb.forward_charges) AS forward_charges,
                SUM(sb.rto_charges) AS rto_charges,
                SUM(sb.cod_charges) AS cod_charges,
                SUM(sb.fov_charges) AS fov_charges,
                SUM(sb.fsc_charges) AS fsc_charges,
                SUM(sb.surcharge_1) AS surcharge_1,
                SUM(sb.surcharge_2) AS surcharge_2,
                SUM(sb.surcharge_3) AS surcharge_3,
                SUM(sb.ndd_charges) AS ndd_charges,
                SUM(sb.awb_charges) AS awb_charges,
                SUM(sb.charges_total) AS charges_total,
                SUM(sb.gst_amount) AS gst_amount,
                SUM(sb.total_amount) AS total_amount,
                (SELECT GROUP_CONCAT(DISTINCT CONCAT("Product-", product_name, ", Qty-", product_quantity, ", Price-", SP.product_value) SEPARATOR ", ") FROM shipments_products SP WHERE SP.shipment_id=S.shipment_id AND SP.user_id=S.user_id ) AS product_details',FALSE);

                // $this->db->select('GROUP_CONCAT(DISTINCT CONCAT("Product-", product_name, ", Qty-", product_quantity, ", Price-", SP.product_value) SEPARATOR ", ") AS product_details', FALSE);

                $this->db->join('shipments_status SS','SS.status_id=S.user_status','left');
                $this->db->join('users U','U.user_id=S.user_id','inner');
                $this->db->join('users_address UA','UA.user_address_id=S.pick_address_id AND UA.user_id=S.user_id','inner');
                $this->db->join('users_address UA_return','UA_return.user_address_id=S.return_address_id AND UA_return.user_id=S.user_id','inner');
                // $this->db->join('shipments_products SP','SP.shipment_id=S.shipment_id AND SP.waybill_number=S.waybill_number AND SP.user_id=S.user_id','inner');
                $this->db->join('master_transitpartners_accounts MTPA','MTPA.account_id=S.fulfilled_account','left');
                $this->db->join('shipments_statuses_logs ssl','S.waybill_number=ssl.waybill_number AND ssl.shipment_id=S.shipment_id','left');
                $this->db->join('shipments_billing sb','S.shipment_id=sb.shipment_id AND sb.waybill_number=S.waybill_number AND sb.user_id=S.user_id','inner');
                $this->db->where_not_in('user_status','200,220,229', false);
                $this->db->where('S.is_mps','0');
                $this->db->group_by('S.shipment_id');
                $query = $this->db->get('shipments S');
                // $returns[]= $query->result();
                $rawSubQuery = $this->db->last_query();
                        $result = $this->db->query("SELECT  X.*, SB.billing_weight FROM($rawSubQuery) X INNER JOIN shipments_billing SB ON X.billing_id = SB.billing_id")->result();
                        $resultArr = array_merge($resultArr,$result);
                }
                return $resultArr;
            }
            return [];
        }
        elseif($action=='mpssingle')
        {
            if(!empty($fields["from_date"]) && !empty($fields["to_date"]) && $to_date->diff($from_date)->format("%a") <= 31)
            {
                #old mps report
                #$this->db->select('username,business_name,fullname,contact,shipment_type,SP.shipment_id,SP.waybill_number,S.waybill_number as parent_id,(CASE WHEN SP.waybill_number = S.waybill_number THEN S.shipment_count ELSE 0 END) as shipment_count,payment_mode,consignee_name,consignee_mobile, consignee_address1, consignee_address2, consignee_pincode, consignee_city,consignee_state,S.order_date,S.added_on,product_length,product_width,product_height,product_weight as box_weight,product_weight,product_vol_weight,express_type,fulfilled_by,user_status,status_title,(CASE WHEN SP.waybill_number = S.waybill_number AND payment_mode="COD" THEN S.cod_amount ELSE 0 END) as cod_amount,remark_1,account_name,address_title,S.invoice_number,zone,UA.phone, UA.full_address,UA.pincode, UA.address_city,UA.address_state,ssl.ofd1_on,ssl.ofd2_on,ssl.ofd3_on,ssl.ofd_all,ssl.pod,ssl.picked_on,ssl.last_scan_on,ssl.last_scan_location,ssl.last_scan_remark,ssl.ofd_attempts,(CASE WHEN SP.waybill_number = S.waybill_number THEN sb.billing_weight ELSE 0 END) as billing_weight,sb.forward_charges,sb.rto_charges,sb.cod_charges,sb.fov_charges,sb.fsc_charges,sb.surcharge_1,sb.surcharge_2,sb.surcharge_3,sb.ndd_charges,sb.awb_charges,sb.charges_total,sb.gst_amount,sb.total_amount');

                // $this->db->select('username,business_name,fullname,contact,shipment_type,SP.shipment_id,SP.waybill_number,S.waybill_number as parent_id,(CASE WHEN SP.waybill_number = S.waybill_number THEN S.shipment_count ELSE 0 END) as shipment_count,payment_mode,consignee_name,consignee_mobile, consignee_address1, consignee_address2, consignee_pincode, consignee_city,consignee_state,S.order_date,S.added_on,product_length,product_width,product_height,product_weight as box_weight,product_weight,product_vol_weight,express_type,fulfilled_by,user_status,status_title,(CASE WHEN SP.waybill_number = S.waybill_number AND payment_mode="COD" THEN S.cod_amount ELSE 0 END) as cod_amount,remark_1,account_name,address_title,S.invoice_number,zone,UA.phone, UA.full_address,UA.pincode, UA.address_city,UA.address_state,ssl.ofd1_on,ssl.ofd2_on,ssl.ofd3_on,ssl.ofd_all,ssl.pod,ssl.picked_on,ssl.last_scan_on,ssl.last_scan_location,ssl.last_scan_remark,ssl.ofd_attempts,(CASE WHEN SP.waybill_number = S.waybill_number THEN sb.billing_weight ELSE 0 END) as billing_weight,
                // SUM(sb.forward_charges) AS forward_charges,
                // SUM(sb.rto_charges) AS rto_charges,
                // SUM(sb.cod_charges) AS cod_charges,
                // SUM(sb.fov_charges) AS fov_charges,
                // SUM(sb.fsc_charges) AS fsc_charges,
                // SUM(sb.surcharge_1) AS surcharge_1,
                // SUM(sb.surcharge_2) AS surcharge_2,
                // SUM(sb.surcharge_3) AS surcharge_3,
                // SUM(sb.ndd_charges) AS ndd_charges,
                // SUM(sb.awb_charges) AS awb_charges,
                // SUM(sb.charges_total) AS charges_total,
                // SUM(sb.gst_amount) AS gst_amount,
                // SUM(sb.total_amount) AS total_amount,
                // (SELECT GROUP_CONCAT(DISTINCT CONCAT("Product-", product_name, ", Qty-", SP.product_quantity, ", Price-", SP.product_value) SEPARATOR ", ") FROM shipments_products SP WHERE SP.shipment_id=S.shipment_id AND SP.user_id=S.user_id ) AS product_details',FALSE);

                $this->db->select('username,business_name,fullname,contact,shipment_type,S.shipment_id,
                (SELECT GROUP_CONCAT(CONCAT(waybill_number) SEPARATOR ", ") from shipments_products shp WHERE shp.shipment_id=S.shipment_id AND shp.user_id=S.user_id) AS waybill_number,
                S.waybill_number AS parent_id,S.shipment_count,payment_mode,consignee_name,consignee_mobile, consignee_address1, consignee_address2, consignee_pincode, consignee_city,consignee_state,S.order_date,S.added_on,shipment_length product_length,shipment_width AS product_width,shipment_height AS product_height,shipment_weight AS box_weight,shipment_weight AS product_weight,volumetric_weight AS product_vol_weight,express_type,fulfilled_by,user_status,status_title,S.cod_amount,remark_1,account_name,UA.address_title,S.invoice_number,zone,UA.phone, UA.full_address,UA_return.full_address as rto_full_address,UA.pincode, UA.address_city,UA.address_state,ssl.ofd1_on,ssl.ofd2_on,ssl.ofd3_on,ssl.ofd_all,ssl.pod,ssl.picked_on,ssl.last_scan_on,ssl.last_scan_location,ssl.last_scan_remark,ssl.ofd_attempts,ssl.expected_pickup,ssl.expected_delivery,ssl.expected_dd,ssl.promised_dd,ssl.delivered_on,ssl.rtomarked_on,ssl.rto_remark,
                MAX(sb.billing_id) AS billing_id,
                SUM(sb.forward_charges) AS forward_charges,
                SUM(sb.rto_charges) AS rto_charges,
                SUM(sb.cod_charges) AS cod_charges,
                SUM(sb.fov_charges) AS fov_charges,
                SUM(sb.fsc_charges) AS fsc_charges,
                SUM(sb.surcharge_1) AS surcharge_1,
                SUM(sb.surcharge_2) AS surcharge_2,
                SUM(sb.surcharge_3) AS surcharge_3,
                SUM(sb.ndd_charges) AS ndd_charges,
                SUM(sb.awb_charges) AS awb_charges,
                SUM(sb.charges_total) AS charges_total,
                SUM(sb.gst_amount) AS gst_amount,
                SUM(sb.total_amount) AS total_amount,
                (SELECT GROUP_CONCAT(DISTINCT CONCAT("Product-", product_name, ", Qty-", SP.product_quantity, ", Price-", SP.product_value,", Dimensions-", product_length," * ",product_width," * ",product_height) SEPARATOR ", ") FROM shipments_products SP WHERE SP.shipment_id=S.shipment_id AND SP.user_id=S.user_id ) AS product_details',FALSE);

                // $this->db->select('GROUP_CONCAT(DISTINCT CONCAT("Product-", product_name, ", Qty-", product_quantity, ", Price-", SP.product_value) SEPARATOR ", ") AS product_details', FALSE);
                
                if (!empty($fields["username"]))
                    $this->db->like('username', $fields["username"]);
                if (!empty($fields["waybill_number"]))
                    $this->db->like('SP.waybill_number', $fields["waybill_number"]);      
                if (!empty($fields["shipment_id"]))
                    $this->db->where('SP.shipment_id', $fields["shipment_id"]); 
                if (!empty($fields["address_title"]))
                    $this->db->where('UA.address_title', $fields["address_title"]); 
                if (!empty($fields["user_status"]))
                    $this->db->where_in('user_status', $fields["user_status"]);
                if (!empty($fields["shipment_type"]))
                    $this->db->where('shipment_type', $fields["shipment_type"]);
                if (!empty($fields["fulfilled_account"]))
                    $this->db->where('fulfilled_account', $fields["fulfilled_account"]);
                if (!empty($fields["from_date"]) && !empty($fields["to_date"]) && !empty($fields["order_date"]))
                {
                    if(!empty($fields["user_status"]) && $fields['order_date'] == 'status_date'){
                        $this->db->where("sslogs.recorded_on BETWEEN '".date('Y-m-d H:i:s',strtotime($fields["from_date"])). "' AND '".date('Y-m-d H:i:s',strtotime($fields["to_date"]))."'");
                        $this->db->join('shipments_status_logs sslogs','S.waybill_number=sslogs.waybill_number AND sslogs.shipment_id=S.shipment_id AND S.user_status = sslogs.px_statuscode');
                    }elseif($fields['order_date'] == 'picked')
                        $this->db->where("ssl.picked_on BETWEEN '".date('Y-m-d H:i:s',strtotime($fields["from_date"])). "' AND '".date('Y-m-d H:i:s',strtotime($fields["to_date"]))."'");
                    elseif($fields['order_date'] == 'placed')
                        $this->db->where("S.added_on BETWEEN '".date('Y-m-d H:i:s',strtotime($fields["from_date"])). "' AND '".date('Y-m-d H:i:s',strtotime($fields["to_date"]))."'");
                }
                
                $this->db->join('shipments_status SS','SS.status_id=S.user_status','left');
                $this->db->join('users U','U.user_id=S.user_id','inner');
                $this->db->join('users_address UA','UA.user_address_id=S.pick_address_id AND UA.user_id=S.user_id','inner');
                $this->db->join('users_address UA_return','UA_return.user_address_id=S.return_address_id AND UA_return.user_id=S.user_id','inner');
                // $this->db->join('shipments_products SP','SP.shipment_id=S.shipment_id AND SP.user_id=S.user_id','inner');
                $this->db->join('master_transitpartners_accounts MTPA','MTPA.account_id=S.fulfilled_account','left');
                $this->db->join('shipments_statuses_logs ssl','S.waybill_number=ssl.waybill_number AND ssl.shipment_id=S.shipment_id','left');
                $this->db->join('shipments_billing sb','S.shipment_id=sb.shipment_id AND sb.waybill_number=S.waybill_number AND sb.user_id=S.user_id','inner');
                $this->db->where_not_in('user_status','200,220,229', false);
                $this->db->where('S.is_mps','1');
                $this->db->group_by('S.shipment_id');
                $query = $this->db->get('shipments S');
                // return $query->result();

                $rawSubQuery = $this->db->last_query();
                return $this->db->query("SELECT  X.*, SB.billing_weight FROM($rawSubQuery) X INNER JOIN shipments_billing SB ON X.billing_id = SB.billing_id")->result();
            }
        }
    }

    public function export_all_invoices_awbs($fields)
    {
        $this->db->select('SB.*, U.username, S.zone, MTPA.account_name,S.user_status');

        if(!empty($fields["from_date"]) && !empty($fields["to_date"]))
            $this->db->where("SB.billing_date BETWEEN '".date('Y-m-d', strtotime($fields["from_date"])). "' AND '".date('Y-m-d', strtotime($fields["to_date"]))."'");
        if(!empty($fields['username'] ?? ''))
            $this->db->where("U.username",$fields['username']);
        if(!empty($fields['px_invoice_number'] ?? ''))
            $this->db->where("SB.invoice_number",$fields['px_invoice_number']);
        if(!empty($fields['billing_type'] ?? ''))
            $this->db->where("U.billing_type",$fields['billing_type']);
        if(!empty($fields['business_name'] ?? ''))
            $this->db->where("U.business_name",$fields['business_name']);
        if(!empty($fields['invoice_status'] ?? '') || ($fields['invoice_status'] ?? '')=='0'){
            $this->db->where("SI.invoice_status",$fields['invoice_status']);
            $this->db->join('shipments_invoices SI','SI.px_invoice_number=SB.invoice_number','LEFT');
        }
        $this->db->join('users U','U.user_id=SB.user_id','LEFT');
        $this->db->join('shipments S','S.waybill_number=SB.waybill_number AND S.shipment_id=SB.shipment_id', 'LEFT');
        $this->db->join('master_transitpartners_accounts MTPA','S.fulfilled_account=MTPA.account_id', 'LEFT');
        $this->db->where('SB.invoice_number !=',null);
        $query = $this->db->get('shipments_billing SB');
        return $query->result();
    }

    public function export_all_cods_awbs($fields)
    {
        $this->db->select('SB.*, U.username,MTPA.account_name,SS.status_title');

        if(!empty($fields["from_date"]) && !empty($fields["to_date"]))
            $this->db->where("SB.cod_cycle_date BETWEEN '".date('Y-m-d', strtotime($fields["from_date"])). "' AND '".date('Y-m-d', strtotime($fields["to_date"]))."'");
        if(!empty($fields['business_name'] ?? ''))
            $this->db->where("U.business_name",$fields['business_name']);
        if(!empty($fields['cod_id'] ?? ''))
            $this->db->where("SB.cod_trn",$fields['cod_id']);
        if(!empty($fields['username'] ?? ''))
            $this->db->where("U.username",$fields['username']);
        if(!empty($fields['codadjust'] ?? ''))
            $this->db->where("U.codadjust",$fields['codadjust']);
        if(!empty($fields['billing_type'] ?? ''))
            $this->db->where("U.billing_type",$fields['billing_type']);
        if(!empty($fields['cod_status'] ?? '') || ($fields['cod_status'] ?? '')=='0'){
            $this->db->where("SC.cod_status",$fields['cod_status']);
            $this->db->join('shipments_cods SC','SC.cod_id=SB.cod_trn','LEFT');
        }
        $this->db->join('users U','U.user_id=SB.user_id','LEFT');
        $this->db->join('shipments S','S.waybill_number=SB.waybill_number AND S.shipment_id=SB.shipment_id', 'LEFT');
        $this->db->join('master_transitpartners_accounts MTPA','S.fulfilled_account=MTPA.account_id', 'LEFT');
        $this->db->join('shipments_status SS','SS.status_id=S.user_status', 'LEFT');
        $this->db->where('SB.cod_trn !=','');
        $query = $this->db->get('shipments_billing SB');
        return $query->result();
    }

    public function status_logs($fields)
    {
        // _print_r($fields);
        $returns=array();
        $handle=fopen($fields, 'r');
        $cnt = 0;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)
        {
            if($cnt > 0 && $cnt <= 50 && !empty($data[0]))
            {
                // Check AWB exists
                $checkAWB= $this->db->where('waybill_number',$data[0])->get('shipments_products')->result();
                if($checkAWB)
                {
                    //Check& Get in Logs
                    $this->db->select("SSL.*, SS.status_title");
                    $this->db->where('SS.status_for', 'User');
                    $this->db->where('SSL.waybill_number',$data[0]);
                    $this->db->join('shipments_status SS','SS.status_id=SSL.px_statuscode');
                    $query = $this->db->get('shipments_status_logs SSL');
                    $result= $query->result();
                    // print_r($this->db->last_query());
                    if(!empty($result))
                        $returns[]= $query->result();
                    else{
                        $returns[]= [
                            (object)[
                            'waybill_number'=>$data[0],
                            "shipment_id"=>'Log(s) for this waybill are not available at this time. ',
                        ]];
                    }
                }
                else{
                    $returns[]= [
                        (object)[
                        'waybill_number'=>$data[0],
                        "shipment_id"=>'Waybill number does not exists in our records.',
                    ]];
                }
            }
            $cnt++;
        }
        return $returns;
    }

    public function shipments_billing_reports($fields)
    {
        $returns=array();
        $handle=fopen($fields, 'r');
        $cnt = 0;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)
        {
            if($cnt > 0 && !empty($data[0]))
            {
                $this->db->select("SB.*, username");
                $this->db->where('waybill_number',$data[0]);
                $this->db->join('users U','SB.user_id=U.user_id');
                $query = $this->db->get('shipments_billing SB');
                $result= $query->result();
                if(!empty($result)){
                    $returns[]= $query->result();
                }else{
                    $returns[]= [
                        (object)[
                        'waybill_number'=>$data[0],
                        "username"=>'Invalid Waybill number'
                    ]];
                }
            }
            $cnt++;
        }
        return $returns;
    }

    public function user_agreement_accept($fields)
    {
        // _print_r($fields,1);
        $this->db->select('U.username,UA.agreement_id,UA.accepted_on,TA.agreement_title');
        $this->db->join('tbl_agreements TA','TA.agreement_id=UA.agreement_id', 'LEFT');
        $this->db->join('users U','U.user_id=UA.user_id','LEFT');
        $this->db->where('UA.agreement_id =',$fields['id']);
        $this->db->where('TA.agreement_status !=','2');
        $query = $this->db->get('users_agreements UA');
        // _print_r($this->db->last_query(),1);
        return $query->result();
    }

    public function notification_user_download($notification_id)
    {
        if(!empty($notification_id))
            $query = $this->db->select('username')->where('notification_id',$notification_id)->join('users U','U.user_id=UN.user_id','LEFT')->get('users_notifications UN');
        
        // _print_r($this->db->last_query(),1);
        return $query->result();
    }

    public function get_chat_data($dataArr=[]){
        $type = $dataArr['type'];
        $id   = $dataArr['id'];
        $from_date   = $dataArr['from_date'];
        $to_date   = $dataArr['to_date'];
        
        if($type == 2){// User generated ticket export
            if(empty($from_date) || empty($to_date)){
                $from_date = date('Y-m-d', strtotime(' -3 day',time())) . " 00:00:00";
                $to_date   = date('Y-m-d') . " 23:59:59";
            }
            
            $this->db->select('ticket_id, 
            ut.user_id,
            u.contact,
            u.email_id,
            u.username,
            ticket_category,
            ticket_sub_category, 
            ticket_description, 
            ticket_assigned_to, 
            ticket_priority, 
            ticket_status, 
            ticket_attachment, 
            ut.created_on, 
            ut.created_by, 
            ut.updated_on, 
            ut.updated_by');
            $this->db->join('users u','u.user_id=ut.user_id','LEFT');
            $this->db->where("created_on BETWEEN '". date("Y-m-d", strtotime($from_date))." 00:00:00"  ."' and '". date("Y-m-d", strtotime($to_date))." 23:59:59". "'" );
            $query = $this->db->get('users_tickets ut');

            // echo $this->db->last_query();exit;
            return $query->result();
        }
        else if($type == 1){// Chat Export
            
            //  ticket_id, message_by, message_from, message, attachment, added_on
            $this->db->select("ticket_id,message_by,
            case when u.username is null or u.username = '' then au.admin_name else u.username end as username,
            message,attachment,utm.added_on");
            $this->db->join('users u',"u.user_id=utm.message_from and utm.message_by='user'",'LEFT');
            $this->db->join('admin_users au',"utm.message_from=au.admin_uid and utm.message_by='agent'",'LEFT');
            $this->db->where("ticket_id",$id);
            $query = $this->db->get('users_tickets_messages utm');
            return $query->result();
        }
    }
}
?>