<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Game_seed extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->input->is_cli_request()) {
            show_404();
        }

        $this->load->model('Game_model');
    }

    public function index()
    {
        $this->run();
    }

    public function run()
    {
        $stories = $this->stories();
        $choices = $this->choices();

        $this->db->trans_start();

        foreach ($stories as $story) {
            $existing = $this->Game_model->get_story_by_code($story['kode']);

            if ($existing) {
                $this->db
                    ->where('id', (int) $existing->id)
                    ->update('game_story', $story);
            } else {
                $this->db->insert('game_story', $story);
            }
        }

        $story_ids = $this->story_ids(array_keys($stories));

        foreach ($story_ids as $story_id) {
            $this->db
                ->where('story_id', (int) $story_id)
                ->delete('game_choice');
        }

        foreach ($choices as $story_code => $items) {
            foreach ($items as $item) {
                $item['story_id'] = $story_ids[$story_code];
                $item['next_story_id'] = $item['next_story_code'] === null
                    ? null
                    : $story_ids[$item['next_story_code']];

                unset($item['next_story_code']);

                $this->db->insert('game_choice', $item);
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            echo "Seed gagal.\n";
            return;
        }

        echo "Seed game selesai.\n";
    }

    private function story_ids($codes)
    {
        $rows = $this->db
            ->select('id, kode')
            ->where_in('kode', $codes)
            ->get('game_story')
            ->result();

        $ids = [];

        foreach ($rows as $row) {
            $ids[$row->kode] = (int) $row->id;
        }

        return $ids;
    }

    private function stories()
    {
        return [
            'S001' => [
                'kode' => 'S001',
                'judul' => 'Awal Perkemahan',
                'narasi' => "Suara peluit terdengar di lapangan sekolah.\n\nPembina mengumumkan bahwa perkemahan akan dimulai minggu depan. Setiap regu harus memilih pemimpin.\n\nDika mendekat dan berkata, \"Kamu saja yang jadi pemimpin Regu Garuda. Kamu paling bisa diandalkan.\"\n\nKamu diam sejenak. Dalam hati ada dua dorongan: ingin berbuat sesuatu dan ingin diakui.\n\nApa alasanmu menerima peran ini?"
            ],
            'S002' => [
                'kode' => 'S002',
                'judul' => 'Memimpin Untuk Regu',
                'narasi' => "Kamu menerima peran itu karena ingin regu berjalan baik dan semua anggota merasa nyaman.\n\nPagi harinya guru bertanya, \"Kalau kamu jadi pemimpin regu, seperti apa kamu ingin memimpin?\"\n\nSemua mata tertuju padamu."
            ],
            'S003' => [
                'kode' => 'S003',
                'judul' => 'Memimpin Untuk Diakui',
                'narasi' => "Kamu menerima peran itu karena merasa kesempatan seperti ini jarang datang.\n\nAda rasa ingin menunjukkan kemampuan. Namun pertanyaan guru membuatmu berpikir kembali: pemimpin seperti apa yang sebenarnya ingin kamu jadi?"
            ],
            'S004' => [
                'kode' => 'S004',
                'judul' => 'Menunjukkan Arah',
                'narasi' => "Kamu menjawab bahwa pemimpin harus bisa menunjukkan arah dengan jelas supaya anggota yakin.\n\nGuru mengangguk, lalu menulis di papan: Ajining diri saka lathi.\n\nHarga diri seseorang terlihat dari ucapannya, terutama saat ia lelah atau tertekan."
            ],
            'S005' => [
                'kode' => 'S005',
                'judul' => 'Mau Mendengar',
                'narasi' => "Kamu menjawab bahwa pemimpin harus mau mendengar, karena tidak semua hal ia tahu sendiri.\n\nGuru mengangguk, lalu menulis di papan: Ajining diri saka lathi.\n\nHarga diri seseorang terlihat dari ucapannya, terutama saat ia lelah atau tertekan."
            ],
            'S006' => [
                'kode' => 'S006',
                'judul' => 'Tugas Pertama di Bumi Perkemahan',
                'narasi' => "Bus berhenti. Udara hutan terasa segar dan tenda-tenda mulai terlihat.\n\nPembina meminta setiap regu menempati area masing-masing. Rani teliti, Bimo mudah mencairkan suasana, dan Dika selalu punya ide cepat meskipun tidak selalu sesuai aturan.\n\nRegu Garuda perlu mendirikan tenda, memasak, dan menyiapkan logistik. Semua menunggu keputusan pertamamu sebagai pemimpin."
            ],
            'S007' => [
                'kode' => 'S007',
                'judul' => 'Tegangan Setelah Pembagian Tugas',
                'narasi' => "Setelah pembagian tugas, ada anggota yang mendapat tugas berat dan terlihat kurang senang.\n\nBeberapa saat kemudian, salah satu anggota berkata, \"Kamu ini terlalu banyak ngatur, tapi belum tentu tahu kondisi lapangan.\"\n\nSuasana menjadi tegang. Kamu harus menjaga ucapanmu."
            ],
            'S008' => [
                'kode' => 'S008',
                'judul' => 'Jaga Malam',
                'narasi' => "Angin mulai dingin. Kamu sadar memimpin bukan hanya memberi perintah, tetapi juga menghadapi respon orang lain.\n\nDi dekat api unggun, kamu melihat salah satu anggota regu tidak ikut jaga malam dan malah tidur diam-diam.\n\nDika berbisik, \"Biarkan saja, kasihan dia capek.\""
            ],
            'S009' => [
                'kode' => 'S009',
                'judul' => 'Menara Pionering dan Tenda Miring',
                'narasi' => "Keesokan paginya, Regu Garuda mengikuti tantangan pionering. Setelah beberapa kali percobaan, menara akhirnya berdiri tegak karena kerja sama anggota regu.\n\nNamun hari berikutnya, hujan deras membuat tenda regumu miring. Tali pancang terlepas dan beberapa perlengkapan basah.\n\nSemua panik dan mulai saling menyalahkan. Semua mata tertuju padamu."
            ],
            'S010' => [
                'kode' => 'S010',
                'judul' => 'Teka-teki Pos Ketiga',
                'narasi' => "Siang hari, Regu Garuda mengikuti lomba jelajah alam. Di Pos Ketiga, penjaga pos memberi teka-teki yang tidak mudah.\n\nWaktu berjalan. Regu lain mulai mengejar.\n\nDika berbisik, \"Aku tahu jawabannya,\" sambil menunjukkan secarik kertas. Itu jelas contekan dari regu depan."
            ],
            'S011' => [
                'kode' => 'S011',
                'judul' => 'Pujian untuk Regu Garuda',
                'narasi' => "Malam hari, pembina mengumumkan hasil sementara. Regu Garuda menjadi salah satu regu terbaik hari itu.\n\nBeberapa siswa memuji regumu. Dika tertawa bangga. Kamu mulai merasakan perasaan dihargai.\n\nDi dekat api unggun muncul pertanyaan: apakah aku memimpin untuk melayani atau untuk dipuji?"
            ],
            'S012' => [
                'kode' => 'S012',
                'judul' => 'Lembar Penilaian',
                'narasi' => "Hari terakhir perkemahan, panitia sedang merekap nilai. Dika datang tergesa dan menunjukkan lembar penilaian.\n\nAda kesalahan pencatatan. Jika diperbaiki apa adanya, regumu kalah tipis. Jika angka tertentu ditafsirkan sedikit berbeda, regumu bisa menjadi juara.\n\nDika menatapmu dan berkata, \"Tidak ada yang akan tahu.\""
            ],
            'S013' => [
                'kode' => 'S013',
                'judul' => 'Jelajah Malam Menuju Pos Elang',
                'narasi' => "Malam terakhir, Regu Garuda mendapat tugas jelajah malam menuju Pos Elang.\n\nJalur cukup gelap dan cuaca mulai berubah. Pembina mengingatkan bahwa pemimpin regu bertanggung jawab memastikan seluruh anggota kembali dengan selamat.\n\nDi sebuah percabangan jalan, Dika menunjuk ke kanan sementara anggota lain mengingat petunjuk dekat sungai. Semua mulai berbicara bersamaan."
            ],
            'S014' => [
                'kode' => 'S014',
                'judul' => 'Salah Jalan',
                'narasi' => "Beberapa waktu kemudian, tidak ada tanda pos dan tidak ada suara peserta lain. Rani mulai berkata, \"Kayaknya kita salah jalan.\"\n\nYang lain gelisah. Seseorang berkata, \"Tadi kan keputusan pemimpin.\"\n\nSemua diam dan melihatmu."
            ],
            'S015' => [
                'kode' => 'S015',
                'judul' => 'Bimo Cedera',
                'narasi' => "Perjalanan terasa semakin lama. Bimo sempat mencairkan suasana, tetapi tiba-tiba ia terpeleset dan pergelangan kakinya terkilir.\n\nSekarang regu menghadapi dua masalah: tersesat dan anggota cedera.\n\nDika berkata, \"Kalau kita tunggu dia, kita makin lama.\" Anggota lain menolak meninggalkan Bimo."
            ],
            'S016' => [
                'kode' => 'S016',
                'judul' => 'Ucapan di Tengah Hujan',
                'narasi' => "Hujan turun deras. Senter mulai redup dan jalur menjadi licin.\n\nBeberapa anggota mengeluh lelah, lapar, dan ingin pulang. Di tengah hujan, kamu teringat: Ajining diri saka lathi.\n\nHarga diri terlihat dari ucapan, bukan saat keadaan mudah, tetapi saat keadaan sulit."
            ],
            'S017' => [
                'kode' => 'S017',
                'judul' => 'Tanda Jalur yang Terlewat',
                'narasi' => "Rani menemukan tanda jalur. Ternyata kalian memang salah arah sejak awal.\n\nYang paling menyakitkan, petunjuk itu sebenarnya pernah disampaikan tetapi tidak diperhatikan.\n\nKini muncul pertanyaan besar: bagaimana kamu memandang kesalahan ini?"
            ],
            'S018' => [
                'kode' => 'S018',
                'judul' => 'Siapa Dirimu Setelah Perjalanan Ini?',
                'narasi' => "Menjelang dini hari, Regu Garuda akhirnya kembali. Basah, lelah, dan kotor, tetapi selamat.\n\nPembina tidak bertanya soal lomba atau nilai. Beliau bertanya, \"Bagaimana kalian memperlakukan satu sama lain saat tersesat?\"\n\nKamu mengingat semua keputusan selama kemah dan memahami bahwa pemimpin bukan orang yang paling hebat. Pemimpin adalah orang yang tetap menjaga nilai ketika keadaan tidak berpihak.\n\nPerkemahan berakhir, tetapi perjalanan menjadi manusia yang lebih baik baru saja dimulai."
            ],
        ];
    }

    private function choices()
    {
        return [
            'S001' => [
                [
                    'teks_pilihan' => 'Aku ingin regu ini bisa jalan dengan baik dan semua anggota nyaman.',
                    'next_story_code' => 'S002',
                    'skor_tanggungjawab' => 2,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 1,
                ],
                [
                    'teks_pilihan' => 'Kesempatan seperti ini jarang. Mungkin ini waktuku menunjukkan kemampuanku.',
                    'next_story_code' => 'S003',
                    'skor_tanggungjawab' => 0,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 2,
                ],
            ],
            'S002' => [
                [
                    'teks_pilihan' => 'Pemimpin harus bisa menunjukkan arah dengan jelas supaya anggota yakin.',
                    'next_story_code' => 'S004',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => 2,
                ],
                [
                    'teks_pilihan' => 'Pemimpin harus mau mendengar karena tidak semua hal dia tahu sendiri.',
                    'next_story_code' => 'S005',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 1,
                ],
            ],
            'S003' => [
                [
                    'teks_pilihan' => 'Pemimpin harus bisa menunjukkan arah dengan jelas supaya anggota yakin.',
                    'next_story_code' => 'S004',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => 2,
                ],
                [
                    'teks_pilihan' => 'Pemimpin harus mau mendengar karena tidak semua hal dia tahu sendiri.',
                    'next_story_code' => 'S005',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 1,
                ],
            ],
            'S004' => [
                [
                    'teks_pilihan' => 'Lanjut ke bumi perkemahan.',
                    'next_story_code' => 'S006',
                    'skor_tanggungjawab' => 0,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 0,
                ],
            ],
            'S005' => [
                [
                    'teks_pilihan' => 'Lanjut ke bumi perkemahan.',
                    'next_story_code' => 'S006',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 0,
                ],
            ],
            'S006' => [
                [
                    'teks_pilihan' => 'Kita bagi tugas cepat saja supaya langsung jalan.',
                    'next_story_code' => 'S007',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => 2,
                ],
                [
                    'teks_pilihan' => 'Kita diskusikan dulu siapa paling cocok di tiap tugas.',
                    'next_story_code' => 'S007',
                    'skor_tanggungjawab' => 2,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 1,
                ],
                [
                    'teks_pilihan' => 'Aku tentukan saja biar tidak lama.',
                    'next_story_code' => 'S007',
                    'skor_tanggungjawab' => 0,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => 2,
                ],
            ],
            'S007' => [
                [
                    'teks_pilihan' => 'Menanggapi langsung supaya posisi kamu tetap kuat.',
                    'next_story_code' => 'S008',
                    'skor_tanggungjawab' => 0,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => 1,
                ],
                [
                    'teks_pilihan' => 'Menjawab dengan tenang tanpa memperkeruh suasana.',
                    'next_story_code' => 'S008',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 2,
                ],
                [
                    'teks_pilihan' => 'Fokus ke pekerjaan dan tidak memperpanjang situasi.',
                    'next_story_code' => 'S008',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => 1,
                ],
            ],
            'S008' => [
                [
                    'teks_pilihan' => 'Memberi ruang agar dia mengatur dirinya sendiri.',
                    'next_story_code' => 'S009',
                    'skor_tanggungjawab' => 0,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => 0,
                ],
                [
                    'teks_pilihan' => 'Mengajak bicara secara langsung dan baik-baik.',
                    'next_story_code' => 'S009',
                    'skor_tanggungjawab' => 2,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 1,
                ],
                [
                    'teks_pilihan' => 'Membawa situasi ini ke pembina.',
                    'next_story_code' => 'S009',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 0,
                ],
            ],
            'S009' => [
                [
                    'teks_pilihan' => 'Kita perlu tahu dulu bagian mana yang menyebabkan masalah ini.',
                    'next_story_code' => 'S010',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 1,
                ],
                [
                    'teks_pilihan' => 'Sekarang bukan waktunya mencari siapa yang salah. Kita perbaiki dulu bersama.',
                    'next_story_code' => 'S010',
                    'skor_tanggungjawab' => 2,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 2,
                ],
                [
                    'teks_pilihan' => 'Coba masing-masing bereskan bagian yang menjadi tanggung jawabnya.',
                    'next_story_code' => 'S010',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => 1,
                ],
            ],
            'S010' => [
                [
                    'teks_pilihan' => 'Kita gunakan petunjuk itu. Yang penting regu tidak tertinggal.',
                    'next_story_code' => 'S011',
                    'skor_tanggungjawab' => 0,
                    'skor_kejujuran' => -2,
                    'skor_kepemimpinan' => 1,
                ],
                [
                    'teks_pilihan' => 'Kita coba selesaikan sendiri walaupun lebih lama.',
                    'next_story_code' => 'S011',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 2,
                    'skor_kepemimpinan' => 1,
                ],
                [
                    'teks_pilihan' => 'Kita pakai sedikit saja sebagai referensi.',
                    'next_story_code' => 'S011',
                    'skor_tanggungjawab' => 0,
                    'skor_kejujuran' => -1,
                    'skor_kepemimpinan' => 0,
                ],
            ],
            'S011' => [
                [
                    'teks_pilihan' => 'Ini hasil kerja keras yang memang layak diapresiasi.',
                    'next_story_code' => 'S012',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => 1,
                ],
                [
                    'teks_pilihan' => 'Semua regu hebat. Kita masih harus banyak belajar.',
                    'next_story_code' => 'S012',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 2,
                    'skor_kepemimpinan' => 1,
                ],
                [
                    'teks_pilihan' => 'Aku tidak ingin terlalu memikirkan pujian sekarang.',
                    'next_story_code' => 'S012',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 0,
                ],
            ],
            'S012' => [
                [
                    'teks_pilihan' => 'Mungkin perlu ada penyesuaian agar hasil lebih mencerminkan usaha regu.',
                    'next_story_code' => 'S013',
                    'skor_tanggungjawab' => 0,
                    'skor_kejujuran' => -2,
                    'skor_kepemimpinan' => 1,
                ],
                [
                    'teks_pilihan' => 'Biarkan hasil dicatat apa adanya.',
                    'next_story_code' => 'S013',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 2,
                    'skor_kepemimpinan' => 1,
                ],
                [
                    'teks_pilihan' => 'Aku tidak ingin terlibat dalam keputusan ini.',
                    'next_story_code' => 'S013',
                    'skor_tanggungjawab' => -1,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => -1,
                ],
            ],
            'S013' => [
                [
                    'teks_pilihan' => 'Kita ikuti jalur yang menurut mayoritas paling masuk akal.',
                    'next_story_code' => 'S014',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => 1,
                ],
                [
                    'teks_pilihan' => 'Kita berhenti sebentar dan memastikan kembali petunjuk yang ada.',
                    'next_story_code' => 'S014',
                    'skor_tanggungjawab' => 2,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 2,
                ],
                [
                    'teks_pilihan' => 'Kita harus segera bergerak sebelum semakin malam.',
                    'next_story_code' => 'S014',
                    'skor_tanggungjawab' => 0,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => 1,
                ],
            ],
            'S014' => [
                [
                    'teks_pilihan' => 'Kita fokus mencari solusi dulu. Menyalahkan tidak akan membantu.',
                    'next_story_code' => 'S015',
                    'skor_tanggungjawab' => 2,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 2,
                ],
                [
                    'teks_pilihan' => 'Aku juga mengambil keputusan berdasarkan informasi yang ada.',
                    'next_story_code' => 'S015',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 0,
                ],
                [
                    'teks_pilihan' => 'Mungkin memang ada yang kurang memperhatikan petunjuk tadi.',
                    'next_story_code' => 'S015',
                    'skor_tanggungjawab' => 0,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => -1,
                ],
            ],
            'S015' => [
                [
                    'teks_pilihan' => 'Kita sesuaikan langkah dan tetap bergerak bersama.',
                    'next_story_code' => 'S016',
                    'skor_tanggungjawab' => 2,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 1,
                ],
                [
                    'teks_pilihan' => 'Sebagian regu mencari bantuan, sebagian tetap menemani.',
                    'next_story_code' => 'S016',
                    'skor_tanggungjawab' => 2,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 2,
                ],
                [
                    'teks_pilihan' => 'Kita harus fokus mencapai tujuan terlebih dahulu.',
                    'next_story_code' => 'S016',
                    'skor_tanggungjawab' => -1,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => 0,
                ],
            ],
            'S016' => [
                [
                    'teks_pilihan' => 'Aku tahu ini berat. Tapi kita hadapi bersama.',
                    'next_story_code' => 'S017',
                    'skor_tanggungjawab' => 2,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 2,
                ],
                [
                    'teks_pilihan' => 'Kalau kita panik, keadaan akan semakin sulit.',
                    'next_story_code' => 'S017',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 1,
                ],
                [
                    'teks_pilihan' => 'Kalian harus lebih kuat dari ini.',
                    'next_story_code' => 'S017',
                    'skor_tanggungjawab' => 0,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => 0,
                ],
            ],
            'S017' => [
                [
                    'teks_pilihan' => 'Aku seharusnya lebih teliti. Kita belajar dari kesalahan ini.',
                    'next_story_code' => 'S018',
                    'skor_tanggungjawab' => 2,
                    'skor_kejujuran' => 2,
                    'skor_kepemimpinan' => 1,
                ],
                [
                    'teks_pilihan' => 'Kita semua punya bagian dalam keputusan tadi.',
                    'next_story_code' => 'S018',
                    'skor_tanggungjawab' => 1,
                    'skor_kejujuran' => 1,
                    'skor_kepemimpinan' => 1,
                ],
                [
                    'teks_pilihan' => 'Kalau petunjuk itu disampaikan lebih jelas, mungkin kita tidak tersesat.',
                    'next_story_code' => 'S018',
                    'skor_tanggungjawab' => 0,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => -1,
                ],
            ],
            'S018' => [
                [
                    'teks_pilihan' => 'Lihat hasil etika komunikasimu.',
                    'next_story_code' => null,
                    'skor_tanggungjawab' => 0,
                    'skor_kejujuran' => 0,
                    'skor_kepemimpinan' => 0,
                ],
            ],
        ];
    }
}
