<?php
class Auth extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index()
    {
        if ($this->session->userdata('user_id')) redirect('dashboard');
        $this->render_template('auth/login');
    }

    public function login_post()
    {
        $u = $this->input->post('username', true);
        $p = $this->input->post('password', true);

        //echo '<pre>';print_r($_POST);
        $user = $this->User_model->get_by_username($u);
        //echo $this->db->last_query();die;
        if (!$user || !password_verify($p, $user->password)) {
            $this->session->set_flashdata('error', 'Invalid login');
            redirect('auth');
        }

        $this->session->set_userdata([
            'user_id' => $user->id,
            'username' => $user->username,
            'role' => $user->role
        ]);

        redirect('Inventory');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
