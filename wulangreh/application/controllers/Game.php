<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Game extends CI_Controller
{
    private $start_story_code = 'S001';
    private $story_codes = [
        'S001', 'S002', 'S003', 'S004', 'S005', 'S006', 'S007', 'S008', 'S009',
        'S010', 'S011', 'S012', 'S013', 'S014', 'S015', 'S016', 'S017', 'S018'
    ];

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Game_model');
    }

    public function index()
    {
        $this->reset_game();

        redirect('game/story/'.$this->session->userdata('current_story_id'));
    }

    public function story($id = null)
    {
        $id = $this->valid_id($id);

        if (!$this->is_game_started()) {
            redirect('game');
        }

        if ($id !== (int) $this->session->userdata('current_story_id')) {
            show_404();
        }

        $data['story'] = $this->Game_model->get_story($id);

        if (!$data['story']) {
            show_404();
        }

        $data['choices'] = $this->Game_model->get_choices($id);
        $data['skor'] = $this->get_score();
        $data['skor_maksimal'] = $this->get_max_score();
        $data['map_progress'] = $this->get_map_progress($data['story']->kode);

        $this->load->view('game/story', $data);
    }

    public function choose($choice_id = null)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        if (!$this->is_game_started()) {
            redirect('game');
        }

        $choice_id = $this->valid_id($choice_id);
        $story_id = (int) $this->session->userdata('current_story_id');
        $choice = $this->Game_model->get_choice_for_story($choice_id, $story_id);

        if (!$choice) {
            show_404();
        }

        $this->add_score($choice);

        if ($choice->next_story_id === null) {
            $this->session->set_userdata([
                'game_finished' => TRUE,
                'current_story_id' => null
            ]);

            redirect('game/result');
        }

        $next_story_id = $this->valid_id($choice->next_story_id);

        if (!$this->Game_model->story_exists($next_story_id)) {
            show_404();
        }

        $this->session->set_userdata('current_story_id', $next_story_id);

        redirect('game/story/'.$next_story_id);
    }

    public function result()
    {
        if (!$this->session->userdata('game_finished')) {
            redirect('game');
        }

        $data['skor'] = $this->get_score();
        $data['skor_maksimal'] = $this->get_max_score();
        $data['ending'] = $this->get_ending($data['skor']);
        $data['saran'] = $this->get_saran($data['skor']);
        $data['map_progress'] = $this->get_map_progress('S018');

        $this->load->view('game/result', $data);
    }

    private function reset_game()
    {
        $start_story = $this->Game_model->get_story_by_code($this->start_story_code);

        if (!$start_story) {
            show_error('Story awal belum tersedia. Jalankan seeder game terlebih dahulu.', 500);
        }

        $this->session->sess_regenerate(TRUE);

        $this->session->set_userdata([
            'game_started' => TRUE,
            'game_finished' => FALSE,
            'current_story_id' => (int) $start_story->id,
            'skor_tanggungjawab' => 0,
            'skor_kejujuran' => 0,
            'skor_kepemimpinan' => 0
        ]);
    }

    private function is_game_started()
    {
        return (bool) $this->session->userdata('game_started');
    }

    private function valid_id($id)
    {
        if (!is_numeric($id) || (int) $id < 1) {
            show_404();
        }

        return (int) $id;
    }

    private function get_score()
    {
        return [
            'santun' => (int) $this->session->userdata('skor_tanggungjawab'),
            'jujur_informasi' => (int) $this->session->userdata('skor_kejujuran'),
            'kendali_diri' => (int) $this->session->userdata('skor_kepemimpinan')
        ];
    }

    private function get_max_score()
    {
        return [
            'santun' => 24,
            'jujur_informasi' => 19,
            'kendali_diri' => 23
        ];
    }

    private function get_map_progress($current_code)
    {
        $current_index = array_search($current_code, $this->story_codes, TRUE);

        if ($current_index === FALSE) {
            $current_index = 0;
        }

        $items = [];

        foreach ($this->story_codes as $index => $code) {
            $items[] = [
                'kode' => $code,
                'label' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'status' => $index < $current_index ? 'done' : ($index === $current_index ? 'active' : 'locked')
            ];
        }

        return [
            'current' => $current_index + 1,
            'total' => count($this->story_codes),
            'items' => $items
        ];
    }

    private function add_score($choice)
    {
        $this->session->set_userdata([
            'skor_tanggungjawab' => (int) $this->session->userdata('skor_tanggungjawab') + (int) $choice->skor_tanggungjawab,
            'skor_kejujuran' => (int) $this->session->userdata('skor_kejujuran') + (int) $choice->skor_kejujuran,
            'skor_kepemimpinan' => (int) $this->session->userdata('skor_kepemimpinan') + (int) $choice->skor_kepemimpinan
        ]);
    }

    private function get_ending($skor)
    {
        $total = (int) $skor['santun'] + (int) $skor['jujur_informasi'] + (int) $skor['kendali_diri'];
        $minimum_score = min($skor['santun'], $skor['jujur_informasi'], $skor['kendali_diri']);

        if ($total >= 30 && $minimum_score >= 8) {
            return [
                'judul' => 'Komunikator Bijaksana',
                'deskripsi' => 'Pilihanmu menunjukkan cara berkomunikasi yang santun, jujur terhadap informasi, dan mampu mengendalikan diri. Sikap ini menjadi fondasi integritas dan kepemimpinan.'
            ];
        }

        if ($total >= 20) {
            return [
                'judul' => 'Komunikator yang Bertumbuh',
                'deskripsi' => 'Kamu sudah menunjukkan etika komunikasi yang baik, tetapi masih perlu melatih ketelitian, kesantunan, atau kendali diri saat situasi menekan.'
            ];
        }

        return [
            'judul' => 'Komunikator yang Masih Belajar',
            'deskripsi' => 'Perjalanan ini menjadi pengingat bahwa etika komunikasi dibentuk oleh pilihan kecil: memilih kata, memeriksa informasi, dan menahan diri sebelum merespons.'
        ];
    }

    private function get_saran($skor)
    {
        $saran = [
            'judul' => 'Saran Pengembangan',
            'pembuka' => 'Etika komunikasi digital dapat dilatih setiap hari. Nilai Serat Wulangreh mengingatkan bahwa kualitas diri terlihat dari cara seseorang berbicara, merespons, dan menjaga sikap.',
            'items' => []
        ];

        if ((int) $skor['santun'] < 16) {
            $saran['items'][] = 'Latih kesantunan dengan membaca ulang pesan sebelum dikirim. Pilih kata yang tegas tetapi tetap menghargai orang lain.';
        } else {
            $saran['items'][] = 'Pertahankan cara berkomunikasi yang santun. Kebiasaan memilih kata dengan baik akan membuat pendapatmu lebih mudah diterima.';
        }

        if ((int) $skor['jujur_informasi'] < 13) {
            $saran['items'][] = 'Tingkatkan kejujuran informasi dengan memeriksa sumber sebelum membagikan kabar, tangkapan layar, atau komentar di ruang digital.';
        } else {
            $saran['items'][] = 'Terus jaga kejujuran informasi. Sikap tidak mudah menyebarkan kabar yang belum jelas adalah bagian penting dari integritas.';
        }

        if ((int) $skor['kendali_diri'] < 16) {
            $saran['items'][] = 'Latih kendali diri dengan memberi jeda sebelum membalas pesan yang membuat marah. Diam sejenak sering lebih bijak daripada merespons saat emosi.';
        } else {
            $saran['items'][] = 'Pertahankan kendali diri saat berbeda pendapat. Pemimpin yang baik tidak hanya berani bicara, tetapi juga mampu menahan diri.';
        }

        return $saran;
    }
}
