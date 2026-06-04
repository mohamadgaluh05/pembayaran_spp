<?php
class Siswa extends CI_Controller {

    public function __construct(){
        parent::__construct();

        // CEK LOGIN SISWA
        if($this->session->userdata('role') != 'siswa'){
            redirect('auth');
        }

        // Load Midtrans
        require_once APPPATH . '../vendor/midtrans/midtrans-php/Midtrans.php';

        // Set konfigurasi Midtrans
        \Midtrans\Config::$serverKey = $this->config->item('midtrans_server_key');
        \Midtrans\Config::$isProduction = $this->config->item('midtrans_is_production');
        \Midtrans\Config::$isSanitized = $this->config->item('midtrans_sanitization');
        \Midtrans\Config::$is3ds = true;
    }

    /**
     * Helper method to render page with sidebar layout
     */
    private function render_page($view, $data = array(), $page_title = 'Dashboard')
    {
        $data['page_title'] = $page_title;
        $content = $this->load->view($view, $data, true);
        $data['content'] = $content;
        $this->load->view('template_siswa/layout_sidebar', $data);
    }

    private function ensure_pembayaran_schema()
    {
        $required_columns = [
            'order_id' => "VARCHAR(100) DEFAULT NULL",
            'bulan_dibayar' => "VARCHAR(20) DEFAULT NULL",
            'tahun_dibayar' => "YEAR DEFAULT NULL",
            'jumlah_bayar' => "INT(11) DEFAULT NULL",
            'metode_pembayaran' => "VARCHAR(50) DEFAULT NULL",
            'transaction_status' => "VARCHAR(50) DEFAULT NULL",
            'bukti' => "VARCHAR(255) DEFAULT NULL",
            'qr_string' => "TEXT DEFAULT NULL"
        ];

        foreach ($required_columns as $column => $definition) {
            $column_exists = $this->db->query("SHOW COLUMNS FROM pembayaran LIKE '" . $this->db->escape_str($column) . "'")->row();
            if (!$column_exists) {
                $this->db->query("ALTER TABLE pembayaran ADD COLUMN `$column` $definition");
            }
        }
    }

    public function index(){

        $nisn = $this->session->userdata('nisn');

        $this->db->select('siswa.*, kelas.nama_kelas AS kelas');
        $this->db->join('kelas', 'kelas.id_kelas = siswa.id_kelas', 'left');
        $data['siswa_login'] = $this->db->get_where('siswa', [
            'nisn' => $nisn
        ])->row();

        // Statistik pembayaran siswa
        $payment_summary = $this->db
            ->select('COUNT(*) AS count, SUM(jumlah_bayar) AS total')
            ->where('nisn', $nisn)
            ->where('status', 'Lunas')
            ->get('pembayaran')
            ->row();

        $data['total_payments'] = (int) ($payment_summary->count ?? 0);
        $data['total_paid'] = (int) ($payment_summary->total ?? 0);
        $data['pending_payments'] = (int) $this->db
            ->where('nisn', $nisn)
            ->where('status', 'Pending')
            ->count_all_results('pembayaran');

        $paid_months_result = $this->db
            ->select('bulan_dibayar')
            ->where('nisn', $nisn)
            ->where('status', 'Lunas')
            ->where('tahun_dibayar', date('Y'))
            ->get('pembayaran')
            ->result();

        $paid_months = [];
        foreach ($paid_months_result as $row) {
            $paid_months[] = $row->bulan_dibayar;
        }

        $month_order = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $data['paid_months_count'] = count($paid_months);
        $data['payment_progress'] = min(100, round(($data['paid_months_count'] / 12) * 100));

        $data['next_due_month'] = 'Semua bulan sudah dibayar';
        foreach ($month_order as $month) {
            if (!in_array($month, $paid_months)) {
                $data['next_due_month'] = $month . ' ' . date('Y');
                break;
            }
        }

        $this->render_page('siswa/dashboard', $data, 'Dashboard');
    }

    public function profile(){
        $nisn = $this->session->userdata('nisn');

        $this->db->select('siswa.*, kelas.nama_kelas AS kelas');
        $this->db->join('kelas', 'kelas.id_kelas = siswa.id_kelas', 'left');
        $data['siswa_login'] = $this->db->get_where('siswa', [
            'nisn' => $nisn
        ])->row();

        if($this->input->post('submit')){
            $update = [
                'nama' => $this->input->post('nama'),
                'alamat' => $this->input->post('alamat'),
                'no_telp' => $this->input->post('no_telp'),
            ];

            // Upload foto
            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path'] = './assets/foto/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size'] = 2048;
                $config['file_name'] = $nisn . '_' . time();

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('foto')) {
                    $upload_data = $this->upload->data();
                    $update['foto'] = $upload_data['file_name'];
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect('siswa/profile');
                    return;
                }
            }

            if($this->input->post('password')){
                $update['password'] = md5($this->input->post('password'));
            }

            $this->db->where('nisn', $nisn);
            $this->db->update('siswa', $update);

            $this->session->set_flashdata('success','Profil berhasil diperbarui.');
            redirect('siswa/profile');
            return;
        }

        $this->render_page('siswa/profile', $data, 'Profil Saya');
    }

    public function bayar(){
        $nisn = $this->session->userdata('nisn');

        if(!$nisn){
            redirect('auth');
            return;
        }

        // data siswa
        $this->db->select('siswa.*, kelas.nama_kelas AS kelas');
        $this->db->join('kelas', 'kelas.id_kelas = siswa.id_kelas', 'left');
        $data['siswa_login'] = $this->db->get_where('siswa', [
            'nisn' => $nisn
        ])->row();

        // Get biaya SPP global
        $biaya_spp = 50000; // default
        try {
            $check_table = $this->db->query("SHOW TABLES LIKE 'pembayaran_settings'")->result();
            if (!empty($check_table)) {
                $settings = $this->db->get('pembayaran_settings')->row();
                $biaya_spp = $settings->biaya_spp ?? 50000;
            }
        } catch (Exception $e) {
            // Use default if error
        }
        $data['biaya_spp'] = $biaya_spp;

        // riwayat pembayaran
        $data['pembayaran'] = $this->db->get_where('pembayaran', ['nisn' => $nisn])->result();

        // Get paid months
        $paid_months = [];
        foreach ($data['pembayaran'] as $p) {
            if ($p->status == 'Lunas') {
                $paid_months[] = $p->bulan_dibayar;
            }
        }
        $data['paid_months'] = $paid_months;

        // Ensure pembayaran schema has required QRIS/payment fields
        $this->ensure_pembayaran_schema();

        // Get QRIS settings from admin (dengan error handling)
        $data['pembayaran_settings'] = null;
        try {
            // Check if table exists
            $check_table = $this->db->query("SHOW TABLES LIKE 'pembayaran_settings'")->result();
            if (!empty($check_table)) {
                $data['pembayaran_settings'] = $this->db->get('pembayaran_settings')->row();
            }
        } catch (Exception $e) {
            // Table doesn't exist - ignore error, will use fallback in view
        }

        if($this->input->method() == 'post'){

            $bulan = $this->input->post('bulan');
            $tahun = date('Y');
            $metode = $this->input->post('metode_pembayaran');
            $jumlah = $this->input->post('jumlah');

            // VALIDASI metode
            if(empty($metode)){
                $this->session->set_flashdata('error', 'Pilih metode pembayaran terlebih dahulu!');
                redirect('siswa/bayar');
                return;
            }

            // cek sudah bayar
            $cek = $this->db->get_where('pembayaran',[
                'nisn' => $nisn,
                'bulan_dibayar' => $bulan,
                'tahun_dibayar' => $tahun
            ])->row();

            if($cek && $cek->status == 'Lunas'){
                $this->session->set_flashdata('error', 'Bulan ini sudah dibayar!');
                redirect('siswa/bayar');
                return;
            }

            // Generate unique order ID
            $order_id = 'SPP-' . $nisn . '-' . $bulan . '-' . $tahun . '-' . time();

            if($metode == 'QRIS' || $metode == 'Midtrans'){
                // Create Midtrans transaction
                $transaction_details = array(
                    'order_id' => $order_id,
                    'gross_amount' => (int)$jumlah,
                );

                $customer_details = array(
                    'first_name' => $data['siswa_login']->nama,
                    'email' => $data['siswa_login']->nisn . '@siswa.local', // dummy email
                    'phone' => $data['siswa_login']->no_telp ?? '081234567890',
                );

                $item_details = array(
                    array(
                        'id' => 'SPP-' . $bulan . '-' . $tahun,
                        'price' => (int)$jumlah,
                        'quantity' => 1,
                        'name' => 'SPP Bulan ' . $bulan . ' ' . $tahun,
                    ),
                );

                $transaction = array(
                    'transaction_details' => $transaction_details,
                    'customer_details' => $customer_details,
                    'item_details' => $item_details,
                );

                $serverKey = $this->config->item('midtrans_server_key');
                $clientKey = $this->config->item('midtrans_client_key');

                if (empty($serverKey) || strpos($serverKey, 'SB-Mid-server-Your-Server-Key') !== false || empty($clientKey) || strpos($clientKey, 'SB-Mid-client-Your-Client-Key') !== false) {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Midtrans belum dikonfigurasi. Set server key dan client key di application/config/config.php'
                    ]);
                    return;
                }

                try {
                    $snapToken = \Midtrans\Snap::getSnapToken($transaction);

                    // Save to database with pending status
                    $insert = [
                        'nisn' => $nisn,
                        'order_id' => $order_id,
                        'tgl_bayar' => date('Y-m-d H:i:s'),
                        'bulan_dibayar' => $bulan,
                        'tahun_dibayar' => $tahun,
                        'jumlah_bayar' => $jumlah,
                        'metode_pembayaran' => $metode,
                        'transaction_status' => 'pending',
                        'status' => 'Pending',
                        'qr_string' => $snapToken, // Store snap token
                    ];

                    if ($cek) {
                        $key = $this->db->field_exists('id_pembayaran', 'pembayaran') ? 'id_pembayaran' : 'id';
                        $this->db->where($key, $cek->{$key});
                        $this->db->update('pembayaran', $insert);
                    } else {
                        $this->db->insert('pembayaran', $insert);
                    }

                    // Return snap token for AJAX
                    echo json_encode([
                        'status' => 'success',
                        'snap_token' => $snapToken,
                        'order_id' => $order_id
                    ]);
                    return;

                } catch (Exception $e) {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Gagal membuat transaksi: ' . $e->getMessage()
                    ]);
                    return;
                }

            } else {
                // Manual payment with bukti upload
                $bukti_filename = '';
                if (!empty($_FILES['bukti']['name'])) {
                    $config['upload_path'] = './assets/bukti/';
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    $config['max_size'] = 2048;
                    $config['file_name'] = $nisn . '_' . $bulan . '_' . $tahun . '_' . time();

                    $this->load->library('upload', $config);

                    if ($this->upload->do_upload('bukti')) {
                        $upload_data = $this->upload->data();
                        $bukti_filename = $upload_data['file_name'];
                    } else {
                        $this->session->set_flashdata('error', $this->upload->display_errors());
                        redirect('siswa/bayar');
                        return;
                    }
                } else {
                    $this->session->set_flashdata('error', 'Bukti pembayaran wajib diupload!');
                    redirect('siswa/bayar');
                    return;
                }

                // simpan data
                $insert = [
                    'nisn' => $nisn,
                    'order_id' => $order_id,
                    'tgl_bayar' => date('Y-m-d H:i:s'),
                    'bulan_dibayar' => $bulan,
                    'tahun_dibayar' => $tahun,
                    'jumlah_bayar' => $jumlah,
                    'metode_pembayaran' => $metode,
                    'bukti' => $bukti_filename,
                    'status' => 'Pending'
                ];

                if ($cek) {
                    $key = $this->db->field_exists('id_pembayaran', 'pembayaran') ? 'id_pembayaran' : 'id';
                    $this->db->where($key, $cek->{$key});
                    $this->db->update('pembayaran', $insert);
                } else {
                    $this->db->insert('pembayaran', $insert);
                }

                $this->session->set_flashdata('success', 'Pembayaran berhasil dikirim, menunggu verifikasi admin.');
                redirect('siswa/bayar');
            }
        }

        $this->render_page('siswa/bayar', $data, 'Bayar SPP');
    }

    public function confirm_gateway()
    {
        if ($this->input->method() !== 'post') {
            show_error('Invalid request method', 405);
            return;
        }

        $this->output->set_content_type('application/json');

        $order_id = $this->input->post('order_id');
        $transaction_status = $this->input->post('transaction_status') ?? 'settlement';
        $payment_type = $this->input->post('payment_type') ?? 'qris';
        $nisn = $this->session->userdata('nisn');

        if (!$order_id || !$nisn) {
            echo json_encode(['status' => 'error', 'message' => 'Order ID atau session tidak valid']);
            return;
        }

        $pembayaran = $this->db->get_where('pembayaran', ['order_id' => $order_id, 'nisn' => $nisn])->row();

        if (!$pembayaran) {
            echo json_encode(['status' => 'error', 'message' => 'Transaksi tidak ditemukan']);
            return;
        }

        $update_data = [
            'transaction_status' => $transaction_status,
            'metode_pembayaran' => $payment_type,
        ];

        if (in_array($transaction_status, ['settlement', 'capture', 'success', 'pending'], true)) {
            $update_data['status'] = 'Pending';
        } elseif (in_array($transaction_status, ['deny', 'cancel', 'expire', 'failure'], true)) {
            $update_data['status'] = 'Gagal';
        }

        $key = $this->db->field_exists('id_pembayaran', 'pembayaran') ? 'id_pembayaran' : 'id';
        $this->db->where($key, $pembayaran->{$key});
        $this->db->update('pembayaran', $update_data);

        echo json_encode(['status' => 'success']);
    }

    // =========================================================
    // KEGIATAN SISWA
    // =========================================================

    private function ensure_kegiatan_schema()
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `kegiatan` (
                `id_kegiatan` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                `nama_kegiatan` VARCHAR(255) NOT NULL,
                `deskripsi` TEXT DEFAULT NULL,
                `tanggal_mulai` DATE DEFAULT NULL,
                `tanggal_selesai` DATE DEFAULT NULL,
                `batas_bayar` DATE DEFAULT NULL,
                `biaya` INT(11) NOT NULL DEFAULT 0,
                `status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
                `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `pembayaran_kegiatan` (
                `id_pembayaran_kegiatan` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                `id_kegiatan` INT(11) NOT NULL,
                `nisn` VARCHAR(50) NOT NULL,
                `tgl_bayar` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `jumlah_bayar` INT(11) NOT NULL,
                `metode_pembayaran` VARCHAR(50) DEFAULT NULL,
                `bukti` VARCHAR(255) DEFAULT NULL,
                `status` VARCHAR(30) NOT NULL DEFAULT 'Pending',
                KEY `fk_kg` (`id_kegiatan`),
                KEY `fk_nisn` (`nisn`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    public function kegiatan()
    {
        $this->ensure_kegiatan_schema();

        $nisn = $this->session->userdata('nisn');

        // Siswa data
        $this->db->select('siswa.*, kelas.nama_kelas AS kelas');
        $this->db->join('kelas', 'kelas.id_kelas = siswa.id_kelas', 'left');
        $data['siswa_login'] = $this->db->get_where('siswa', ['nisn' => $nisn])->row();

        // All active kegiatan
        $data['kegiatan'] = $this->db
            ->where('status', 'aktif')
            ->order_by('created_at', 'DESC')
            ->get('kegiatan')
            ->result();

        // Riwayat bayar siswa ini untuk semua kegiatan
        $data['riwayat_bayar'] = $this->db
            ->where('nisn', $nisn)
            ->get('pembayaran_kegiatan')
            ->result();

        // Payment settings (for bank info)
        $data['pembayaran_settings'] = null;
        try {
            $check = $this->db->query("SHOW TABLES LIKE 'pembayaran_settings'")->result();
            if (!empty($check)) {
                $data['pembayaran_settings'] = $this->db->get('pembayaran_settings')->row();
            }
        } catch (Exception $e) {}

        $this->render_page('siswa/kegiatan', $data, 'Kegiatan Sekolah');
    }

    public function bayar_kegiatan()
    {
        $this->ensure_kegiatan_schema();

        if ($this->input->method() !== 'post') {
            redirect('siswa/kegiatan');
            return;
        }

        $nisn        = $this->session->userdata('nisn');
        $id_kegiatan = (int)$this->input->post('id_kegiatan');
        $metode      = $this->input->post('metode_pembayaran');

        if (!$nisn || !$id_kegiatan) {
            $this->session->set_flashdata('error', 'Data tidak valid.');
            redirect('siswa/kegiatan');
            return;
        }

        // Ambil data kegiatan
        $kegiatan = $this->db->get_where('kegiatan', [
            'id_kegiatan' => $id_kegiatan,
            'status'      => 'aktif'
        ])->row();

        if (!$kegiatan) {
            $this->session->set_flashdata('error', 'Kegiatan tidak ditemukan atau sudah tidak aktif.');
            redirect('siswa/kegiatan');
            return;
        }

        // Cek batas bayar
        if ($kegiatan->batas_bayar && strtotime($kegiatan->batas_bayar) < strtotime(date('Y-m-d'))) {
            $this->session->set_flashdata('error', 'Batas waktu pembayaran sudah habis.');
            redirect('siswa/kegiatan');
            return;
        }

        // Cek apakah sudah bayar (Lunas)
        $cek = $this->db->get_where('pembayaran_kegiatan', [
            'nisn'        => $nisn,
            'id_kegiatan' => $id_kegiatan,
            'status'      => 'Lunas'
        ])->row();

        if ($cek) {
            $this->session->set_flashdata('error', 'Kamu sudah melunasi kegiatan ini.');
            redirect('siswa/kegiatan');
            return;
        }

        // Cek apakah sudah ada yang pending
        $cek_pending = $this->db->get_where('pembayaran_kegiatan', [
            'nisn'        => $nisn,
            'id_kegiatan' => $id_kegiatan,
            'status'      => 'Pending'
        ])->row();

        if ($cek_pending) {
            $this->session->set_flashdata('error', 'Pembayaran kamu sedang menunggu verifikasi admin.');
            redirect('siswa/kegiatan');
            return;
        }

        // Upload bukti
        $bukti_filename = '';
        if (!empty($_FILES['bukti']['name'])) {
            // Pastikan folder ada
            if (!is_dir('./assets/bukti/')) {
                mkdir('./assets/bukti/', 0755, true);
            }

            $config['upload_path']   = './assets/bukti/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 2048;
            $config['file_name']     = 'kegiatan_' . $nisn . '_' . $id_kegiatan . '_' . time();

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('bukti')) {
                $upload_data    = $this->upload->data();
                $bukti_filename = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Gagal upload bukti: ' . $this->upload->display_errors('', ''));
                redirect('siswa/kegiatan');
                return;
            }
        } else {
            $this->session->set_flashdata('error', 'Bukti pembayaran wajib diupload.');
            redirect('siswa/kegiatan');
            return;
        }

        // Simpan ke database
        $this->db->insert('pembayaran_kegiatan', [
            'id_kegiatan'      => $id_kegiatan,
            'nisn'             => $nisn,
            'tgl_bayar'        => date('Y-m-d H:i:s'),
            'jumlah_bayar'     => $kegiatan->biaya,
            'metode_pembayaran'=> $metode,
            'bukti'            => $bukti_filename,
            'status'           => 'Pending',
        ]);

        $this->session->set_flashdata('success', 'Pembayaran kegiatan berhasil dikirim! Menunggu verifikasi dari admin.');
        redirect('siswa/kegiatan');
    }

    public function cetak_bukti_kegiatan($id_pembayaran_kegiatan)
    {
        $this->ensure_kegiatan_schema();

        $nisn = $this->session->userdata('nisn');

        // Ambil data pembayaran dengan join kegiatan dan siswa
        $this->db->select('
            pembayaran_kegiatan.*,
            kegiatan.nama_kegiatan,
            kegiatan.deskripsi AS deskripsi_kegiatan,
            kegiatan.tanggal_mulai,
            kegiatan.tanggal_selesai,
            siswa.nama AS nama_siswa,
            siswa.nisn AS nisn_siswa,
            siswa.nis,
            kelas.nama_kelas
        ');
        $this->db->from('pembayaran_kegiatan');
        $this->db->join('kegiatan', 'kegiatan.id_kegiatan = pembayaran_kegiatan.id_kegiatan', 'left');
        $this->db->join('siswa', 'siswa.nisn = pembayaran_kegiatan.nisn', 'left');
        $this->db->join('kelas', 'kelas.id_kelas = siswa.id_kelas', 'left');
        $this->db->where('pembayaran_kegiatan.id_pembayaran_kegiatan', $id_pembayaran_kegiatan);
        $this->db->where('pembayaran_kegiatan.nisn', $nisn);
        $data['pembayaran'] = $this->db->get()->row();

        if (!$data['pembayaran']) {
            $this->session->set_flashdata('error', 'Bukti pembayaran tidak ditemukan atau belum diverifikasi.');
            redirect('siswa/kegiatan');
            return;
        }

        // Hanya boleh cetak jika status Lunas
        if ($data['pembayaran']->status !== 'Lunas') {
            $this->session->set_flashdata('error', 'Bukti pembayaran hanya tersedia setelah diverifikasi oleh admin.');
            redirect('siswa/kegiatan');
            return;
        }

        // Info sekolah / settings
        $data['pembayaran_settings'] = null;
        try {
            $check = $this->db->query("SHOW TABLES LIKE 'pembayaran_settings'")->result();
            if (!empty($check)) {
                $data['pembayaran_settings'] = $this->db->get('pembayaran_settings')->row();
            }
        } catch (Exception $e) {}

        // Generate nomor bukti unik
        $data['nomor_bukti'] = 'BKT-KEG-' . strtoupper(substr($nisn, -4)) . '-' . $id_pembayaran_kegiatan . '-' . date('Ymd', strtotime($data['pembayaran']->tgl_bayar));

        // Render halaman cetak tanpa sidebar (full page)
        $this->load->view('siswa/cetak_bukti_kegiatan', $data);
    }

    // =====================================================
    // INFORMASI UJIAN (View Only)
    // =====================================================

    private function ensure_ujian_schema()
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `informasi_ujian` (
                `id_ujian` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                `judul` VARCHAR(255) NOT NULL,
                `mata_pelajaran` VARCHAR(100) DEFAULT NULL,
                `jenis_ujian` VARCHAR(100) DEFAULT NULL,
                `kelas_target` VARCHAR(255) DEFAULT NULL,
                `tanggal_mulai` DATE DEFAULT NULL,
                `tanggal_selesai` DATE DEFAULT NULL,
                `jam_mulai` TIME DEFAULT NULL,
                `jam_selesai` TIME DEFAULT NULL,
                `lokasi` VARCHAR(255) DEFAULT NULL,
                `deskripsi` TEXT DEFAULT NULL,
                `materi` TEXT DEFAULT NULL,
                `status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
                `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    public function informasi_ujian()
    {
        $this->ensure_ujian_schema();

        $nisn = $this->session->userdata('nisn');

        // Ambil data siswa & kelas
        $this->db->select('siswa.*, kelas.nama_kelas AS kelas');
        $this->db->join('kelas', 'kelas.id_kelas = siswa.id_kelas', 'left');
        $data['siswa_login'] = $this->db->get_where('siswa', ['nisn' => $nisn])->row();

        $nama_kelas = $data['siswa_login']->kelas ?? '';

        // Ambil informasi ujian yang aktif dan relevan untuk kelas siswa ini
        $this->db->where('status', 'aktif');
        $this->db->order_by('tanggal_mulai', 'ASC');
        $semua_ujian = $this->db->get('informasi_ujian')->result();

        // Filter: tampilkan jika kelas_target = 'Semua Kelas' atau mengandung nama kelas siswa
        $data['ujian'] = [];
        foreach ($semua_ujian as $u) {
            if ($u->kelas_target === 'Semua Kelas' || empty($u->kelas_target)) {
                $data['ujian'][] = $u;
            } else {
                $targets = array_map('trim', explode(',', $u->kelas_target));
                if (in_array($nama_kelas, $targets)) {
                    $data['ujian'][] = $u;
                }
            }
        }

        $this->render_page('siswa/informasi_ujian', $data, 'Informasi Ujian');
    }

    // =====================================================
    // END INFORMASI UJIAN
    // =====================================================
}