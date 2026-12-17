<?php

namespace App\Controllers;
class News extends PublicController {

    public function ci3Init(): void {
        parent::ci3Init();
        $this->load->model("news_model");
    }

    public function index() {


        $config["per_page"] = $param['limit'] = 8;
        $param['isPublish'] = TRUE;
        
        $param['page'] = (int)($this->input->get('page') && $this->input->get('page') !== 'undefined' ? $this->input->get('page') : 1);
        $param['offset'] = ($param['page'] > 0) ? ($param['page'] - 1) * $param['limit'] : 0;

        $config["total_rows"] = $this->news_model->getAllNewsCount($param, TRUE);

        $config["base_url"] = base_url() . "news";
        $config["per_page"] = $param['limit'];

        if ($config["total_rows"] <= $param['offset']) {
            $param['offset'] = 0;
        }
        $configBootrap = $this->BootsrapPaginationConfig();
        $config = array_merge($config, $configBootrap);
        $this->load->library("pagination");
        $this->pagination->initialize($config);
        $content["links"] = $this->pagination->create_links();
        
        $content['listNews'] = $this->news_model->getAllNews($param, TRUE);

        $header = ['page_title' => 'Latest News | KPSTA', 'og_url' => base_url('news')];
        if (!empty($content['listNews'])) {
            $featured = $content['listNews'][0];
            foreach ($content['listNews'] as $item) {
                if (!empty($item['image'])) {
                    $featured = $item;
                    break;
                }
            }
            $meta = $this->buildNewsMeta($featured);
            $header['meta_description'] = $meta['meta_description'];
            $header['og_image'] = $meta['og_image'];
        }

        $this->load->view('header', $header);
        $this->load->view('news/news', $content);
        $this->load->view('footer');
    }

    public function view($id = 0) {
        $id = (int) $id;
        $news = $id > 0 ? $this->news_model->getNews($id) : false;
        if (!$news || (int)($news['publish'] ?? 0) !== 1) {
            redirect('news');
            return;
        }

        $recentAll = $this->news_model->getAllNews(['limit' => 5, 'offset' => 0, 'isPublish' => TRUE]) ?: [];
        $recent = array_values(array_filter($recentAll, static fn($row) => (int)($row['id'] ?? 0) !== $id));

        $header = $this->buildNewsMeta($news);
        $header['og_type'] = 'article';
        $header['og_url']  = base_url('news/view/' . $id);

        $content['news'] = $news;
        $content['recentNews'] = array_slice($recent, 0, 3);

        $this->load->view('header', $header);
        $this->load->view('news/view', $content);
        $this->load->view('footer');
    }

    private function buildNewsMeta(array $newsItem): array {
        $heading = plain_text($newsItem['heading'] ?? '');
        $snippet = plain_text($newsItem['content'] ?? '', 200);

        // Compressed 1200x630 copy of the news photo so WhatsApp shows the large card.
        $share = news_share_image($newsItem['image'] ?? '')
            ?: ['url' => base_url('public/images/home_01.jpg'), 'width' => null, 'height' => null];

        return [
            'page_title'       => ($heading !== '' ? $heading . ' | ' : '') . 'KPSTA News',
            'meta_description' => $snippet !== '' ? $snippet : $heading,
            'og_image'         => $share['url'],
            'og_image_width'   => $share['width'],
            'og_image_height'  => $share['height'],
        ];
    }

}
