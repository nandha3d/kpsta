<?php

namespace App\Controllers\Admin;

use App\Controllers\AppController;
class ReactionGallery extends AppController {

    private $imageWidthThumb, $imageHeightThumb;

    public function ci3Init(): void {
        parent::ci3Init();
        // Load form helper library
        $this->load->helper(array('form', 'url'));
        // Load form validation library
        $this->load->library('form_validation');
        /* loding model */
        $this->load->model("ReactionGallery_model");

        // Default target dimensions (scale only down cleanly; never slice source bounds)
        $this->imageWidthThumb = 1600;
        $this->imageHeightThumb = 1600;
    }

    function getSegment3() {
        return $this->uri->segment(3);
    }

    public function index() {
        $data = array();
        //get Content
        $data['content'] = $this->getContent();
        //check whether the request is Ajax, Then send json return data
        if ($this->input->is_ajax_request()) {
            $data['newUrl'] = $this->newUrl;
            $data['code'] = 'success';
            echo json_encode($data);
            exit;
        }

        $data['form'] = $this->createForm(base_url('admin/reaction_gallery/add'));

        $header['special_css'] = ['plugins/select2/select2.min.css', 'css/imgareaselect-default.css'];
        $footer['special_js'] = ['plugins/select2/select2.full.min.js', 'js/jquery.imgareaselect.min.js', 'js/reactionGallery.js'];

        $this->load->view('admin/header', $header);
        $this->load->view('admin/reactionGallery/reactionGallery', $data);
        $this->load->view('admin/footer', $footer);
    }

    function getContent($param = array()) {
        $this->load->library("pagination");

        $param['limit'] = 10;
        $param['search'] = trim((string)$this->input->get('search'));
        $param['category'] = trim((string)$this->input->get('category'));
        $param['page'] = (int)($this->input->get('page') && $this->input->get('page') !== 'undefined' ? $this->input->get('page') : 1);
        $param['offset'] = ($param['page'] > 0) ? ($param['page'] - 1) * $param['limit'] : 0;

        //PAGINATION CONFIGS
        $config["total_rows"] = $this->ReactionGallery_model->getAllCount($param);
        $config["base_url"] = base_url() . "admin/reaction_gallery";
        $config["per_page"] = $param['limit'];

        $configBootrap = $this->BootsrapPaginationConfig();
        $config = array_merge($config, $configBootrap);
        $this->pagination->initialize($config);
        $content["links"] = $this->pagination->create_links();

        //view table bottom-left info
        $config["from"] = $param['offset'] + 1;
        $temp = $param['limit'] + $param['offset'];
        $config["to"] = ($temp <= $config["total_rows"]) ? $temp : $config["total_rows"];
        $content['config'] = $config;

        $this->newUrl = $this->getNewUrl([
            'page' => $param['page']
        ]);

        $content['orders'] = $this->ReactionGallery_model->getAll($param);
        return $this->load->view('admin/reactionGallery/content', $content, TRUE);
    }

    public function createForm($url, $formValues = false, $title = "Add Reaction Gallery") {
        $data['title'] = $title;
        $data['url'] = $url;
        $data['addUrl'] = base_url('admin/reaction_gallery/add');
        $data['formValues'] = $formValues;


        return $this->load->view('admin/reactionGallery/form', $data, TRUE);
    }

    /*
     * This function for Insert latest news
     * @return json_encode response
     */

    public function add() {
        $formValues = $this->formValidation();

        //validation FALSE
        if ($this->form_validation->run() == FALSE) {
            $data['code'] = 'error';
            $url = base_url('admin/reaction_gallery/add');
            $data['form'] = $this->createForm($url, $formValues);
            echo json_encode($data);
            exit;
        }


        //TODO
        $uploadData = $this->uploadImage();
        if (isset($uploadData['code']) && $uploadData['code'] === 'error') {
            $data['code'] = 'error';
            $formValues['error'] = $uploadData['error'];
            $data['form'] = $this->createForm(base_url('admin/reaction_gallery/add'), $formValues);
            echo json_encode($data);
            exit;
        }

        $formValues['image'] = $uploadData['file_name'];
        //Insert values
        $add = $this->ReactionGallery_model->add($formValues);
        if ($add) {
            $data['code'] = 'success';
            $data['lastId'] = $add;
            $data['content'] = $this->getContent();
        } else {
            $data['code'] = 'success';
            $data['data'] = 'Something went wrong! Pls try again';
        }
        echo json_encode($data);
        exit;
    }

    function formValidation() {
        $this->form_validation->set_rules('description', 'Description', 'trim|required');
        $this->form_validation->set_rules('is_publish', 'Publish', 'trim|required');

        $this->form_validation->set_error_delimiters("<p>", "</p>");
        //set all form values into array
        $formValues = [
            'description' => $this->input->post('description'),
            'is_publish' => $this->input->post('is_publish'),
            'position' => $this->input->post('position'),
        ];

        return $formValues;
    }

    function urlValidate($url) {
        if (!filter_var($url, FILTER_VALIDATE_URL) === false) {
            return TRUE;
        }
        $this->form_validation->set_message('urlValidate', 'website name should start with https:// or http:// or www.');
        return FALSE;
    }

    /*
     * It create html form For editing 
     * @return json_endcode  data
     */

    public function edit() {
        $data['code'] = 'error';

        $id = $this->uri->segment(4);
        $formInfo = $this->ReactionGallery_model->getById($id);
        if ($formInfo) {
            $url = base_url('admin/reaction_gallery/update/' . $id);

            $data['form'] = $this->createForm($url, $formInfo, 'Edit');
            $data['code'] = 'success';
        }
        echo json_encode($data);
        exit;
    }

    /**
     * Update News info
     * @return json_endcode  data
     */
    public function update() {

        $formValues = $this->formValidation();

        $id = $this->uri->segment(4);
        //validation FALSE
        if ($this->form_validation->run() == FALSE) {
            $url = base_url('admin/reaction_gallery/update/' . $id);
            $data['code'] = 'error';
            $data['form'] = $this->createForm($url, $formValues, 'Edit');
            echo json_encode($data);
            exit;
        }

        $formInfo = $this->ReactionGallery_model->getById($id);
        if (!$formInfo) {
            $data['code'] = 'error';
            $data['code'] = 'Wrong Edit';
            echo json_encode($data);
            exit;
        }

        //check whether image is changed while editing, then upload new image
        if (!empty($_FILES['image']['name']) && (int)($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $uploadData = $this->uploadImage();
            if (isset($uploadData['code']) && $uploadData['code'] === 'error') {
                $data['code'] = 'error';
                $formValues['error'] = $uploadData['error'];
                $data['form'] = $this->createForm(base_url('admin/reaction_gallery/update/' . $id), $formValues, 'Edit');
                echo json_encode($data);
                exit;
            }
            $formValues['image'] = $uploadData['file_name'];
        } else if ($this->input->post('apply_crop') === '1' && (float)$this->input->post("w") > 0) {
            $this->createThumbnail($formInfo['image']);
        }

        //update news
        $this->ReactionGallery_model->update($id, $formValues);
        $data['code'] = 'success';
        $data['lastId'] = $id;
        $data['content'] = $this->getContent();
        $data['message'] = 'Saved Successfully';

        echo json_encode($data);
        exit;
    }

    /**
     * Update Publish status
     * @return json_endcode  data
     */
    public function publish() {
        $id = $this->uri->segment(4);
        $orderInfo = $this->ReactionGallery_model->getById($id);
        if ($id && $orderInfo) {
            $publish = ($orderInfo['is_publish'] == 1 ) ? 0 : 1;
            $this->ReactionGallery_model->publish($id, $publish);
            echo true;
            exit;
        }
        echo false;
        exit;
    }

    function uploadImage() {
        if (!is_dir(REACTION_GALLERY_IMAGES)) {
            mkdir(REACTION_GALLERY_IMAGES, 0777, true);
        }

        //upload pdf
        $config['upload_path'] = './' . REACTION_GALLERY_IMAGES;
        $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
        $config['max_size'] = 0;
        $config['encrypt_name'] = TRUE;
        $this->load->library('upload');
            $this->upload->initialize($config);
        if (!$this->upload->do_upload('image')) {
            $error_msg = $this->upload->display_errors();
            $data['code'] = 'error';
            $data['error'] = $error_msg;
            return $data;
        } else {
            $uploadData = $this->upload->data();
        }

        // Only crop if the user explicitly cropped a sub-region in the UI.
        // By default, keep the 100% full original poster uncropped.
        if ($this->input->post('apply_crop') === '1' && (float)$this->input->post('w') > 0 && (float)$this->input->post('h') > 0) {
            $this->createThumbnail($uploadData['file_name']);
        }

        return $uploadData;
    }

    function createThumbnail($fileName) {
        $this->load->library('image_functions');

        $x1 = max(0.0, (float)$this->input->post("x1"));
        $y1 = max(0.0, (float)$this->input->post("y1"));
        $x2 = (float)$this->input->post("x2"); // rendered image width
        $y2 = (float)$this->input->post("y2"); // rendered image height
        $w  = (float)$this->input->post("w");  // rendered selection width
        $h  = (float)$this->input->post("h");  // rendered selection height

        if ($w <= 0 || $h <= 0 || $x2 <= 0 || $y2 <= 0) {
            return;
        }

        $imageLocation = REACTION_GALLERY_IMAGES . '/' . $fileName;
        if (!is_file($imageLocation)) {
            return;
        }

        $width = (int)$this->image_functions->getWidth($imageLocation);
        $height = (int)$this->image_functions->getHeight($imageLocation);
        if ($width <= 0 || $height <= 0) {
            return;
        }

        // Convert rendered coordinates cleanly into full natural source pixels (never truncate to 867px)
        $srcX = max(0, min($width - 1, (int)round(($x1 / $x2) * $width)));
        $srcY = max(0, min($height - 1, (int)round(($y1 / $y2) * $height)));
        $srcW = max(1, min($width - $srcX, (int)round(($w / $x2) * $width)));
        $srcH = max(1, min($height - $srcY, (int)round(($h / $y2) * $height)));

        // If user selected effectively the whole image (>=98% width and height), keep uncropped
        if ($srcX <= 2 && $srcY <= 2 && $srcW >= ($width - 4) && $srcH >= ($height - 4)) {
            return;
        }

        // Scale down cleanly only if longest side exceeds 1600px, preserving aspect ratio
        $maxSide = max($this->imageWidthThumb, $this->imageHeightThumb);
        $longest = max($srcW, $srcH);
        $scale = ($longest > $maxSide) ? ($maxSide / $longest) : 1.0;

        $this->image_functions->resizeThumbnailImage($imageLocation, $imageLocation, $srcW, $srcH, $srcX, $srcY, $scale);
    }

    public function delete() {
        $data['code'] = 'error';
        $id = $this->uri->segment(4);
        $info = $this->ReactionGallery_model->getById($id);
        $delete = $this->ReactionGallery_model->delete($id);
        if ($delete && $info) {

            $this->deleteFile(REACTION_GALLERY_IMAGES . '/' . $info['image']);

            $data['content'] = $this->getContent();
            $data['code'] = 'success';
            $data['lastId'] = $id;
        }
        echo json_encode($data);
        exit;
    }

}
