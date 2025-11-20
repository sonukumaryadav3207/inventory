<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    protected $data = [];

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form', 'security']);
        $this->load->library(['session', 'form_validation']);
        $this->data['site_name'] = 'Inventory System';
    }

    // render_template loads header, view, footer
    protected function render_template($view, $vars = [])
    {
        $vars = array_merge($this->data, $vars);

        // DEBUG: temporary lines to check include
        // echo "<!-- HEADER_START -->"; // uncomment to test
        $this->load->view('templates/header', $vars);
        // echo "<!-- HEADER_END -->";

        $this->load->view($view, $vars);

        // echo "<!-- FOOTER_START -->";
        $this->load->view('templates/footer', $vars);
        // echo "<!-- FOOTER_END -->";
    }
}
