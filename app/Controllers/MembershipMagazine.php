<?php

namespace App\Controllers;

class MembershipMagazine extends PublicController {

    public function ci3Init(): void {
        parent::ci3Init();
        $this->load->helper(array('form', 'url'));
    }

    public function index() {
        $this->load->model('AdayapakaSabham_model');
        $content['magazines'] = $this->AdayapakaSabham_model->getAll([
            'isPublish' => TRUE,
            'limit'     => 200,
            'offset'    => 0,
        ]) ?: [];
        $this->load->view('header');
        $this->load->view('home/membership_magazine', $content);
        $this->load->view('footer');
    }

}
