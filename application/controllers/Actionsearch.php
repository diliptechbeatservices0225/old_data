<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Actionsearch extends CI_Controller
{
    public function search_pincodes()
    {
        $config = array();
        $config["base_url"] = base_url() . "master_pincodes";
        $config["total_rows"] = count($this->searchdata_model->search_pincode($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
        $data['pincodes'] = $this->searchdata_model->search_pincode($_POST,$config["per_page"], $page);
        $data["links"] = $this->pagination->create_links();
        $data['row_count'] = $config["total_rows"];

        $output ='';
        if(!empty($data['pincodes']))
        {
            $output .= '<div class="table-responsive" id="render_searchdata">
                <table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">Pincode</th>
                            <th class="text-center">City</th>
                            <th class="text-center">State</th>
                            <th class="text-center" style="width: 5%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <h5 style="font-weight: 400;">Showing:<b> '.count($data['pincodes']).' of '.$data['row_count'].' records</b></h5>';

                        foreach ($data['pincodes'] as $pin)
                        {
                            $output .='<tr>
                                <td class="text-center">'. $pin->pincode.'</td>
                                <td class="text-center">'. $pin->pin_city.'</td>
                                <td class="text-center">'. $pin->pin_state.'</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="#modal-add-edit" data-toggle="modal" title="Edit" class="btn btn-xs btn-default" data-id="'. $pin->pincode_id.'"><i class="fa fa-pencil"></i></a>
                                    </div>
                                </td>
                            </tr>';
                        }

            $output .='</tbody></table>
                        <div class="text-right">'. $data['links'].'</div>
            </div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function search_pinservices()
    {
        $config = array();
        $config["base_url"] = base_url() . "master_pinservices";
        $config["total_rows"] = count($this->searchdata_model->search_pinservices($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

        $data['pincodeservices'] = $this->searchdata_model->search_pinservices($_POST,$config["per_page"], $page);
        $data["links"] = $this->pagination->create_links();
        $data['row_count'] = $config["total_rows"];

        $output ='';
        if(!empty($data['pincodeservices']))
        {
            $output .= '<div class="table-responsive" id="render_searchdata">
                <table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">Pincode</th>
                            <th class="text-center">Pickup</th>
                            <th class="text-center">Reverse</th>
                            <th class="text-center">Prepaid</th>
                            <th class="text-center">COD</th>
                            <th class="text-center">DG</th>
                            <th class="text-center">NDD</th>
                            <th class="text-center">Added On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <h5 style="font-weight: 400;">Showing:<b> '.count($data['pincodeservices']).' of '.$data['row_count'].' records</b></h5>';

                        foreach ($data['pincodeservices'] as $pinservice)
                        {
                            $output .='<tr>
                                <td class="text-center">'. $pinservice->pincode.'</td>
                                <td class="text-center">'. $pinservice->pickup.'</td>
                                <td class="text-center">'. $pinservice->reverse.'</td>
                                <td class="text-center">'. $pinservice->prepaid.'</td>
                                <td class="text-center">'. $pinservice->cod.'</td>
                                <td class="text-center">'. $pinservice->dangerous_goods.'</td>
                                <td class="text-center">'. $pinservice->ndd.'</td>
                                <td class="text-center">'. $pinservice->added_on.'</td>
                            </tr>';
                        }
            $output .='</tbody></table>
                        <div class="text-right">'. $data['links'].'</div>
            </div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function search_zones()
    {
        $config = array();
        $config["base_url"] = base_url() . "master_zones";
        $config["total_rows"] = count($this->searchdata_model->search_zone($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
        $data['zones'] = $this->searchdata_model->search_zone($_POST,$config["per_page"], $page);
        $data["pages"] = $this->pagination->create_links();
        $data['row_count'] = $config["total_rows"];

        $output ='';
        if(!empty($data['zones']))
        {
            $output .= '<div class="table-responsive" id="render_searchdata">
                <table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">Source City</th>
                            <th class="text-center">Destination Pin</th>
                            <th class="text-center">Zone</th>
                            <th class="text-center" style="width: 5%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <h5 style="font-weight: 400;">Showing:<b> '.count($data['zones']).' of '.$data['row_count'].' records</b></h5>';

                        foreach ($data['zones'] as $zone)
                        {
                            $output .='<tr>
                                <td class="text-center">'. $zone->source_city.'</td>
                                <td class="text-center">'. $zone->destination_pin.'</td>
                                <td class="text-center">'. $zone->zone.'</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="javascript:void(0)" data-toggle="tooltip" title="Edit" class="btn btn-xs btn-default"   onclick="getedit_data('.$zone->zone_id.')"><i class="fa fa-pencil"></i></a>
                                    </div>
                                </td>
                            </tr>';
                        }

            $output .='</tbody></table>
                        <div class="text-right">'. $data['pages'].'</div>
            </div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function b2b_search_zones()
    {
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $resultCount = $this->searchdata_model->b2b_search_zone($_POST,true);
        $config = array();
        $config["base_url"] = base_url() . "b2b_master_zones";
        $config["total_rows"] = ($resultCount[0]->count ?? "");
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);

        
        
        $data['zones'] = $this->searchdata_model->b2b_search_zone($_POST,false,$config["per_page"], $page);
        $data["pages"] = $this->pagination->create_links();
        $data['row_count'] = $config["total_rows"];

        $output ='';
        if(!empty($data['zones']))
        {
            $output .= '<div class="table-responsive" id="render_searchdata">
                <table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">Source City</th>
                            <th class="text-center">Pincode</th>
                            <th class="text-center">Destination Zone</th>
                            <th class="text-center">Source Zone</th>
                            
                            <th class="text-center" style="width: 5%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <h5 style="font-weight: 400;">Showing:<b> '. 
                        ( ($page/ $config["per_page"] ?? 100) == 0? 1 :  ((($page/ $config["per_page"] ?? 100)) * $config["per_page"] + 1 ))  . "-" .  (((($page/ $config["per_page"] ?? 100)) * 100)) + count($data['zones']) . ' of '. $data['row_count'].' records</b></h5>';

                        foreach ($data['zones'] as $zone)
                        {
                            $output .='<tr>
                                <td class="text-center">'. $zone->source_city.'</td>
                                <td class="text-center">'. $zone->destination_pin.'</td>
                                <td class="text-center">'. $zone->dst_zone.'</td>
                                <td class="text-center">'. $zone->src_zone.'</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="javascript:void(0)" data-toggle="tooltip" title="Edit" class="btn btn-xs btn-default"   onclick="getedit_data('.$zone->b2b_zone_id.')"><i class="fa fa-pencil"></i></a>
                                    </div>
                                </td>
                            </tr>';
                        }

            $output .='</tbody></table>
                        <div class="text-right">'. $data['pages'].'</div>
            </div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function oda_pincodes()
    {
        $config = array();
        $config["base_url"] = base_url() . "oda_pincodes";
        $config["total_rows"] = count($this->searchdata_model->oda_pincodes($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
        $data['oda_pincodes'] = $this->searchdata_model->oda_pincodes($_POST,$config["per_page"], $page);

        $data["pages"] = $this->pagination->create_links();
        $data['row_count'] = $config["total_rows"];

        $output ='';
        if(!empty($data['oda_pincodes']))
        {
            $output .= '<div class="table-responsive" id="render_searchdata">
                <table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">Account</th>
                            <th class="text-center">ODA Pincodes</th>
                            <th class="text-center">ODA Charges</th>
                        </tr>
                    </thead>
                    <tbody>
                        <h5 style="font-weight: 400;">Showing:<b> '. ($page + 1) . "-" . ($page + count($data['oda_pincodes'])) .' of '.$data['row_count'].' records</b></h5>';
                        foreach ($data['oda_pincodes'] as $val)
                        {
                            $output .='<tr>
                                <td class="text-center">'. $val->account_name . '</td>
                                <td class="text-center">'. $val->oda_pincode . '</td>
                                <td class="text-center">'. $val->oda_charges . '</td>
                            </tr>';
                        }

            $output .='</tbody></table>
                        <div class="text-right">'. $data['pages'].'</div>
            </div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function search_users()
    {
        $config = array();
        $config["base_url"] = base_url() . "users";
        $config["total_rows"] = count($this->searchdata_model->search_user($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
        $data['users'] = $this->searchdata_model->search_user($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        $data['row_count'] = $config["total_rows"];

        $output ='';
        if(!empty($data['users']))
        {
            $output .= '<div class="table-responsive" id="render_searchdata">
                <table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">Customer Details</th>
                            <th class="text-center">Register Details</th>
                            <th class="text-center">KYC</th>
                            <th class="text-center">Billing Type/State</th>
                            <th class="text-center">Account Status</th>
                        </tr>
                    </thead>
                    <tbody>';

                        foreach ($data['users'] as $user)
                        {
                            $output .='<tr>
                                <td class="text-center">'.$user->fullname.'<br><a href="modifyuser?uid='.base64_encode($user->user_id).'" target="_blank"><b>'.$user->username.'</b></a><br/>'.$user->business_name.'</td>
                                <td class="text-center">'.$user->added_by.'<br/>'.date('d-m-Y H:i:s', strtotime($user->added_on)).'</td>
                                <td class="text-center">';
                                if($user->kyc_status=='0')
                                    $output .='<span class="label label-warning">Pending</span></br>';
                                else
                                    $output .='<span class="label label-success">Approved</span></br>';
                            $output .='</td>
                                <td class="text-center">';
                                if($user->billing_type=='prepaid')
                                    $output .='<span class="label label-warning">'.ucwords($user->billing_type).'</span></br>'.$user->billing_state;
                                else
                                    $output .='<span class="label label-info">'.ucwords($user->billing_type).'</span></br>'.$user->billing_state;
                            $output .='</td>
                                <td class="text-center">';
                                if($user->account_status=='1')
                                    $output .='<span class="label label-success">Active</span>';
                                else if($user->account_status=='2')
                                    $output .='<span class="label label-warning">Inactive</span>';
                                $output .='</td>';
                        }

                        // foreach ($data['users'] as $user)
                        // {
                        //     $output .='<tr>
                        //         <td class="text-center">'.$user->username.'<br/>'.$user->fullname.'</td>
                        //         <td class="text-center">'.$user->business_name.'<br/>'.$user->business_type.'</td>
                        //         <td class="text-center">'.$user->contact.'<br/>'.$user->alt_contact.'</td>
                        //         <td class="text-center">';
                        //             if($user->billing_type=='prepaid')
                        //                 $output .='<span class="label label-warning">'.ucwords($user->billing_type).'</span>';
                        //             else
                        //                 $output .='<span class="label label-info">'.ucwords($user->billing_type).'</span>';
                        //         $output .='</td>
                        //         <td class="text-center">'.$user->billing_state.'</td>
                        //         <td class="text-center">'.$user->added_on.'</td>
                        //         <td class="text-center">';
                        //             if($user->account_status==1)
                        //             {
                        //                 $output .='<a href="javascript:void(0);" onclick="changestatus('.$user->user_id.','.$user->account_status.')" class="label label-success">Active</a>';
                        //             }
                        //             else if($user->account_status==2)
                        //             {
                        //                $output .='<a href="javascript:void(0);" onclick="changestatus('.$user->user_id.','.$user->account_status.')" class="label label-danger">Blocked</a>';
                        //             }
                        //         $output .='</td>  

                        //         <td class="text-center">
                        //             <div class="btn-group-vertical btn-group-xs">
                        //                 <a href="users_ratechart?uid='.base64_encode($user->user_id).'" target="_blank" style="margin-top: 10px;" class="btn btn-xs btn-success"><i class="fa fa-money"></i> Manage Ratechart</a>

                        //                 <a href="users_courierpriority?uid='.base64_encode($user->user_id).'" target="_blank" class="btn btn-xs btn-info" style="margin-top: 5px;"><i class="gi gi-cargo"></i> Set Courier Priority</a>

                        //                 <a href="users_weightslab?uid='.base64_encode($user->user_id).'" target="_blank" class="btn btn-xs btn-warning" style="margin-top: 5px;"><i class="fa fa-balance-scale"></i> Add Weight Slabs</a>

                        //                 <a href="modifyuser?uid='.base64_encode($user->user_id).'" target="_blank" class="btn btn-xs btn-default" style="margin-top: 5px;"><i class="fa fa-pencil"></i> Modify User</a>';
                                        
                        //                 if($user->billing_type=='postpaid')
                        //                 {
                        //                     $output .='<a href="javascript:void(0);" onclick="rectify_balance('.$user->user_id.')" class="btn btn-xs btn-success" style="margin-top: 5px;"><i class="fa fa-inr"></i> Rectify Balance</a>
                                            
                        //                     <a href="javascript:void(0);" onclick="changebilling_type('.$user->user_id.','."'prepaid'".')" class="btn btn-xs btn-danger" style="margin-top: 5px; margin-bottom:10px;"><i class="fa fa-exchange"></i> Convert to Prepaid</a>';
                        //                 }
                        //                 else if($user->billing_type=='prepaid')
                        //                 {
                        //                     $output .='<a href="javascript:void(0);" onclick="changebilling_type('.$user->user_id.','."'postpaid'".')" class="btn btn-xs btn-danger" style="margin-top: 5px; margin-bottom:10px;"><i class="fa fa-exchange"></i> Covert to Postpaid</a>';
                        //                 }
                        //             $output .='</div>
                        //         </td>
                        //     </tr>';
                        // }

            $output .='</tbody></table>
            </div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function search_invoice()
    {
        $config = array();
        $config["base_url"] = base_url() . "view_invoice";
        $config["total_rows"] = count($this->searchdata_model->search_invoice($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
        $data['invoices'] = $this->searchdata_model->search_invoice($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        $data['row_count'] = $config["total_rows"];
        $output ='';
        if(!empty($data['invoices']))
        {
            $output .= '<table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">Invoice</th>
                            <th class="text-center">Date</th>
                            <th class="text-center">Business/Billing/GSTIN</th>
                            <th class="text-center">Counts</th>
                            <th class="text-center">Invoice Amt</th>
                            <th class="text-center">GST</th>
                            <th class="text-center">Total Amt</th>
                            <th class="text-center">Settlements</th>
                            <th class="text-center">Credit Period</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Modified</th>
                            <th class="text-center" style="width: 10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <h5><b>Total Record(s): <span class="text-danger">'.$config["total_rows"].'</span> | Invoice Amt.: <span class="text-success" id="invoice_sum">fff</span> | GST: <span class="text-success" id="invoice_gst_sum">fff</span> | Total Amt: <span class="text-success" id="total_invoice_sum">fff</span></b></h5>';

                        foreach ($data['invoices'] as $invdata)
                        {
                            $gst = $invdata->kyc_gst_reg == "yes"?$invdata->kyc_doc_number:"URP";
                            $output .='<tr>
                                <td class="text-center">
                                    <a href="invoice?invoice='.base64_encode($invdata->px_invoice_number).'"><u><b>'.$invdata->px_invoice_number.'</b></u></a>
                                </td>
                                <td class="text-center">'.date('d-m-Y', strtotime($invdata->invoice_date)).'</td>
                                <td class="text-center">'.$invdata->business_name.'<br/>('.ucwords($invdata->billing_type).')<br>'.$gst.'<br/>'.$invdata->username.'</td>
                                <td class="text-center">
                                    <a href="'.base_url('Actionexport/download_invoice_awbs').'?inv='.$invdata->px_invoice_number.'"><u><b>'.$invdata->shipments_count.'</b></u></a>
                                </td>
                                <td class="text-center">'.$invdata->invoice_amount.'</td>
                                <td class="text-center">'.$invdata->gst_amount.'</td>
                                <td class="text-center">'.$invdata->total_amount.'</td>
                                <td class="text-center">Paid:'.$invdata->paid_amount.'<br/>Due:'.$invdata->due_amount.'</td>
                                <td class="text-center">'.$invdata->credit_period.'<br/>days</td>
                                <td class="text-center">';
                                    if($invdata->invoice_status=="1")
                                        $output .='<span class="label label-success">Paid</span>';
                                    else if($invdata->invoice_status=="0")
                                        $output .='<span class="label label-danger">Due</span>';
                                    else if($invdata->invoice_status=="2")
                                        $output .='<span class="label label-warning">Pending</span>';
                                $output .='</td>
                                <td class="text-center">'.$invdata->updated_on.'</td>
                                <td class="text-center">
                                    <div class="btn-group">';
                                        if($invdata->invoice_status=="0" && $invdata->billing_type=="postpaid")
                                        {
                                            $output .='<a href="add_payment?inv='.base64_encode($invdata->px_invoice_number).'" target="_blank" title="Add Payment" class="btn btn-xs btn-success"><i class="fa fa-money"></i></a>';
                                        }

                                        $output .='<a href="invoice?invoice='.base64_encode($invdata->px_invoice_number).'" target="_blank" title="View Invoice" class="btn btn-xs btn-info" style="margin-left: 5px;"><i class="fa fa-file-pdf-o"></i></a>

                                        <a href="'.base_url('Actionexport/download_invoice_awbs').'?inv='.$invdata->px_invoice_number.'" title="Download AWBs" class="btn btn-xs btn-default" style="margin-left: 5px;"><i class="fa fa-download"></i></a>
                                    </div>
                                </td>
                            </tr>';
                        }
            $output .='</tbody></table>
                        <div class="text-right">'. $data['paginate'].'</div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function search_invoicepayments()
    {
        $config = array();
        $config["base_url"] = base_url() . "add_payment";
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
        $data['payments'] = $this->searchdata_model->search_invoicepayments($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        $output ='';
        if(!empty($data['payments']))
        {
            $output .= '<table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">Paid On</th>
                            <th class="text-center">Paid Amount</th>
                            <th class="text-center">Payment Mode</th>
                            <th class="text-center">Transaction #/Id</th>
                            <th class="text-center">Remark</th>
                            <th class="text-center">Added By</th>
                            <th class="text-center">Added On</th>
                        </tr>
                    </thead>
                    <tbody>';
                        foreach ($data['payments'] as $paydata)
                        {
                            $output .='<tr>
                                <td class="text-center">'.date('d-m-Y', strtotime($paydata->payment_date)).'</td>
                                <td class="text-center">'.$paydata->payment_amount.'</td>
                                <td class="text-center">'.$paydata->payment_mode.'</td>
                                <td class="text-center">'.$paydata->transaction_id.'</td>
                                <td class="text-center">'.$paydata->payment_remark.'</td>
                                <td class="text-center">'.$paydata->added_by.'</td>
                                <td class="text-center">'.$paydata->added_on.'</td>
                            </tr>';
                        }
            $output .='</tbody></table>
                        <div class="text-right">'. $data['paginate'].'</div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No payments added for selected invoice number.</b></h5>';

        echo $output;
    }

    public function search_cods()
    {
        $config = array();
        $config["base_url"] = base_url() . "view_cods";
        $config["total_rows"] = count($this->searchdata_model->search_cods($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
        $data['cods'] = $this->searchdata_model->search_cods($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        $data['row_count'] = $config["total_rows"];

        $output ='';
        if(!empty($data['cods']))
        {
            $output .= '<table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">COD #</th>
                            <th class="text-center">COD_Date</th>
                            <th class="text-center">Profile Details</th>
                            <th class="text-center">Amount</th>
                            <th class="text-center">Total Remitted</th>
                            <th class="text-center">Total Adjusted</th>
                            <th class="text-center">Account Details</th>
                            <th class="text-center">Adjust COD</th>
                            <th class="text-center">Credit Period</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <div class="block-options pull-right">
                            <a href="#modal-bulk" data-toggle="modal" title="Bulk COD" class="btn btn-sm btn-success" style="margin-top: -8px;"><i class="fa fa-file-excel-o"></i> Bulk Remit COD</a>
                        </div>
                        <h5><b>Total Record(s): <span class="text-danger">'.$config["total_rows"].'</span> | Total Amount: <span class="text-success" id="cods_sum">fff</span> INR</b></h5>';
                        foreach ($data['cods'] as $codData)
                        {
                            $output .='<tr>
                                <td class="text-center"><b>'.$codData->cod_id.'</b></td>
                                <td class="text-center">'.date('d-m-Y', strtotime($codData->cod_cycle_date)).'</td>
                                <td class="text-center">'.$codData->email_id.'<br/>'.$codData->business_name.'<br/>('.ucwords($codData->billing_type).')</td>
                                <td class="text-center">'.$codData->cod_amount.'</td>';
                                if(!empty($codData->total_remitted) && $codData->total_remitted != '0')
                                    $output .='<td class="text-center"><b><a tabindex="0" data-trigger="focus" class="enable-popover" href="javascript:void(0)" data-type="remitted" cid="'.$codData->cod_id.'" uid="'.$codData->user_id.'" title="Remitted Details">'.$codData->total_remitted.' <i class="fa fa-info-circle"></i></b></a></td>';
                                else 
                                    $output .='<td class="text-center">'.$codData->total_remitted.'</td>';
                                if(!empty($codData->total_adjusted) && $codData->total_adjusted != '0')
                                    $output .='<td class="text-center"><b><a tabindex="0" data-trigger="focus" class="enable-popover" href="javascript:void(0)"  data-type="adjusted" cid="'.$codData->cod_id.'" uid="'.$codData->user_id.'" title="Adjusted Details">'.$codData->total_adjusted.' <i class="fa fa-info-circle"></i></b></a></td>';
                                else
                                    $output .='<td class="text-center">'.$codData->total_adjusted.'</td>';
                                
                                $output .='<td class="text-center">Beneficary:'.$codData->beneficiary_name.'<br/>A/C #:'.$codData->account_number.'<br/>IFSC: '.$codData->ifsc_code.'<br/>Bank:'.$codData->bank_name.'</td>
                                <td class="text-center">'. ucwords($codData->codadjust).'</td>
                                <td class="text-center">'.$codData->credit_period.'<br/>days</td>
                                <td class="text-center">';
                                    if($codData->cod_status=="0")
                                        $output .='<span class="label label-default">Generated</span>';
                                    else if($codData->cod_status=="1")
                                        $output .='<span class="label label-success">Remitted</span>';
                                    else if($codData->cod_status=="2")
                                        $output .='<span class="label label-warning">Adjusted</span>';
                                    else if($codData->cod_status=="3")
                                        $output .='<span class="label label-info">Accruing</span>';
                                    else if($codData->cod_status=="4")
                                        $output .='<span class="label label-success">Remitted<br/>Adjusted</span>';
                                $output .='</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                       <a href="'.base_url('Actionexport/download_cod_awbs').'?cod_id='.$codData->cod_id.'" title="Download AWBs" class="btn btn-xs btn-info" style="margin-left: 5px;"><i class="fa fa-download"></i></a>
                                    </div>';
                                if($codData->cod_status!="3" && ($codData->total_remitted + $codData->total_adjusted) < $codData->cod_amount)
                                    $output .='<div class="btn-group">
                                        <a onclick="getcod_data('.$codData->cod_id.','.$codData->user_id.')" href="#modal-remit" data-toggle="modal" title="Remit COD" class="btn btn-xs btn-success" style="margin-left: 5px;"><i class="fa fa-money"></i></a>
                                    </div>';
                                $output .= '</td>
                            </tr>';
                        }
            $output .='</tbody></table>
                        <div class="text-right">'. $data['paginate'].'</div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function search_shipments()
    {
        $config = array();
        $config["base_url"] = base_url() . "reports/shipments";
        $config["total_rows"] = count($this->searchdata_model->search_shipments($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['data'] = $this->searchdata_model->search_shipments($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        $output ='';
        if(!empty($data['data']))
        {
            $output .= '<table id="datatable-search" class="table table-vcenter table-condensed table-bordered dt-responsive">
                    <thead>
                        <tr>
                            <th class="text-center">Username</th>
                            <th class="text-center">UserDetails</th>
                            <th class="text-center">Type</th>
                            <th class="text-center">OrderId</th>
                            <th class="text-center">AWB #</th>
                            <th class="text-center">Mode/Express</th>
                            <th class="text-center">COD Amount</th>
                            <th class="text-center">OrderDate</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">FulfilledBy</th>
                            <th class="text-center">Remark</th>
                        </tr>
                    </thead>
                    <tbody>
                        <h5><b>Total '.$config["total_rows"].' Records</b></h5>';
                        foreach ($data['data'] as $records)
                        {
                            $output .='<tr>
                                <td class="text-center">'.$records->username.'</td>
                                <td class="text-center">'.$records->fullname."<br/>".$records->business_name.'</td>
                                <td class="text-center">'.ucwords($records->shipment_type).'</td>
                                <td class="text-center">'.$records->shipment_id.'</td>
                                <td class="text-center"> <b><u><a title="View Tracking" href="https://intargos.com/tracking?waybill_no='.$records->waybill_number.'" target="_blank">'.$records->waybill_number.'</u></b></a></td>
                                <td class="text-center">'.$records->payment_mode."<br/>".ucwords($records->express_type).'</td>
                                <td class="text-center">'.$records->cod_amount.'</td>
                                <td class="text-center">'.date('d-m-Y',strtotime($records->order_date)).'</td>
                                <td class="text-center">'.$records->status_title.'</td>
                                <td class="text-center">'.$records->account_name.'</td>
                                <td class="text-center">'.$records->remark_1.'</td>
                            </tr>';
                        }
            $output .='</tbody></table>
                        <div class="text-right">'. $data['paginate'].'</div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function search_failedshipments()
    {
        $config = array();
        $config["base_url"] = base_url() . "reports/failedshipments";
        $config["total_rows"] = count($this->searchdata_model->search_failedshipments($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['data'] = $this->searchdata_model->search_failedshipments($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        
        $output ='';
        if(!empty($data['data']))
        {
            $output .= '<table id="datatable-search" class="table table-vcenter table-condensed table-bordered dt-responsive">
                    <thead>
                        <tr>
                            <th class="text-center">Username</th>
                            <th class="text-center">Type</th>
                            <th class="text-center">OrderId</th>
                            <th class="text-center">Mode/Express</th>
                            <th class="text-center">OrderDate</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Delivery Details</th>
                            <th class="text-center">Remark</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <h5><b>Total '.$config["total_rows"].' Records</b></h5>';
                        foreach ($data['data'] as $records)
                        {
                            $output .='<tr>
                                <td class="text-center">'.$records->username.'</td>
                                <td class="text-center">'.ucwords($records->shipment_type).'</td>
                                <td class="text-center">'.$records->shipment_id.'</td>
                                <td class="text-center">'.$records->payment_mode."<br/>".ucwords($records->express_type).'</td>
                                <td class="text-center">'.date('d-m-Y',strtotime($records->order_date)).'</td>
                                <td class="text-center">'.$records->status_title.'</td>
                                <td class="text-center">'.$records->consignee_address2."<br/>".$records->consignee_city.",".$records->consignee_state."-".$records->consignee_pincode.'</td>
                                <td class="text-center">'.$records->remark_1.'</td>
                                <td class="text-center">';
                                    if($records->user_status == 229)
                                        $output .='<button title="Re-Order" class="btn btn-sm btn-success enable-tooltip" onclick="reorder('.$records->shipment_id.')"><i class="fa fa-undo"></i> Re-Order</button>';'
                                </td>
                            </tr>';
                        }
            $output .='</tbody></table>
                        <div class="text-right">'. $data['paginate'].'</div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function search_viewbalance()
    {
        $config = array();
        $config["base_url"] = base_url() . "reports/viewbalance";
        $config["total_rows"] = count($this->searchdata_model->search_viewbalance($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['data'] = $this->searchdata_model->search_viewbalance($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        
        $output ='';
        if(!empty($data['data']))
        {
            $output .= '<table id="datatable-search" class="table table-vcenter table-condensed table-bordered dt-responsive">
                    <thead>
                        <tr>
                            <th class="text-center">Customer Details</th>
                            <th class="text-center">Main Balance</th>
                            <th class="text-center">Promo Balance</th>
                            <th class="text-center">Total Wallet Balance</th>
                            <th class="text-center">Last Updated On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <h5><b>Total '.$config["total_rows"].' Records</b></h5>';
                        foreach ($data['data'] as $records)
                        {
                            $output .='<tr>
                                <td class="text-center">'.$records->username."<br/>".$records->business_name.'<br/>'.$records->fullname.'</td>
                                <td class="text-center">'.$records->main_balance.'</td>
                                <td class="text-center">'.$records->promo_balance.'</td>
                                <td class="text-center">'.$records->total_balance.'</td>
                                <td class="text-center">'.$records->updated_on.'</td>
                            </tr>';
                        }
            $output .='</tbody></table>
                        <div class="text-right">'. $data['paginate'].'</div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function search_allpayments()
    {
        $config = array();
        $config["base_url"] = base_url() . "reports/allpayments";
        $config["total_rows"] = count($this->searchdata_model->search_allpayments($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['data'] = $this->searchdata_model->search_allpayments($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        
        $output ='';
        if(!empty($data['data']))
        {
            $output .= '<table id="datatable-search" class="table table-vcenter table-condensed table-bordered dt-responsive">
                    <thead>
                        <tr>
                            <th class="text-center">Seller Details</th>
                            <th class="text-center">Billing</th>
                            <th class="text-center">Amount</th>
                            <th class="text-center">Txn Detail</th>
                            <th class="text-center">Transaction Ref. #</th>
                            <th class="text-center">Payment Id</th>
                            <th class="text-center">Transaction On</th>
                            <th class="text-center">Txn By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <h5><b>Total '.$config["total_rows"].' Records,</b> <b>with Amount: <span class="text-success" id="allpayments_amt_sum">Amt</span> INR</b></h5>';
                        foreach ($data['data'] as $records)
                        {
                            $output .='<tr>
                                <td class="text-center">'.$records->username."<br/>".$records->business_name.'</td>
                                <td class="text-center">'.ucwords($records->billing_type).'</td>
                                <td class="text-center">'.$records->transaction_amount.'</td>
                                <td class="text-center">'.$records->txn_rmk.'<br>'.$records->remark.'</td>
                                <td class="text-center">'.$records->transaction_reference_id.'</td>
                                <td class="text-center">'.$records->razorpay_payment_id.'</td>
                                <td class="text-center">'.$records->transaction_on.'</td>
                                <td class="text-center">'.$records->added_by.'</td>
                            </tr>';
                        }
            $output .='</tbody></table>
                        <div class="text-right">'. $data['paginate'].'</div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function search_alltransactions()
    {
        $config = array();
        $config["base_url"] = base_url() . "reports/alltransactions";
        $config["total_rows"] = count($this->searchdata_model->search_alltransactions($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['data'] = $this->searchdata_model->search_alltransactions($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        
        $output ='';
        if(!empty($data['data']))
        {
            $output .= '<table id="datatable-search" class="table table-vcenter table-condensed table-bordered dt-responsive">
                    <thead>
                        <tr>
                            <th class="text-center">CustomerDetails</th>
                            <th class="text-center">OrderDetails</th>
                            <th class="text-center">Amount</th>
                            <th class="text-center">Txn Detail</th>
                            <th class="text-center">Transaction Ref. #</th>
                            <th class="text-center">Action</th>
                            <th class="text-center">Transaction On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <h5><b>Total Count: <span class="text-danger">'.$config["total_rows"].' Record(s)</span> |
                        Total Amount: <span class="text-success" id="amt_sum">fff</span> INR</b></h5>';
                        foreach ($data['data'] as $records)
                        {
                            $output .='<tr>
                                <td class="text-center">'.$records->username."<br/>".$records->business_name.'</td>
                                <td class="text-center">'.$records->shipment_id."<br/>".$records->waybill_number.'</td>
                                <td class="text-center">'.$records->transaction_amount.'</td>
                                <td class="text-center">'.$records->txn_rmk.'<br>'.$records->remark.'</td>
                                <td class="text-center">'.$records->transaction_reference_id.'</td>
                                <td class="text-center">'.ucwords($records->action_type).'</td>
                                <td class="text-center">'.$records->transaction_on.'</td>
                            </tr>';
                        }
            $output .='</tbody></table>
                        <div class="text-right">'. $data['paginate'].'</div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function search_userledger()
    {
        $config = array();
        $config["base_url"] = base_url() . "reports/userledger";
        $config["total_rows"] = count($this->searchdata_model->search_userledger($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['data'] = $this->searchdata_model->search_userledger($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        
        $output ='';
        if(!empty($data['data']))
        {
            $output .= '<table id="datatable-search" class="table table-vcenter table-condensed table-bordered dt-responsive">
                    <thead>
                        <tr>
                            <th class="text-center">Transaction On</th>
                            <th class="text-center">Reference #</th>
                            <th class="text-center">Order #</th>
                            <th class="text-center">Waybill #</th>
                            <th class="text-center">Particulars</th>
                            <th class="text-center">Amount</th>
                            <th class="text-center">Opening Balance</th>
                            <th class="text-center">Closing Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <h5><b>Total Count: <span class="text-danger">'.$config["total_rows"].' Record(s)</b></h5>';
                        foreach ($data['data'] as $records)
                        {
                            $output .='<tr>
                                <td class="text-center">'. date('d-m-Y H:i:s',strtotime($records->transaction_on)).'</td>
                                <td class="text-center">'.$records->transaction_reference_id.'</td>
                                <td class="text-center">'.$records->shipment_id.'</td>
                                <td class="text-center">'.$records->waybill_number.'</td>
                                <td class="text-center">'.$records->txn_rmk.'<br>'.$records->remark.'</td>
                                <td class="text-center"><b>'.$records->transaction_amount.'</b></td>
                                <td class="text-center">'.$records->opening_balance.'</td>
                                <td class="text-center">'.$records->closing_balance.'</td>
                            </tr>';
                        }
            $output .='</tbody></table>
                        <div class="text-right">'. $data['paginate'].'</div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function address_user()
    {
        $config = array();
        $config["base_url"] = base_url() . "user_addresses";
        $config["total_rows"] = count($this->searchdata_model->address_user($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['data'] = $this->searchdata_model->address_user($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        $output ='';
        if(!empty($data['data']))
        {
            $output .= '<table id="datatable-search" class="table table-vcenter table-condensed table-bordered dt-responsive">
                    <thead>
                        <tr>
                            <th class="text-center">AddressId</th>
                            <th class="text-center">Username/Business Name</th>
                            <th class="text-center">Title</th>
                            <th class="text-center">Adressee/Full Address</th>
                            <th class="text-center">Pin</th>
                            <th class="text-center">City/State</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">API Response</th>';
                            if(strtoupper($this->session->userdata('user_session')['role_name']) == 'SUPERADMIN' || $this->permissions_model->check_permission('register_addresses'))
                                $output .= '<th class="text-center">Register</th>';
                        $output .= '</tr>
                    </thead>
                    <tbody>
                        <h5><b>Total '.$config["total_rows"].' Records</b></h5>';
                        foreach ($data['data'] as $address)
                        {
                            $output .='<tr>
                                <td class="text-center userAdd">'.$address->user_address_id.'</td>
                                <td class="text-center">'.$address->username.'<br/>'.$address->business_name.'</td>
                                <td class="text-center">'.$address->address_title.'</td>
                                <td class="text-center">'.$address->addressee.'<br/>'.$address->full_address.'</td>
                                <td class="text-center">'.$address->pincode.'</td>
                                <td class="text-center">'.$address->address_city."<br/>".$address->address_state.'</td>
                                <td class="text-center">';
                                if($address->address_status==0)
                                {
                                    $output .='<a href="javascript:void(0);" class="label label-danger">Inactive</a>';
                                }
                                else if($address->address_status==1)
                                {
                                    $output .='<a href="javascript:void(0);" class="label label-success">Active</a>';
                                }
                            $output.='</td>
                                <td class="text-center">
                                    <a href="#ModalviewResponse" class="" data-toggle="modal" data-target="#ModalviewResponse" onclick="viewAPIResponse('.$address->user_address_id.')">View</a>
                                </td>';
                                if(strtoupper($this->session->userdata('user_session')['role_name']) == 'SUPERADMIN' || $this->permissions_model->check_permission('register_addresses'))
                                    $output.='<td class="text-center">
                                        <a href="'.($address->address_status == '1' ?'#modal-register':'').'" data-toggle="modal" title="Register Warehouse" data-original-title="Register Warehouse" class="btn btn-warning btn-xs" onclick="viewAddress('.$address->user_address_id.')"'.($address->address_status == '0' ?'disabled':'').' ><i class="fa fa-check"></i> Register</a>
                                    </td>';
                            $output.='</tr>';
                        }
            $output .='</tbody></table>
                        <div class="text-right">'. $data['paginate'].'</div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

     //user's seller
     public function search_users_seller()
     {
         $config = array();
         $config["base_url"] = base_url() . "sellers";
         $config["total_rows"] = count($this->searchdata_model->search_user_seller($_POST));
         $config["per_page"] = 100;
 
         $config["full_tag_open"] = '<ul class="pagination">';
         $config["full_tag_close"] = '</ul>';
 
         $config["next_tag_open"] = '<li>';
         $config["next_tag_close"] = '</li>';
         $config["prev_tag_open"] = '<li>';
         $config["prev_tag_close"] = '</li>';
 
         $config["num_tag_open"] = '<li>';
         $config["num_tag_close"] = '</li>';
 
         $config["first_tag_open"] = '<li>';
         $config["first_tag_close"] = '</li>';
         $config["last_tag_open"] = '<li>';
         $config["last_tag_close"] = '</li>';
 
         $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
         $config["cur_tag_close"] = '</a></li>';
 
         $this->pagination->initialize($config);
 
         $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
         
         $data['users'] = $this->searchdata_model->search_user_seller($_POST,$config["per_page"], $page);
         $data["paginate"] = $this->pagination->create_links();
         $data['row_count'] = $config["total_rows"];
         //print_r($data['users']);
         $output ='';
         if(!empty($data['users']))
         {
             $output .= '<div class="table-responsive" id="render_searchdata">
                 <table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                     <thead>
                         <tr>
                            <th class="text-center">Seller Id#</th>
                             <th class="text-center">Username</th>
                             <th class="text-center">Seller</th>
                             <th class="text-center">Seller GST
                             </th>
                             <th class="text-center">Seller Address</th>        
                             <th class="text-center">Added on/Updated On</th>
                             <th class="text-center">Added By/Updated By</th>
                             <th class="text-center">Status</th>
                         </tr>
                     </thead>
                     <tbody>
                         <h5><b><span class="text-success">Found: '.$data['row_count'].'</span> (filtered from '.$this->db->count_all('users').' records)</b></h5>';
 
                         foreach ($data['users'] as $user)
                         {
                             $output .='<tr>
                                 <td class="text-center">'.$user->seller_id.'</td>
                                 <td class="text-center">'.$user->username.'</td>
                                 <td class="text-center">'.$user->seller_name.'</td>
                                 <td class="text-center">'.$user->seller_gst.'</td>
                                 <td class="text-center">'.$user->seller_address.'</td>        
                                 <td class="text-center">'.$user->added_on.'<br/>'.$user->updated_on.'</td>
                                 <td class="text-center">'.$user->added_by.'<br/>'.$user->updated_by.'</td>
                                 <td class="text-center">';
                                 if($user->seller_status==1)
                                 {
                                     $output .='<a href="javascript:void(0);" class="label label-success">Active</a>';
                                 }
                                 else if($user->seller_status==2)
                                 {
                                    $output .='<a href="javascript:void(0);" class="label label-danger">Blocked</a>';
                                 }
                             $output .='</td>  
                             </tr>';
                         }
 
             $output .='</tbody></table>
                         <div class="text-right">'. $data['paginate'].'</div>
             </div>';
         }
         else
             $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';
 
        echo $output;
    }

    public function pregenerated_awbs()
    {
        $config = array();
        $config["base_url"] = base_url() . "pregenerated_awbs";
        $config["total_rows"] = count($this->searchdata_model->pregenerated_awbs($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
        $data['awb'] = $this->searchdata_model->pregenerated_awbs($_POST,$config["per_page"], $page);
        $data["links"] = $this->pagination->create_links();
        $data['row_count'] = $config["total_rows"];

        $output ='';
        if(!empty($data['awb']))
        {
            $output .= '<div class="table-responsive" id="render_searchdata">
                <table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">AWB</th>
                            <th class="text-center">Type</th>
                            <th class="text-center">Mode</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <h5 style="font-weight: 400;">Showing:<b> '.count($data['awb']).' of '.$data['row_count'].' orders</b></h5>';

                        foreach ($data['awb'] as $awb)
                        {
                            $status = $awb->waybill_status == 1?"Used":"Unused";
                            
                            $output .='<tr>
                                <td class="text-center">'. $awb->waybill_num. '</td>
                                <td class="text-center">'. ucwords($awb->shipment_type). '</td>
                                <td class="text-center">'. $awb->pay_mode. '</td>
                                <td class="text-center">'. $status. '</td>
                            </tr>';
                        }

            $output .='</tbody></table>
                        <div class="text-right">'. $data['links'].'</div>
            </div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function search_open_ndrshipments()
    {
        $config = array();
        $config["base_url"] = base_url() . "reports/open_ndr";
        $config["total_rows"] = count($this->searchdata_model->report_ndr_shipments($_POST));
        $config["per_page"] = 1000;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['data'] = $this->searchdata_model->report_ndr_shipments($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        $data['row_count'] = $config["total_rows"];
        $output ='';
        if(!empty($data['data']))
        {
            $output .= '<div class="table-responsive" id="render_searchdata">
                <table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center" width=20%>Tracking Info</th>
                            <th class="text-center" width=20%>Customer Details</th>
                            <th class="text-center">First NDR</th>
                            <th class="text-center">Latest NDR</th>
                            <th class="text-center">OFD/Aging</th>
                        </tr>
                    </thead>
                    <tbody>
                        <h5 style="font-weight: 400;">Showing:<b> '.count($data['data']).' of '.$data['row_count'].' orders</b></h5>';
                        foreach ($data['data'] as $records)
                        {
                            $product_data='';
                            $order_details = $records->payment_mode == "PPD" ? '<span class="label label-info">Prepaid</span>':'<span class="label label-success">COD</span>: '.$records->cod_amount;

                            $current_status  = $records->user_status == "226" ? '<span class="label label-success">'.$records->status_title.'</span>' : ($records->user_status == "225" || $records->user_status == "224" ? '<span class="label label-danger">'.$records->status_title.'</span>' : '<span class="label label-warning">'.$records->status_title.'</span>');

                            $attempts = empty($records->ofd_attempts) ? '0' : $records->ofd_attempts;

                            $first_ndr_dt = new DateTime(date('Y-m-d',strtotime($records->courier_timestamp)));
                            $last_ndr_dt = new DateTime(date('Y-m-d',strtotime($records->latest_courier_timestamp)));
                            
                            $output .='<tr>
                                <td style="line-height:1.5em;">
                                    <b>Order Dt:</b>'.date('d-m-Y',strtotime($records->order_date)).'
                                    <br/><b>AWBN # <a data-placement="left" class="enable-tooltip" title="Click to view tracking history" href="https://intargos.com/tracking?waybill_no='.$records->waybill_number.'" target="_blank">'.$records->waybill_number."</a></b>
                                    <br/><b>Order #</b> ".$records->shipment_id.'
                                    <br/><b>FulfilledBy: </b>'.$records->account_name.'
                                    <br/><b>Current Status: </b>'.$current_status.'
                                    <br/>'.$order_details."<br/>Value: ".$records->invoice_value.'
                                </td>
                                <td>
                                    <b>Name:</b> '.$records->consignee_name."
                                    <br/><b>Contact: </b>".$records->consignee_mobile.",".$records->consignee_phone."<br/><b>Address: </b>".$records->consignee_address1.", ".$records->consignee_address2."<br/>".$records->consignee_city.",".$records->consignee_state."-".$records->consignee_pincode.'
                                </td>
                                
                                <td style="line-height:1.5em;">
                                    <b>Reason: </b><span class="label label-danger">'.$records->ndr_remark.'</span>
                                    <br/><b>NDR On: </b> '.date('d-m-Y h:i:s A',strtotime($records->courier_timestamp))."
                                    <br/><b>Location: </b> ".$records->courier_location.'
                                </td>
                                <td style="line-height:1.5em;">
                                    <b>Reason: </b><span class="label label-danger">'.$records->latest_ndr_remark.'</span>
                                    <br/><b>NDR On: </b> '.date('d-m-Y h:i:s A',strtotime($records->latest_courier_timestamp))."
                                    <br/><b>Location: </b> ".$records->latest_courier_location.'
                                </td>
                                <td class="text-center">Attempts: '.$attempts.'<br/>Aging: '.$first_ndr_dt->diff($last_ndr_dt)->format("%a").'</td>
                            </tr>';
                        }
        $output .='</tbody></table>
                <div class="text-right">'. $data['paginate'].'</div>
            </div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function search_active_ndrshipments()
    {
        $config = array();
        $config["base_url"] = base_url() . "reports/active_ndr";
        $config["total_rows"] = count($this->searchdata_model->report_ndr_shipments($_POST));
        $config["per_page"] = 1000;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['data'] = $this->searchdata_model->report_ndr_shipments($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        $data['row_count'] = $config["total_rows"];
        $output ='';
        if(!empty($data['data']))
        {
            $output .= '<div class="table-responsive" id="render_searchdata">
                <table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center" width=20%>Tracking Info</th>
                            <th class="text-center" width=20%>Customer Details</th>
                            <th class="text-center">First NDR</th>
                            <th class="text-center">Latest NDR</th>
                            <th class="text-center">OFD/Aging</th>
                            <th class="text-center">Last Action</th>
                            <th class="text-center">Last Action On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <h5 style="font-weight: 400;">Showing:<b> '.count($data['data']).' of '.$data['row_count'].' orders</b></h5>';
                        foreach ($data['data'] as $records)
                        {
                            $ndr_action = ($records->action_requested == 're_attempt' ? '<span class="label label-success">Re-Attempt</span>' : ($records->action_requested == 're_schedule' ? '<span class="label label-primary">Re-Scheduled</span>' : ($records->action_requested == 'mark_rto' ? '<span class="label label-danger">Marked RTO</span>' : '<span class="label label-warning">Details Updated</span>')));
                            $product_data='';
                            $order_details = $records->payment_mode == "PPD" ? '<span class="label label-info">Prepaid</span>':'<span class="label label-success">COD</span>: '.$records->cod_amount;

                            $current_status  = $records->user_status == "226" ? '<span class="label label-success">'.$records->status_title.'</span>' : ($records->user_status == "225" || $records->user_status == "224" ? '<span class="label label-danger">'.$records->status_title.'</span>' : '<span class="label label-warning">'.$records->status_title.'</span>');

                            $action_details = $records->action_requested == 're_schedule' ? $records->future_delivery : ($records->action_requested == 'update_details' ? $records->updated_details : '');

                            $attempts = empty($records->ofd_attempts) ? '0' : $records->ofd_attempts;

                            $first_ndr_dt = new DateTime(date('Y-m-d',strtotime($records->courier_timestamp)));
                            $last_ndr_dt = new DateTime(date('Y-m-d',strtotime($records->latest_courier_timestamp)));
                            
                            $output .='<tr>
                                <td style="line-height:1.5em;">
                                    <b>Order Dt:</b>'.date('d-m-Y',strtotime($records->order_date)).'
                                    <br/><b>AWBN # <a data-placement="left" class="enable-tooltip" title="Click to view tracking history" href="https://intargos.com/tracking?waybill_no='.$records->waybill_number.'" target="_blank">'.$records->waybill_number."</a></b>
                                    <br/><b>Order #</b> ".$records->shipment_id.'
                                    <br/><b>FulfilledBy: </b>'.$records->account_name.'
                                    <br/><b>Current Status: </b>'.$current_status.'
                                    <br/>'.$order_details."<br/>Value: ".$records->invoice_value.'
                                </td>
                                <td>
                                    <b>Name:</b> '.$records->consignee_name."
                                    <br/><b>Contact: </b>".$records->consignee_mobile.",".$records->consignee_phone."<br/><b>Address: </b>".$records->consignee_address1.", ".$records->consignee_address2."<br/>".$records->consignee_city.",".$records->consignee_state."-".$records->consignee_pincode.'
                                </td>
                                
                                <td style="line-height:1.5em;">
                                    <b>Reason: </b><span class="label label-danger">'.$records->ndr_remark.'</span>
                                    <br/><b>NDR On: </b> '.date('d-m-Y h:i:s A',strtotime($records->courier_timestamp))."
                                    <br/><b>Location: </b> ".$records->courier_location.'
                                </td>
                                <td style="line-height:1.5em;">
                                    <b>Reason: </b><span class="label label-danger">'.$records->latest_ndr_remark.'</span>
                                    <br/><b>NDR On: </b> '.date('d-m-Y h:i:s A',strtotime($records->latest_courier_timestamp))."
                                    <br/><b>Location: </b> ".$records->latest_courier_location.'
                                </td>
                                <td class="text-center">Attempts:'.$attempts.'<br/>Aging: '.$first_ndr_dt->diff($last_ndr_dt)->format("%a").'</td>
                                <td class="text-center">'.$ndr_action.'<br/>'.$action_details.'</td>
                                <td class="text-center">'.date('d-m-Y h:i:s A',strtotime($records->action_on)).'</td>
                            </tr>';
                        }
        $output .='</tbody></table>
                <div class="text-right">'. $data['paginate'].'</div>
            </div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function search_closed_ndrshipments()
    {
        $config = array();
        $config["base_url"] = base_url() . "reports/closed_ndr";
        $config["total_rows"] = count($this->searchdata_model->report_ndr_shipments($_POST));
        $config["per_page"] = 1000;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['data'] = $this->searchdata_model->report_ndr_shipments($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        $data['row_count'] = $config["total_rows"];
        $output ='';
        if(!empty($data['data']))
        {
            $output .= '<div class="table-responsive" id="render_searchdata">
                <table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center" width=20%>Tracking Info</th>
                            <th class="text-center" width=20%>Customer Details</th>
                            <th class="text-center">First NDR</th>
                            <th class="text-center">Latest NDR</th>
                            <th class="text-center">OFD</th>
                            <th class="text-center">Closed Status</th>
                            <th class="text-center">Closed On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <h5 style="font-weight: 400;">Showing:<b> '.count($data['data']).' of '.$data['row_count'].' orders</b></h5>';
                        foreach ($data['data'] as $records)
                        {
                            $product_data='';
                            $order_details = $records->payment_mode == "PPD" ? '<span class="label label-info">Prepaid</span>':'<span class="label label-success">COD</span>: '.$records->cod_amount;

                            $attempts = empty($records->ofd_attempts) ? '0' : $records->ofd_attempts;

                            $first_ndr_dt = new DateTime(date('Y-m-d',strtotime($records->courier_timestamp)));
                            $last_ndr_dt = new DateTime(date('Y-m-d',strtotime($records->latest_courier_timestamp)));

                            $final_status = $records->final_status == '1' ? '<span class="label label-success">Delivered</span>' : '<span class="label label-danger">RTO</span>';
                            
                            $output .='<tr>
                                <td style="line-height:1.5em;">
                                    <b>Order Dt:</b>'.date('d-m-Y',strtotime($records->order_date)).'
                                    <br/><b>AWBN # <a data-placement="left" class="enable-tooltip" title="Click to view tracking history" href="https://intargos.com/tracking?waybill_no='.$records->waybill_number.'" target="_blank">'.$records->waybill_number."</a></b>
                                    <br/><b>Order #</b> ".$records->shipment_id.'
                                    <br/><b>FulfilledBy: </b>'.$records->account_name.'
                                    <br/><b>Current Status: </b> <span class="label label-warning">'.$records->status_title.'</span>
                                    <br/>'.$order_details."<br/>Value: ".$records->invoice_value.'
                                </td>
                                <td>
                                    <b>Name:</b> '.$records->consignee_name."
                                    <br/><b>Contact: </b>".$records->consignee_mobile.",".$records->consignee_phone."<br/><b>Address: </b>".$records->consignee_address1.", ".$records->consignee_address2."<br/>".$records->consignee_city.",".$records->consignee_state."-".$records->consignee_pincode.'
                                </td>

                                <td style="line-height:1.5em;">
                                    <b>Reason: </b><span class="label label-danger">'.$records->ndr_remark.'</span>
                                    <br/><b>NDR On: </b> '.date('d-m-Y h:i:s A',strtotime($records->courier_timestamp))."
                                    <br/><b>Location: </b> ".$records->courier_location.'
                                </td>
                                <td style="line-height:1.5em;">
                                    <b>Reason: </b><span class="label label-danger">'.$records->latest_ndr_remark.'</span>
                                    <br/><b>NDR On: </b> '.date('d-m-Y h:i:s A',strtotime($records->latest_courier_timestamp))."
                                    <br/><b>Location: </b> ".$records->latest_courier_location.'
                                </td>
                                <td class="text-center">'.$attempts.'<br/>Aging: '.$first_ndr_dt->diff($last_ndr_dt)->format("%a").'</td>
                                <td class="text-center">'.$final_status.'</td>
                                <td class="text-center">'.date('d-m-Y h:i:s A',strtotime($records->final_status_on)).'</td>
                            </tr>';
                        }
        $output .='</tbody></table>
                <div class="text-right">'. $data['paginate'].'</div>
            </div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function search_pickup_id()
    {
        $this->form_validation->set_rules('order_id', 'Order Id', 'required|trim|regex_match[/^([0-9,])+$/]');
        $this->form_validation->set_message('regex_match', 'Enter %s in correct format');
        if($this->form_validation->run() == TRUE)
        {
            $pickupids_data = $this->searchdata_model->report_pickup_id();
            $output ='';
            if(!empty($pickupids_data))
            {
                $output .= '<div class="table-responsive" id="render_searchdata">
                    <table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                        <thead>
                            <tr>
                                <th class="text-center" width=20%>Order Id</th>
                                <th class="text-center" width=20%>Pickup Id</th>
                                <th class="text-center">Remark</th>
                            </tr>
                        </thead>
                        <tbody>';
                foreach($pickupids_data as $pickupData)
                {
                    $responseData = json_decode($pickupData['response']);
                    if(!empty($responseData) && !empty($pickupData['event_id'])) {
                        if(isset($responseData->RegisterPickupResult)) {
                            $pickupid        = $responseData->RegisterPickupResult->TokenNumber;
                            $pickup_remark   = $responseData->RegisterPickupResult->Status[0]->StatusInformation;
                        }
                    } else {
                        $pickupid = '-';
                        $pickup_remark = 'No details in Logs or invalid response';
                    }

                    $output .='<tr>
                        <td class="text-center">'.$pickupData['event_id'].'</td>
                        <td class="text-center">'.$pickupid.'</td>
                        <td class="text-center">'.$pickup_remark.'</td>
                    </tr>';
                }
                $output .='</tbody></table></div>';
            }
            else
                $output = '<p style="font-size: 15px; text-align:center; margin-top: 15px;">No results available, please check and enter correct order id.</p>';
        }
        else
            $output = '<p style="font-size: 15px; text-align:center; margin-top: 15px;">'.validation_errors().'</p>';
            
        echo $output;
    }

    public function search_users_weight_request()
    {
        $config = array();
        $config["base_url"] = base_url() . "administrator/update_weight_request";
        //echo " hello ";print_r($this->searchdata_model->search_weightrequest($_POST)); die;
        $config["total_rows"] = count($this->searchdata_model->search_weightrequest($_POST));
        $config["per_page"] = 1000;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data['data'] = $this->searchdata_model->search_weightrequest($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        $data['row_count'] = $config["total_rows"];
        $output ='';
        $url = base_url("Channels/channelsingle_process");
        $container = 'weightimages';

        if(!empty($data['data']))
        {
            $output .= '<div class="table-responsive" id="render_searchdata">
            <form method="post" id="form_bulkprocess">
                <table id="datatable-search" class="table table-vcenter table-condensed table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th class="text-center"><input type="checkbox"></th>
                            <th class="text-center">Username</th>
                            <th class="text-center">AWB</th>
                            <th class="text-center" width="5%">Given Wt</th>
                            <th class="text-center">Billed Wt</th>
                            <th class="text-center" width="15%">Requested Wt</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <h5 style="font-weight: 400;">Showing:<b> '.count($data['data']).' of '.$data['row_count'].' record(s)</b></h5>';
                        foreach ($data['data'] as $records)
                        {
                            $po_data='';
                            $output .='<tr class="order_data">
                            <td class="text-center"><input type="checkbox" value="'.$records->uwt_id.'" name="order_id[]"'.(($records->request_status != "0")?'disabled':'').'></td>
                            <td class="text-center">'.$records->username.'</td>
                            <td class="text-center">'.$records->waybill_number.'</td>
                            <td class="text-center">'.$records->given_weight.'</td>
                            <td class="text-center">'.$records->billing_weight.'';
                            
                            if(!empty($records->weight_images)){
                                $img_data = json_decode($records->weight_images);
                                if(!empty($img_data)){
                                    $bool=false;
                                    foreach($img_data as $img_key => $img_name){
                                        if(!empty($img_name)){
                                            $style='';
                                            if($bool){
                                                $style=' style="visibility: hidden;position:absolute" ';
                                                $bool=false;
                                            }
                                            $img_path = get_blob_file($container,$img_name);
                                            $output .= ' <a class="checking" ' . $style . ' href="'.$img_path.'" data-lightbox="'.$records->uwt_id.'" data-title="'.$img_name.'">
                                            <i class="fa fa-image"></i></a>';
                                            $bool=true;
                                        }
                                    }
                                }
                                
                            }
                            $output .='</td>
                            <td class="text-center">'. $records->request_weight .'</td>
                            <td class="text-center">';
                                if($records->request_status == '0'){
                                    $output .= '<span class="label label-info">Pending</span>';
                                }
                                else if($records->request_status == '1' && $records->billing_weight != $records->request_weight){
                                    $output .= '<span class="label label-success">Partially Approved</span>';
                                }
                                else if($records->request_status == '1'){
                                    $output .= '<span class="label label-success">Approved</span>';
                                }
                                else if($records->request_status == '2'){
                                    $output .= '<span class="label label-danger">Rejected</span>';
                                }
                                $output .='<td><a href="#modal-weight_update" data-toggle="modal" title="Edit" class="btn btn-xs btn-warning enable-tooltip" data-id="'.$records->uwt_id.'" style="margin-left: 5px;"><i class="fa fa-pencil"></i></a>';
                                if($records->request_status == '0'){
                                    $output .='<a href="#modal-approve" data-toggle="modal" title="Approve" class="btn btn-xs btn-success enable-tooltip" data-id="'.$records->uwt_id.'" style="margin-left: 5px;"><i class="fa fa-check"></i></a>';
                                    $output .='<a href="#modal-confirm" data-toggle="modal" title="Reject" class="btn btn-xs btn-danger enable-tooltip" data-id="'.$records->uwt_id.'" style="margin-left: 5px;"><i class="fa fa-ban"></i></a></td>';
                                }
                                else{
                                    $output .= '</td>';
                                }
                            '</td>
                        </tr>';
                        }
            $output .='</tbody></table></form>
                        <div class="text-right">'. $data['paginate'].'</div>
            </div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }
    
    public function search_new_users()
    {
        $data['users'] = $this->searchdata_model->search_new_users($_POST);

        $output ='';
        if(!empty($data['users']))
        {
            $output .= '<div class="table-responsive" id="render_searchdata">
                <table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Business Name</th>
                            <th class="text-center">Full Name</th>
                            <th class="text-center">Email Id</th>
                            <th class="text-center">Mobile Number</th>
                            <th class="text-center">Order Volume</th>
                            <th class="text-center">Registered On</th>
                            <th class="text-center">Disposed</th>
                        </tr>
                    </thead>
                    <tbody>';
                        $i=1;
                        foreach ($data['users'] as $row)
                        {
                           if($row->account_status != '2') 
                           {
                                $output .='<tr>
                                <td class="text-center">'. $i++. '</td>
                                <td class="text-center">'. $row->business_name. '</td>
                                <td class="text-center">'. $row->fullname. '</td>
                                <td class="text-center">'. $row->email_id. '</td>
                                <td class="text-center">';
                                if($row->mobile_verify=='1')
                                {
                                    $output .= $row->contact.'<br><span class="label label-success">Verified</span></span>';
                                }
                                else
                                {
                                    $output .= $row->contact.'<br><span class="label label-danger">Un-Verified</span></span>';
                                }
                                $output .='</td>';
                                $output .='<td class="text-center">'. $row->order_volume.'</td>
                                <td class="text-center">'. date('d-m-Y H:i:s', strtotime($row->added_on)). '</td>
                                <td><a href="#dispose-modal" data-toggle="modal" class="btn btn-xs btn-succes"  data-id="'.$row->tmp_userid.'" style="margin-left: 5px;"><i class="fa fa-edit"></i></a></td>
                                                          
                                </tr>';
                           }
                           else
                           {
                            $output .='<tr>
                                <td class="text-center">'. $i++. '</td>
                                <td class="text-center">'. $row->business_name. '</td>
                                <td class="text-center">'. $row->fullname. '</td>
                                <td class="text-center">'. $row->email_id. '</td>
                                <td class="text-center">';
                                if($row->mobile_verify=='1')
                                {
                                    $output .= $row->contact.'<br><span class="label label-success">Verified</span></span>';
                                }
                                else
                                {
                                    $output .= $row->contact.'<br><span class="label label-danger">Un-Verified</span></span>';
                                }
                                $output .='</td>';
                                $output .='<td class="text-center">'. $row->order_volume.'</td>
                                <td class="text-center">'. date('d-m-Y h:i:s A', strtotime($row->added_on)). '</td>
                                <td class="text-center">'. $row->dispose_remark. '</td>
                            
                                
                                </tr>';
                           }
                            
                        }

            $output .='</tbody></table>
            </div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }

    public function search_codtally()
    {
        $config = array();
        $config["base_url"] = base_url() . "cod_tally";
        $config["total_rows"] = count($this->searchdata_model->search_codtally($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
        $data['codtally'] = $this->searchdata_model->search_codtally($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        $data['row_count'] = $config["total_rows"];
        $output ='';
        if(!empty($data['codtally']))
        {
            $output .= '<table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center" style="font-size: 12px;">Tally id</th>
                            <th class="text-center" style="font-size: 12px;">User Name</th>
                            <th class="text-center" style="font-size: 12px;">TRN No</th>
                            <th class="text-center" style="font-size: 12px;">COD Amount</th>
                            <th class="text-center" style="font-size: 12px;">Invoice Adjustment Amount</th>
                            <th class="text-center" style="font-size: 12px;">Negative Balance Addition</th>
                            <th class="text-center" style="font-size: 12px;">Refund Amount</th>
                            <th class="text-center" style="font-size: 12px;">Early Cod Charges</th>
                            <th class="text-center" style="font-size: 12px;">Cod Paid</th>
                            <th class="text-center" style="font-size: 12px;">Tally excel file</th>
                            <th class="text-center" style="font-size: 12px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody><h5 style="font-weight: 400;">Showing:<b> '.count($data['codtally']).' of '.$data['row_count'].' record(s)</b></h5>';
                        foreach ($data['codtally'] as $codtally_data)
                        {
                            if($codtally_data->codtally_status != '2')
                            {
                                $output .='<tr>
                                    <td class="text-center">'.$codtally_data->codtally_id.'</td>
                                    <td class="text-center">'.$codtally_data->username.'</td>
                                    <td class="text-center">'.$codtally_data->cod_trn.'</td>
                                    <td class="text-center">'.$codtally_data->cod_amount.'</td>
                                    <td class="text-center">'.$codtally_data->adjusted_amount.'</td>
                                    <td class="text-center">'.$codtally_data->negative_balance.'</td>
                                    <td class="text-center">'.$codtally_data->refund_amount.'</td>
                                    <td class="text-center">'.$codtally_data->early_cod_charges.'</td>
                                    <td class="text-center">'.$codtally_data->remitted_amount.'</td>';
                                    $excel_path = get_blob_file('exceltallyfile',$codtally_data->tally_excelfile);
                                $output .='<td class="text-center"><a  href="'.$excel_path.'" download>'.$codtally_data->tally_excelfile.'</a></td>
                                <td class="text-center"><a href="javascript:void(0)" data-toggle="tooltip" title="Delete" class="btn btn-xs btn-default" onclick="changestatus_codtally(\''. ($codtally_data->codtally_id) .'\',\'1\')" class="text text-dange"><i class="fa fa-trash-o"></i></a></td>
                                </tr>';
                            }
                        }
            $output .='</tbody></table>
                        <div class="text-right">'. $data['paginate'].'</div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }
    public function search_b2b_documents(){
        if(empty($this->session->has_userdata('user_session'))){
            echo "Session expired";exit;
        }

        $data['count'] = 0;
        $data['count'] = $this->searchdata_model->search_b2b_documents($this->input->post(),true);

        $config = array();
        $config["base_url"] = base_url() . "actionsearch/search_b2b_documents";

        //echo " hello ";print_r($this->searchdata_model->search_weightrequest($_POST)); die;
        $config["total_rows"] = ($data['count']->count ?? 0);
        $config["per_page"] = 50;

        $config["full_tag_open"] = '<ul class="pagination" id="custom_link">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
        $data['data']     = $this->searchdata_model->search_b2b_documents($this->input->post(),false,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        $data['row_count']= $config["total_rows"];
        $output ='';
        $container = 'userticket';
        if(!empty($data['data']))
        {
            $output .= '<div class="table-responsive" id="render_searchdata">
                <table id="datatable-search" class="table table-vcenter table-condensed table-bordered table-hover table-striped">
                    <thead>
                        <tr>'.
                            '<th class="text-center">Username</th>
                            <th class="text-center">AWB</th>
                            <th class="text-center">Fullfilled By</th>
                            <th class="text-center" width="17%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <h5 style="font-weight: 400;">Showing:<b> '.count($data['data']).' of '.$data['row_count'] . ' record(s)</b></h5>';
                        foreach ($data['data'] as $records)
                        {
                            $download_links = $this->b2b_upload_document_check($records->fulfilled_by,$records->waybill_number,$records->user_id);
                            $output .='<tr class="order_data">'.
                            '<td class="text-center">'.$records->username.'</td>
                            <td class="text-center">'. $records->waybill_number .'</td>
                            <td class="text-center">' . $records->fulfilled_by . '</td>
                            <td class="text-center">';
                            
                            $DD_button = '';  
                            $DD_button_con = '';
                            $hasFile = false;
                            $normal_button = '';              
                            $DD_button_con .= '<div class="col-md-4">' .
                                                '<div class="btn-group">' .
                                                    '<a style="z-index: inherit;" href="javascript:void(0)" data-toggle="dropdown" class="btn btn-alt btn-primary dropdown-toggle" > Download <span class="caret"></span></a>' .
                                                    '<ul class="dropdown-menu text-left">'.
                                                        '<li>';
                            
                            foreach($download_links as $key => $document_links){ 
                                $hasFile = true;
                                $DD_button .= '<a href="'. $document_links['file_link'] .'" target="_blank"><i class="fa fa-download"></i>&nbsp;&nbsp;&nbsp;' .  $document_links['btn_name'] . ' </a>';
                            }
                            
                            $DD_button_con = $DD_button_con . $DD_button .'</li></ul></div></div>';
                            $output .=  ($hasFile ? $DD_button_con : '');

                           $output .= '</td>
                        </tr>';
                        $normal_button='';
                        $DD_button='';

                        $hasFile=false;
                        }
            $output .='</tbody></table>
                        <div class="text-right">'. $data['paginate'].'</div>
            </div>';
        }
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
        
    }
    private function b2b_upload_document_check($fullfillby,$awb_no,$user_id){
        $container_name = "b2bdocuments";
        $response = [];
            if(strlen(@file_get_contents(get_blob_file($container_name, ($user_id . "/INVOICE_" . $awb_no . '_' . $fullfillby . ".pdf" ))))){
                $response['awb_doc'] = [
                    'status'=>"success",
                    'btn_name'=> "Invoice",
                    'file_link'=> base_url() . "Actionexport/b2b_docs_downloads?awb=$awb_no&doctype=awb_doc&fullfillby=$fullfillby&uid=". base64_encode($user_id),
                ];
            }
            if(strlen(@file_get_contents(get_blob_file($container_name, ($user_id . "/EWBN_" . $awb_no . '_' . $fullfillby  . ".pdf"))))){
                $response['eawb_doc'] = [
                    'status'=>"success",
                    'btn_name'=> "E-Waybill",
                    'file_link'=> base_url() . "Actionexport/b2b_docs_downloads?awb=$awb_no&doctype=eawb_doc&fullfillby=$fullfillby&uid=". base64_encode($user_id),
                ];
            }
            if(strlen(@file_get_contents(get_blob_file($container_name, ($user_id . "/DOCS_" . $awb_no . '_' . $fullfillby  . ".pdf"))))){
                $response['other_doc'] = [
                    'status'=>"success",
                    'btn_name'=> "Document",
                    'file_link'=> base_url() . "Actionexport/b2b_docs_downloads?awb=$awb_no&doctype=other_doc&fullfillby=$fullfillby&uid=". base64_encode($user_id),
                ];
            }  
        
        return $response;
    }

    public function search_pod()
    {
        $config = array();
        $config["base_url"] = base_url() . "cod_tally";
        $config["total_rows"] = count($this->searchdata_model->search_pod($_POST));
        $config["per_page"] = 100;

        $config["full_tag_open"] = '<ul class="pagination">';
        $config["full_tag_close"] = '</ul>';

        $config["next_tag_open"] = '<li>';
        $config["next_tag_close"] = '</li>';
        $config["prev_tag_open"] = '<li>';
        $config["prev_tag_close"] = '</li>';

        $config["num_tag_open"] = '<li>';
        $config["num_tag_close"] = '</li>';

        $config["first_tag_open"] = '<li>';
        $config["first_tag_close"] = '</li>';
        $config["last_tag_open"] = '<li>';
        $config["last_tag_close"] = '</li>';

        $config["cur_tag_open"] = '<li class="active"><a href="javascript:void(0)">';
        $config["cur_tag_close"] = '</a></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
        $data['pod'] = $this->searchdata_model->search_pod($_POST,$config["per_page"], $page);
        $data["paginate"] = $this->pagination->create_links();
        $data['row_count'] = $config["total_rows"];
        $output ='';
        // _print_r($data,1);
        if(!empty($data['pod']))
        {
            $output = '<form id="form_search_pod" action="' . base_url('Actionexport/pod_export') . '" method="POST">';
            $output .= '<div class="block-options pull-right" id="action_btn" style="display:none;">
                            <button type="button" onclick="pod_download_bulk(this)" class="btn btn-sm btn-success" style="margin-top: -30px;">POD Download</button>
                        </div>';
            $output .= '<h5 style="font-weight: 400;">Showing: <b>' . count($data['pod']) . ' of ' . $data['row_count'] . ' record(s)</b></h5>';
            $output .= '<table id="datatable-search" class="table table-vcenter table-condensed table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center" style="font-size: 12px; width: 5px;">
                                        <input id="check_All_btn" class="ch_order_checkbox" type="checkbox">
                                    </th>
                                    <th class="text-center" style="font-size: 12px;">AWB</th>
                                    <th class="text-center" style="font-size: 12px;">View File</th>
                                </tr>
                            </thead>
                            <tbody>';
        
            foreach($data['pod'] as $pod)
            {
                $excel_path = get_blob_file('pod', $pod->pod); // Fetch file path
                $output .= '<tr>
                                <td class="text-center">
                                    <input type="checkbox" name="waybill_number[]" value="' . htmlspecialchars($pod->waybill_number, ENT_QUOTES, 'UTF-8') . '" class="ch_order_checkbox">
                                </td>
                                <td class="text-center">' . htmlspecialchars($pod->waybill_number, ENT_QUOTES, 'UTF-8') . '</td>
                                <td class="text-center">
                                    <a href="' . htmlspecialchars($excel_path, ENT_QUOTES, 'UTF-8') . '" target="_blank">
                                        <i class="fa fa-file-pdf-o fa-2x text-warning"></i>
                                    </a>
                                </td>
                            </tr>';
            }
        
            $output .= '</tbody></table>';
            $output .= '<div class="text-right">' . $data['paginate'] . '</div>';
            $output .= '</form>';
        }        
        else
            $output .= '<h5 class="text-center"><b>No data available for selected filter(s).</b></h5>';

        echo $output;
    }
}
?>