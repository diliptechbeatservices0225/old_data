<?php
class Auth_model extends CI_Model
{
    public function login($logindata)
    {
        // _print_r($logindata,1);
        if(empty($logindata['loginotp']))
        {
            $query = $this->db->get_where('users', array('username'=>$logindata['username'],'upassword'=>$logindata['password'], 'status'=>'1'));

            if($query->num_rows()>0)
                return $query->row_array();
            else
                return [];
        }
        else
        {
            $query_user = $this->db->select('*')->where(array('username'=>$logindata['username'],'upassword'=>$logindata['password'], 'status'=>'1'))
            ->join('user_role UR', 'UR.role_id = U.user_role')->get('users U');

            $query_otp = $this->db->get_where('multi_otp MO', array('email'=>'admin@admin.com', 'status'=>'1'));

            if($query_user->num_rows()>0 && $query_otp->num_rows()>0)
            {
                $userdata=$query_user->row_array();
                $otpdata=$query_otp->row_array();
                // _print_r($userdata);
                // _print_r($otpdata,1);
                return array(
                    'uid'           => $userdata['uid'],
                    'name'          => $userdata['name'],
                    'username'      => $userdata['username'],
                    'role_id'       => $userdata['role_id'],
                    'role_name'     => $userdata['role_name'],
                    'otp'           => $otpdata['otp'],
                    'otp_verified'  => true
                );
            }
            else
                return [];

        }


        
    }

    public function loginlogs(){
        
        $this->db->set('last_login',date('Y-m-d H:i:s'))->where('uid',$_SESSION['user_session']['uid'])->update('users');

        $logindata = array(
            'userid'        => $_SESSION['user_session']['uid'],
            'logintime'     => date('Y-m-d H:i:s'),
            'user_ip'       => get_client_ip()
        );

        $this->db->insert('login_logs', $logindata);


    }


}
?>