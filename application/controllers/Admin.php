<?php
class Admin extends CI_Controller {

    public function __construct(){
        parent::__construct();

        // CEK LOGIN
        if($this->session->userdata('role') != 'admin'){
            redirect('auth');
        }
    }

    /**
     * Helper method to render page with sidebar layout
     */
    private function render_page($view, $data = array(), $page_title = 'Dashboard')
    {
        $data['page_title'] = $page_title;
        $content = $this->load->view($view, $data, true);
        $data['content'] = $content;
        $this->load->view('template_admin/layout_sidebar', $data);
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

        // Ensure biaya_spp column exists in pembayaran_settings table
        $biaya_exists = $this->db->query("SHOW COLUMNS FROM pembayaran_settings LIKE 'biaya_spp'")->row();
        if (!$biaya_exists) {
            $this->db->query("ALTER TABLE pembayaran_settings ADD COLUMN `biaya_spp` INT(11) DEFAULT 50000");
        }
    }

    public function index()
{
    // Ensure pembayaran schema exists for admin reports
    $this->ensure_pembayaran_schema();

    // TOTAL DATA
    $data['total_siswa'] = $this->db->count_all('siswa');
    $data['total_kelas'] = $this->db->count_all('kelas');

    // TOTAL PEMASUKAN
    $this->db->select_sum('jumlah_bayar');
    $data['total_pemasukan'] = $this->db->get('pembayaran')->row()->jumlah_bayar ?? 0;

    // COUNT PEMBAYARAN BY STATUS
    $this->db->where('status', 'Lunas');
    $data['pembayaran_lunas'] = $this->db->count_all_results('pembayaran');

    $this->db->where('status', 'Pending');
    $data['belum_lunas'] = $this->db->count_all_results('pembayaran');

    $this->db->where('status', 'Gagal');
    $data['tunggakan'] = $this->db->count_all_results('pembayaran');

    // DATA GRAFIK
    $query = $this->db->query("
        SELECT bulan_dibayar, SUM(jumlah_bayar) as total
        FROM pembayaran
        GROUP BY bulan_dibayar
    ");

    $data['bulan'] = [];
    $data['total'] = [];

    foreach ($query->result() as $row) {
        $data['bulan'][] = $row->bulan_dibayar;
        $data['total'][] = (int)$row->total;
    }

    // GET RECENT PAYMENTS
    $this->db->select('pembayaran.*, siswa.nama, siswa.nisn, kelas.nama_kelas as kelas');
    $this->db->from('pembayaran');
    $this->db->join('siswa', 'siswa.nisn = pembayaran.nisn', 'left');
    $this->db->join('kelas', 'kelas.id_kelas = siswa.id_kelas', 'left');
    $this->db->order_by('pembayaran.tgl_bayar', 'DESC');
    $this->db->limit(5);
    $data['pembayaran_terbaru'] = $this->db->get()->result();

    $this->render_page('admin/dashboard', $data, 'Dashboard');
}

    public function pembayaran(){
        // Ensure pembayaran schema exists for admin list
        $this->ensure_pembayaran_schema();

        // Tampilkan semua data pembayaran dengan informasi siswa
        $this->db->select('pembayaran.*, siswa.nama, kelas.nama_kelas as kelas');
        if (!$this->db->field_exists('id_pembayaran', 'pembayaran')) {
            $this->db->select('pembayaran.id AS id_pembayaran', false);
        }
        $this->db->from('pembayaran');
        $this->db->join('siswa', 'siswa.nisn = pembayaran.nisn', 'left');
        $this->db->join('kelas', 'kelas.id_kelas = siswa.id_kelas', 'left');

        // Filter based on search, status, and month
        $month_year = $this->input->get('month_year');
        $start_date = $this->input->get('start_date');
        $end_date = $this->input->get('end_date');

        if ($this->input->get('q')) {
            $this->db->group_start();
            $this->db->like('siswa.nama', $this->input->get('q'));
            $this->db->or_like('siswa.nisn', $this->input->get('q'));
            $this->db->group_end();
        }

        if ($this->input->get('status')) {
            $this->db->where('pembayaran.status', $this->input->get('status'));
        }

        if ($this->input->get('verifikasi')) {
            if ($this->input->get('verifikasi') === 'menunggu') {
                $this->db->where('pembayaran.status', 'Pending');
            } elseif ($this->input->get('verifikasi') === 'terverifikasi') {
                $this->db->where('pembayaran.status', 'Lunas');
            }
        }

        if ($this->input->get('kelas')) {
            $this->db->where('kelas.id_kelas', $this->input->get('kelas'));
        }

        if ($month_year) {
            list($year, $month) = explode('-', $month_year);
            $bulan_names = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];
            $selected_month = $bulan_names[(int)$month] ?? null;
            if ($selected_month) {
                $this->db->where('pembayaran.bulan_dibayar', $selected_month);
                $this->db->where('pembayaran.tahun_dibayar', $year);
            }
        }

        if ($start_date) {
            $this->db->where('DATE(pembayaran.tgl_bayar) >=', $start_date);
        }

        if ($end_date) {
            $this->db->where('DATE(pembayaran.tgl_bayar) <=', $end_date);
        }

        $this->db->order_by('pembayaran.tgl_bayar', 'DESC');

        $data['pembayaran'] = $this->db->get()->result();
        $data['filter_q'] = $this->input->get('q');
        $data['filter_status'] = $this->input->get('status');
        $data['filter_verifikasi'] = $this->input->get('verifikasi');
        $data['filter_month_year'] = $month_year;
        $data['filter_kelas'] = $this->input->get('kelas');
        $data['filter_start_date'] = $start_date;
        $data['filter_end_date'] = $end_date;
        $data['kelas_list'] = $this->db->get('kelas')->result();

        $this->render_page('admin/pembayaran', $data, 'Data Pembayaran');
    }

    public function tambah_pembayaran()
    {
        $this->ensure_pembayaran_schema();

        // Ambil biaya SPP default
        $biaya_spp = 50000;
        $check = $this->db->query("SHOW TABLES LIKE 'pembayaran_settings'")->result();
        if (!empty($check)) {
            $settings = $this->db->get('pembayaran_settings')->row();
            $biaya_spp = $settings->biaya_spp ?? 50000;
        }

        // Ambil daftar siswa
        $this->db->select('siswa.nisn, siswa.nama, kelas.nama_kelas');
        $this->db->from('siswa');
        $this->db->join('kelas', 'kelas.id_kelas = siswa.id_kelas', 'left');
        $this->db->order_by('siswa.nama', 'ASC');
        $data['siswa_list'] = $this->db->get()->result();
        $data['biaya_spp']  = $biaya_spp;

        if (isset($_POST['submit'])) {
            $nisn       = $this->input->post('nisn');
            $bulan      = $this->input->post('bulan_dibayar');
            $tahun      = $this->input->post('tahun_dibayar');
            $jumlah     = (int)$this->input->post('jumlah_bayar');
            $metode     = $this->input->post('metode_pembayaran');
            $tgl_bayar  = $this->input->post('tgl_bayar');

            // Validasi input
            if (!$nisn || !$bulan || !$tahun || !$jumlah || !$metode || !$tgl_bayar) {
                $this->session->set_flashdata('error', 'Semua field wajib diisi.');
                redirect('admin/tambah_pembayaran');
                return;
            }

            // Cek duplikasi: sudah bayar bulan ini?
            $cek = $this->db->get_where('pembayaran', [
                'nisn'          => $nisn,
                'bulan_dibayar' => $bulan,
                'tahun_dibayar' => $tahun,
                'status'        => 'Lunas'
            ])->row();

            if ($cek) {
                $this->session->set_flashdata('error', 'Siswa ini sudah memiliki pembayaran Lunas untuk bulan ' . $bulan . ' ' . $tahun . '.');
                redirect('admin/tambah_pembayaran');
                return;
            }

            // Generate order ID
            $order_id = 'CASH-' . $nisn . '-' . strtoupper(substr($bulan, 0, 3)) . '-' . $tahun . '-' . time();

            // Insert pembayaran, langsung Lunas karena cash di sekolah
            $this->db->insert('pembayaran', [
                'nisn'               => $nisn,
                'order_id'           => $order_id,
                'tgl_bayar'          => $tgl_bayar . ' ' . date('H:i:s'),
                'bulan_dibayar'      => $bulan,
                'tahun_dibayar'      => $tahun,
                'jumlah_bayar'       => $jumlah,
                'metode_pembayaran'  => $metode,
                'transaction_status' => 'settlement',
                'status'             => 'Lunas',
            ]);

            $this->session->set_flashdata('success', 'Pembayaran SPP berhasil ditambahkan dan otomatis terverifikasi Lunas.');
            redirect('admin/pembayaran');
        }

        $this->render_page('admin/tambah_pembayaran', $data, 'Tambah Pembayaran');
    }

    public function laporan_pembayaran_bulanan()
    {
        $this->ensure_pembayaran_schema();

        $start_month = $this->input->get('start_month');
        $end_month = $this->input->get('end_month');
        
        if (!$start_month) {
            $start_month = date('Y-m');
        }
        if (!$end_month) {
            $end_month = date('Y-m');
        }

        $report_type = $this->input->get('report_type');
        if (!in_array($report_type, ['perkelas', 'semua'], true)) {
            $report_type = 'perkelas';
        }

        $selected_kelas = null;
        if ($report_type === 'perkelas') {
            $selected_kelas = $this->input->get('kelas');
        }

        // Mapping month numbers to Indonesian month names
        $bulan_indonesia = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        // Get all months in range
        $months_in_range = [];
        $start_year_months = [];
        $end_year_months = [];
        $start_year = (int)substr($start_month, 0, 4);
        $start_month_num = (int)substr($start_month, 5, 2);
        $end_year = (int)substr($end_month, 0, 4);
        $end_month_num = (int)substr($end_month, 5, 2);
        
        $current_year = $start_year;
        $current_month = $start_month_num;
        
        while ($current_year < $end_year || ($current_year == $end_year && $current_month <= $end_month_num)) {
            $month_name = $bulan_indonesia[$current_month];
            $months_in_range[] = $month_name;
            if ($current_year === $start_year) {
                $start_year_months[] = $month_name;
            }
            if ($current_year === $end_year) {
                $end_year_months[] = $month_name;
            }
            $current_month++;
            if ($current_month > 12) {
                $current_month = 1;
                $current_year++;
            }
        }

        // Query data for preview
        $this->db->select('pembayaran.*, siswa.nama AS siswa_nama, siswa.nisn AS siswa_nisn, kelas.nama_kelas AS kelas_nama');
        $this->db->from('pembayaran');
        $this->db->join('siswa', 'siswa.nisn = pembayaran.nisn', 'left');
        $this->db->join('kelas', 'kelas.id_kelas = siswa.id_kelas', 'left');
        $this->db->group_start();
        if ($start_year === $end_year) {
            $this->db->where('pembayaran.tahun_dibayar', $start_year);
            $this->db->where_in('pembayaran.bulan_dibayar', $months_in_range);
        } else {
            $this->db->group_start();
            $this->db->where('pembayaran.tahun_dibayar', $start_year);
            $this->db->where_in('pembayaran.bulan_dibayar', $start_year_months);
            $this->db->group_end();

            $this->db->or_group_start();
            $this->db->where('pembayaran.tahun_dibayar', $end_year);
            $this->db->where_in('pembayaran.bulan_dibayar', $end_year_months);
            $this->db->group_end();

            if ($end_year > $start_year + 1) {
                $this->db->or_group_start();
                $this->db->where('pembayaran.tahun_dibayar >', $start_year);
                $this->db->where('pembayaran.tahun_dibayar <', $end_year);
                $this->db->group_end();
            }
        }
        $this->db->group_end();
        
        // Apply kelas filter for perkelas report
        if ($report_type === 'perkelas' && $selected_kelas) {
            $this->db->where('siswa.id_kelas', $selected_kelas);
        }
        
        $this->db->order_by('kelas.nama_kelas', 'ASC');
        $this->db->order_by('siswa.nama', 'ASC');
        $this->db->order_by('pembayaran.tgl_bayar', 'ASC');
        $report_data = $this->db->get()->result();

        $month_total = 0;
        $report_class_totals = [];
        foreach ($report_data as $row) {
            $month_total += (int)$row->jumlah_bayar;
            $class_name = $row->kelas_nama ?? 'Tanpa Kelas';
            if (!isset($report_class_totals[$class_name])) {
                $report_class_totals[$class_name] = 0;
            }
            $report_class_totals[$class_name] += (int)$row->jumlah_bayar;
        }
        if (!empty($report_class_totals)) {
            ksort($report_class_totals);
        }

        $data['start_month'] = $start_month;
        $data['end_month'] = $end_month;
        $data['report_type'] = $report_type;
        $data['report_data'] = $report_data;
        $data['report_class_totals'] = $report_class_totals;
        $data['month_total'] = $month_total;
        $data['selected_kelas'] = $selected_kelas;
        $data['kelas_list'] = $this->db->get('kelas')->result();

        $this->render_page('admin/laporan_pembayaran_bulanan', $data, 'Laporan');
    }

    public function laporan_pembayaran_bulanan_excel()
    {
        $this->ensure_pembayaran_schema();

        $start_month = $this->input->get('start_month');
        $end_month = $this->input->get('end_month');
        
        if (!$start_month) {
            $start_month = date('Y-m');
        }
        if (!$end_month) {
            $end_month = date('Y-m');
        }

        $report_type = $this->input->get('report_type');
        if (!in_array($report_type, ['perkelas', 'semua'], true)) {
            $report_type = 'perkelas';
        }

        $selected_kelas = null;
        if ($report_type === 'perkelas') {
            $selected_kelas = $this->input->get('kelas');
        }

        // Mapping month numbers to Indonesian month names
        $bulan_indonesia = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        // Get all months in range
        $months_in_range = [];
        $start_year_months = [];
        $end_year_months = [];
        $start_year = (int)substr($start_month, 0, 4);
        $start_month_num = (int)substr($start_month, 5, 2);
        $end_year = (int)substr($end_month, 0, 4);
        $end_month_num = (int)substr($end_month, 5, 2);
        
        $current_year = $start_year;
        $current_month = $start_month_num;
        
        while ($current_year < $end_year || ($current_year == $end_year && $current_month <= $end_month_num)) {
            $month_name = $bulan_indonesia[$current_month];
            $months_in_range[] = $month_name;
            if ($current_year === $start_year) {
                $start_year_months[] = $month_name;
            }
            if ($current_year === $end_year) {
                $end_year_months[] = $month_name;
            }
            $current_month++;
            if ($current_month > 12) {
                $current_month = 1;
                $current_year++;
            }
        }

        $this->db->select('pembayaran.*, siswa.nama AS siswa_nama, siswa.nisn AS siswa_nisn, kelas.nama_kelas AS kelas_nama');
        $this->db->from('pembayaran');
        $this->db->join('siswa', 'siswa.nisn = pembayaran.nisn', 'left');
        $this->db->join('kelas', 'kelas.id_kelas = siswa.id_kelas', 'left');
        $this->db->group_start();
        if ($start_year === $end_year) {
            $this->db->where('pembayaran.tahun_dibayar', $start_year);
            $this->db->where_in('pembayaran.bulan_dibayar', $months_in_range);
        } else {
            $this->db->group_start();
            $this->db->where('pembayaran.tahun_dibayar', $start_year);
            $this->db->where_in('pembayaran.bulan_dibayar', $start_year_months);
            $this->db->group_end();

            $this->db->or_group_start();
            $this->db->where('pembayaran.tahun_dibayar', $end_year);
            $this->db->where_in('pembayaran.bulan_dibayar', $end_year_months);
            $this->db->group_end();

            if ($end_year > $start_year + 1) {
                $this->db->or_group_start();
                $this->db->where('pembayaran.tahun_dibayar >', $start_year);
                $this->db->where('pembayaran.tahun_dibayar <', $end_year);
                $this->db->group_end();
            }
        }
        $this->db->group_end();
        
        // Apply kelas filter for perkelas export
        if ($report_type === 'perkelas' && $selected_kelas) {
            $this->db->where('siswa.id_kelas', $selected_kelas);
        }
        
        $this->db->order_by('kelas.nama_kelas', 'ASC');
        $this->db->order_by('siswa.nama', 'ASC');
        $this->db->order_by('pembayaran.tgl_bayar', 'ASC');
        $report_data = $this->db->get()->result();


        $filename = 'laporan_pembayaran_' . $start_month . '_to_' . $end_month . '_' . $report_type . '.xls';
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo "<html><head><meta http-equiv=\"Content-Type\" content=\"text/html; charset=UTF-8\" /></head><body>";

        if ($report_type === 'perkelas') {
            $class_data = [];
            foreach ($report_data as $row) {
                $class_name = $row->kelas_nama ?? 'Tanpa Kelas';
                if (!isset($class_data[$class_name])) {
                    $class_data[$class_name] = [];
                }
                $class_data[$class_name][] = $row;
            }

            echo "<table border=1><tr><th>Kelas</th><th>NISN</th><th>Nama Siswa</th><th>Bulan</th><th>Tahun</th><th>Metode</th><th>Status</th><th>Tanggal Bayar</th><th>Jumlah Pembayaran</th></tr>";
            $overall_total = 0;
            if (!empty($class_data)) {
                ksort($class_data);
                foreach ($class_data as $kelas => $students) {
                    $class_subtotal = 0;
                    $first_row = true;
                    foreach ($students as $row) {
                        $class_subtotal += (int)$row->jumlah_bayar;
                        $overall_total += (int)$row->jumlah_bayar;
                        echo '<tr>';
                        if ($first_row) {
                            echo '<td>' . htmlspecialchars($kelas, ENT_QUOTES) . '</td>';
                            $first_row = false;
                        } else {
                            echo '<td></td>';
                        }
                        echo '<td>' . htmlspecialchars($row->siswa_nisn ?? '-', ENT_QUOTES) . '</td>';
                        echo '<td>' . htmlspecialchars($row->siswa_nama ?? '-', ENT_QUOTES) . '</td>';
                        echo '<td>' . htmlspecialchars($row->bulan_dibayar ?? '-', ENT_QUOTES) . '</td>';
                        echo '<td>' . htmlspecialchars($row->tahun_dibayar ?? '-', ENT_QUOTES) . '</td>';
                        echo '<td>' . htmlspecialchars($row->metode_pembayaran ?? '-', ENT_QUOTES) . '</td>';
                        echo '<td>' . htmlspecialchars($row->status ?? '-', ENT_QUOTES) . '</td>';
                        echo '<td>' . htmlspecialchars($row->tgl_bayar ?? '-', ENT_QUOTES) . '</td>';
                        echo '<td>' . number_format($row->jumlah_bayar ?? 0, 0, ',', '.') . '</td>';
                        echo '</tr>';
                    }
                    echo '<tr><td colspan="8" style="font-weight:bold;">Subtotal ' . htmlspecialchars($kelas, ENT_QUOTES) . '</td><td style="font-weight:bold;">' . number_format($class_subtotal, 0, ',', '.') . '</td></tr>';
                }
            } else {
                echo '<tr><td colspan="9">Tidak ada data pembayaran untuk periode ini.</td></tr>';
            }
            echo '<tr><td colspan="8" style="font-weight:bold;">Total Keseluruhan</td><td style="font-weight:bold;">' . number_format($overall_total, 0, ',', '.') . '</td></tr>';
            echo '</table>';
        } else {
            $total_amount = 0;
            echo "<table border=1><tr><th>NISN</th><th>Kelas</th><th>Nama Siswa</th><th>Bulan</th><th>Tahun</th><th>Metode</th><th>Status</th><th>Tanggal Bayar</th><th>Jumlah Pembayaran</th></tr>";
            if (!empty($report_data)) {
                foreach ($report_data as $row) {
                    $total_amount += (int)$row->jumlah_bayar;
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row->siswa_nisn ?? '-', ENT_QUOTES) . '</td>';
                    echo '<td>' . htmlspecialchars($row->kelas_nama ?? '-', ENT_QUOTES) . '</td>';
                    echo '<td>' . htmlspecialchars($row->siswa_nama ?? '-', ENT_QUOTES) . '</td>';
                    echo '<td>' . htmlspecialchars($row->bulan_dibayar ?? '-', ENT_QUOTES) . '</td>';
                    echo '<td>' . htmlspecialchars($row->tahun_dibayar ?? '-', ENT_QUOTES) . '</td>';
                    echo '<td>' . htmlspecialchars($row->metode_pembayaran ?? '-', ENT_QUOTES) . '</td>';
                    echo '<td>' . htmlspecialchars($row->status ?? '-', ENT_QUOTES) . '</td>';
                    echo '<td>' . htmlspecialchars($row->tgl_bayar ?? '-', ENT_QUOTES) . '</td>';
                    echo '<td>' . number_format($row->jumlah_bayar ?? 0, 0, ',', '.') . '</td>';
                    echo '</tr>';
                }
                echo '<tr><td colspan="8" style="font-weight:bold;">Total Semua Siswa</td><td style="font-weight:bold;">' . number_format($total_amount, 0, ',', '.') . '</td></tr>';
            } else {
                echo '<tr><td colspan="9">Tidak ada data pembayaran untuk periode ini.</td></tr>';
            }
            echo '</table>';
        }

        echo '</body></html>';
        exit;
    }

    // tampil data siswa
    public function siswa(){
        // Tampilkan data siswa beserta nama kelas
        $this->db->select('siswa.*, kelas.nama_kelas AS kelas');
        $this->db->join('kelas', 'kelas.id_kelas = siswa.id_kelas', 'left');
        $data['siswa'] = $this->db->get('siswa')->result();

        $this->render_page('admin/siswa', $data, 'Data Siswa');
    }
        // form tambah
    public function tambah_siswa(){
        $this->load->model('Model_kelas');
        $data['kelas_list'] = $this->Model_kelas->get_all();

        if(isset($_POST['submit'])){
            $password = $this->input->post('password');
            if(!$password){
                // default password: NIK (nis)
                $password = $this->input->post('nis');
            }

            $data = [
                'nisn' => $this->input->post('nisn'),
                'nis' => $this->input->post('nis'),
                'nama' => $this->input->post('nama'),
                'id_kelas' => $this->input->post('id_kelas'),
                'password' => md5($password)
            ];

            $this->db->insert('siswa',$data);
            redirect('admin/siswa');
        }

        $this->render_page('admin/tambah_siswa', $data, 'Tambah Siswa');
    }

        // hapus
    public function hapus_siswa($nisn){
        // Cek apakah ada pembayaran terkait siswa ini
        $pembayaran_count = $this->db->where('nisn', $nisn)->count_all_results('pembayaran');
        
        if ($pembayaran_count > 0) {
            $this->session->set_flashdata('error', 'Tidak dapat menghapus data siswa karena terdapat riwayat pembayaran untuk siswa ini.');
        } else {
            $this->db->delete('siswa',['nisn'=>$nisn]);
            $this->session->set_flashdata('success', 'Data siswa berhasil dihapus.');
        }
        
        redirect('admin/siswa');
    }

    public function edit_siswa($nisn){
        $this->load->model('Model_kelas');
        $data['kelas_list'] = $this->Model_kelas->get_all();

        $data['siswa'] = $this->db->get_where('siswa',['nisn'=>$nisn])->row();

        if(isset($_POST['submit'])){
            $update = [
                'nis' => $this->input->post('nis'),
                'nama' => $this->input->post('nama'),
                'id_kelas' => $this->input->post('id_kelas')
            ];

            if($this->input->post('password')){
                $update['password'] = md5($this->input->post('password'));
            }

            $this->db->where('nisn',$nisn);
            $this->db->update('siswa',$update);

            redirect('admin/siswa');
        }

        $this->render_page('admin/edit_siswa',$data, 'Edit Siswa');
    }

    // tampil data kelas
    public function kelas(){
        $this->load->model('Model_kelas');
        $data['kelas'] = $this->Model_kelas->get_all();
        
        // Jika $data['kelas'] null atau tidak ada, set ke array kosong
        if(!isset($data['kelas']) || $data['kelas'] == null) {
            $data['kelas'] = array();
        }
        
        $this->render_page('admin/kelas', $data, 'Data Kelas');
    }

    // tambah kelas baru
    public function tambah_kelas(){
        $this->load->model('Model_kelas');
        
        if(isset($_POST['submit'])){
            $data = [
                'nama_kelas' => $this->input->post('nama_kelas'),
                'tingkat' => $this->input->post('tingkat')
            ];
            
            $this->Model_kelas->insert_kelas($data);
            redirect('admin/kelas');
        }
        
        $this->render_page('admin/tambah_kelas', array(), 'Tambah Kelas');
    }

    // hapus kelas
    public function hapus_kelas($id_kelas){
        $this->load->model('Model_kelas');
        
        // Cek apakah ada siswa di kelas ini
        $siswa_count = $this->db->where('id_kelas', $id_kelas)->count_all_results('siswa');
        
        if ($siswa_count > 0) {
            $this->session->set_flashdata('error', 'Tidak dapat menghapus data kelas karena masih ada siswa yang terdaftar di kelas ini.');
        } else {
            $this->Model_kelas->delete_kelas($id_kelas);
            $this->session->set_flashdata('success', 'Data kelas berhasil dihapus.');
        }
        
        redirect('admin/kelas');
    }

    // edit kelas
    public function edit_kelas($id_kelas){
        $this->load->model('Model_kelas');
        
        $data['kelas'] = $this->Model_kelas->get_by_id($id_kelas);
        
        if(isset($_POST['submit'])){
            $update = [
                'nama_kelas' => $this->input->post('nama_kelas'),
                'tingkat' => $this->input->post('tingkat')
            ];
            
            $this->Model_kelas->update_kelas($id_kelas, $update);
            redirect('admin/kelas');
        }
        
        $this->render_page('admin/edit_kelas', $data, 'Edit Kelas');
    }

    // Get kelas sebagai JSON untuk dropdown
    public function get_kelas_dropdown(){
        $this->load->model('Model_kelas');
        $kelas = $this->Model_kelas->get_all();
        echo json_encode($kelas);
    }

    // Get kelas sebagai JSON untuk sidebar menu
    public function get_kelas_json(){
        $this->load->model('Model_kelas');
        $kelas = $this->Model_kelas->get_all();
        
        header('Content-Type: application/json');
        echo json_encode($kelas ? $kelas : array());
    }

    // Tampilkan data pembayaran per kelas
    public function kelas_pembayaran($id_kelas = null){
        $this->load->model('Model_kelas');

        $kelas = $this->Model_kelas->get_by_id($id_kelas);
        if(!$kelas){
            show_404();
            return;
        }

        // Tentukan kolom yang menyimpan kelas di tabel siswa
        $clasColumn = null;
        if ($this->db->field_exists('kelas', 'siswa')) {
            $clasColumn = 'kelas';
        } elseif ($this->db->field_exists('id_kelas', 'siswa')) {
            $clasColumn = 'id_kelas';
        } elseif ($this->db->field_exists('kelas_id', 'siswa')) {
            $clasColumn = 'kelas_id';
        }

        // Ambil semua pembayaran untuk siswa per kelas
        $this->db->select('pembayaran.*, siswa.nama');
        if ($clasColumn) {
            $this->db->select("siswa.{$clasColumn} as kelas_value", false);
        }
        $this->db->from('pembayaran');
        $this->db->join('siswa','siswa.nisn=pembayaran.nisn');

        if ($clasColumn) {
            if ($clasColumn === 'kelas') {
                $this->db->where('siswa.kelas', $kelas->nama_kelas);
            } else {
                $this->db->where("siswa.{$clasColumn}", $id_kelas);
            }
        }

        // Urutkan berdasarkan kolom yang tersedia
        if ($this->db->field_exists('tanggal','pembayaran')) {
            $this->db->order_by('pembayaran.tanggal', 'DESC');
        } elseif ($this->db->field_exists('created_at','pembayaran')) {
            $this->db->order_by('pembayaran.created_at', 'DESC');
        } elseif ($this->db->field_exists('id','pembayaran')) {
            $this->db->order_by('pembayaran.id', 'DESC');
        } else {
            // fallback: urutkan berdasarkan bulan jika ada
            if ($this->db->field_exists('bulan','pembayaran')) {
                $this->db->order_by('pembayaran.bulan', 'DESC');
            }
        }

        $data['pembayaran'] = $this->db->get()->result();
        $data['kelas'] = $kelas;

        $this->render_page('admin/kelas_pembayaran', $data, 'Pembayaran ' . $kelas->nama_kelas);
    }

    private function pembayaran_primary_key()
    {
        return $this->db->field_exists('id_pembayaran', 'pembayaran') ? 'id_pembayaran' : 'id';
    }

    public function verifikasi($id)
    {
        $key = $this->pembayaran_primary_key();
        $pembayaran = $this->db->get_where('pembayaran', [$key => $id])->row();

        if ($pembayaran) {
            $this->db->where($key, $id)->update('pembayaran', [
                'status' => 'Lunas'
            ]);

            if ($this->db->field_exists('status', 'siswa')) {
                $this->db->where('nisn', $pembayaran->nisn)->update('siswa', [
                    'status' => 'Rumah'
                ]);
            }

            $this->session->set_flashdata('success', 'Pembayaran berhasil diverifikasi menjadi Lunas.');
        } else {
            $this->session->set_flashdata('error', 'Pembayaran tidak ditemukan.');
        }

        redirect('admin/pembayaran');
    }

    public function hapus_pembayaran($id)
    {
        $key = $this->pembayaran_primary_key();
        $pembayaran = $this->db->get_where('pembayaran', [$key => $id])->row();

        if (!$pembayaran) {
            $this->session->set_flashdata('error', 'Pembayaran tidak ditemukan.');
            redirect('admin/pembayaran');
            return;
        }

        if (strtolower($pembayaran->status) !== 'gagal') {
            $this->session->set_flashdata('error', 'Hanya pembayaran gagal yang dapat dihapus.');
            redirect('admin/pembayaran');
            return;
        }

        $this->db->where($key, $id)->delete('pembayaran');
        $this->session->set_flashdata('success', 'Pembayaran gagal berhasil dihapus.');
        redirect('admin/pembayaran');
    }

    public function pengaturan_pembayaran()
    {
        // Fitur sudah tidak terpakai, langsung redirect ke daftar pembayaran.
        redirect('admin/pembayaran');
    }

    // =====================================================
    // KEGIATAN SISWA
    // =====================================================

    /**
     * Ensure kegiatan and pembayaran_kegiatan tables exist
     */
    private function ensure_kegiatan_schema()
    {
        // Table: kegiatan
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

        // Table: pembayaran_kegiatan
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

        // Get all kegiatan with payment count
        $this->db->select('kegiatan.*, COUNT(pk.id_pembayaran_kegiatan) AS jumlah_bayar');
        $this->db->from('kegiatan');
        $this->db->join('pembayaran_kegiatan pk', 'pk.id_kegiatan = kegiatan.id_kegiatan AND pk.status = "Lunas"', 'left');
        $this->db->group_by('kegiatan.id_kegiatan');
        $this->db->order_by('kegiatan.created_at', 'DESC');
        $data['kegiatan'] = $this->db->get()->result();

        $this->render_page('admin/kegiatan', $data, 'Kegiatan Siswa');
    }

    public function tambah_kegiatan()
    {
        $this->ensure_kegiatan_schema();

        if (isset($_POST['submit'])) {
            $insert = [
                'nama_kegiatan'   => $this->input->post('nama_kegiatan'),
                'deskripsi'       => $this->input->post('deskripsi'),
                'tanggal_mulai'   => $this->input->post('tanggal_mulai') ?: null,
                'tanggal_selesai' => $this->input->post('tanggal_selesai') ?: null,
                'batas_bayar'     => $this->input->post('batas_bayar') ?: null,
                'biaya'           => (int)$this->input->post('biaya'),
                'status'          => $this->input->post('status'),
                'created_at'      => date('Y-m-d H:i:s'),
            ];
            $this->db->insert('kegiatan', $insert);
            $this->session->set_flashdata('success', 'Kegiatan berhasil ditambahkan dan sekarang tampil ke siswa!');
            redirect('admin/kegiatan');
        }

        $this->render_page('admin/tambah_kegiatan', [], 'Tambah Kegiatan');
    }

    public function edit_kegiatan($id_kegiatan)
    {
        $this->ensure_kegiatan_schema();

        $data['kegiatan'] = $this->db->get_where('kegiatan', ['id_kegiatan' => $id_kegiatan])->row();
        if (!$data['kegiatan']) {
            $this->session->set_flashdata('error', 'Kegiatan tidak ditemukan.');
            redirect('admin/kegiatan');
            return;
        }

        if (isset($_POST['submit'])) {
            $update = [
                'nama_kegiatan'   => $this->input->post('nama_kegiatan'),
                'deskripsi'       => $this->input->post('deskripsi'),
                'tanggal_mulai'   => $this->input->post('tanggal_mulai') ?: null,
                'tanggal_selesai' => $this->input->post('tanggal_selesai') ?: null,
                'batas_bayar'     => $this->input->post('batas_bayar') ?: null,
                'biaya'           => (int)$this->input->post('biaya'),
                'status'          => $this->input->post('status'),
            ];
            $this->db->where('id_kegiatan', $id_kegiatan)->update('kegiatan', $update);
            $this->session->set_flashdata('success', 'Kegiatan berhasil diperbarui!');
            redirect('admin/kegiatan');
        }

        $this->render_page('admin/edit_kegiatan', $data, 'Edit Kegiatan');
    }

    public function hapus_kegiatan($id_kegiatan)
    {
        $this->ensure_kegiatan_schema();

        // Cek apakah ada pembayaran terkait
        $count = $this->db->where('id_kegiatan', $id_kegiatan)->count_all_results('pembayaran_kegiatan');
        if ($count > 0) {
            $this->session->set_flashdata('error', 'Tidak dapat menghapus kegiatan karena sudah ada pembayaran terkait.');
        } else {
            $this->db->delete('kegiatan', ['id_kegiatan' => $id_kegiatan]);
            $this->session->set_flashdata('success', 'Kegiatan berhasil dihapus.');
        }
        redirect('admin/kegiatan');
    }

    public function kegiatan_pembayaran($id_kegiatan)
    {
        $this->ensure_kegiatan_schema();

        $data['kegiatan'] = $this->db->get_where('kegiatan', ['id_kegiatan' => $id_kegiatan])->row();
        if (!$data['kegiatan']) {
            $this->session->set_flashdata('error', 'Kegiatan tidak ditemukan.');
            redirect('admin/kegiatan');
            return;
        }

        // Get payments with student info
        $this->db->select('pembayaran_kegiatan.*, siswa.nama AS nama_siswa, siswa.nisn, kelas.nama_kelas');
        $this->db->from('pembayaran_kegiatan');
        $this->db->join('siswa', 'siswa.nisn = pembayaran_kegiatan.nisn', 'left');
        $this->db->join('kelas', 'kelas.id_kelas = siswa.id_kelas', 'left');
        $this->db->where('pembayaran_kegiatan.id_kegiatan', $id_kegiatan);
        $this->db->order_by('pembayaran_kegiatan.tgl_bayar', 'DESC');
        $data['pembayaran'] = $this->db->get()->result();

        // Hitung summary
        $data['sudah_bayar']     = 0;
        $data['menunggu']        = 0;
        $data['total_pemasukan'] = 0;
        foreach ($data['pembayaran'] as $p) {
            if ($p->status == 'Lunas') {
                $data['sudah_bayar']++;
                $data['total_pemasukan'] += (int)$p->jumlah_bayar;
            } elseif ($p->status == 'Pending') {
                $data['menunggu']++;
            }
        }

        $this->render_page('admin/kegiatan_pembayaran_detail', $data, 'Pembayaran Kegiatan');
    }

    public function verifikasi_kegiatan($id_pembayaran_kegiatan)
    {
        $this->ensure_kegiatan_schema();

        $p = $this->db->get_where('pembayaran_kegiatan', ['id_pembayaran_kegiatan' => $id_pembayaran_kegiatan])->row();
        if ($p) {
            $this->db->where('id_pembayaran_kegiatan', $id_pembayaran_kegiatan)
                     ->update('pembayaran_kegiatan', ['status' => 'Lunas']);
            $this->session->set_flashdata('success', 'Pembayaran berhasil diverifikasi sebagai Lunas.');
            redirect('admin/kegiatan_pembayaran/' . $p->id_kegiatan);
        } else {
            $this->session->set_flashdata('error', 'Pembayaran tidak ditemukan.');
            redirect('admin/kegiatan');
        }
    }

    // =====================================================
    // END KEGIATAN
    // =====================================================

    public function pengaturan_biaya_spp()
    {
        // Ensure pembayaran_settings table exists
        $this->ensure_pembayaran_schema();

        // Get current biaya SPP
        $check_table = $this->db->query("SHOW TABLES LIKE 'pembayaran_settings'")->result();
        if (!empty($check_table)) {
            $settings = $this->db->get('pembayaran_settings')->row();
            $data['biaya_spp'] = $settings->biaya_spp ?? 50000;
        } else {
            $data['biaya_spp'] = 50000;
        }

        if ($this->input->method() == 'post') {
            $biaya_spp = $this->input->post('biaya_spp');

            if ($biaya_spp) {
                // Create table if not exists
                if (empty($check_table)) {
                    $this->db->query("
                        CREATE TABLE IF NOT EXISTS `pembayaran_settings` (
                            `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                            `judul_metode` varchar(255) DEFAULT NULL,
                            `nomor_rekening` varchar(255) DEFAULT NULL,
                            `atas_nama` varchar(255) DEFAULT NULL,
                            `bank_name` varchar(255) DEFAULT NULL,
                            `qris_string` text DEFAULT NULL,
                            `qris_image` varchar(255) DEFAULT NULL,
                            `biaya_spp` int(11) DEFAULT 50000
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
                    ");
                }

                // Update or insert biaya_spp
                $existing = $this->db->get('pembayaran_settings')->row();
                if ($existing) {
                    $this->db->where('id', $existing->id);
                    $this->db->update('pembayaran_settings', ['biaya_spp' => $biaya_spp]);
                } else {
                    $this->db->insert('pembayaran_settings', ['biaya_spp' => $biaya_spp]);
                }

                $this->session->set_flashdata('success', 'Biaya SPP berhasil diupdate!');
                redirect('admin/pengaturan_biaya_spp');
            }
        }

        $this->render_page('admin/pengaturan_biaya_spp', $data, 'Pengaturan Biaya SPP');
    }

    // =====================================================
    // INFORMASI UJIAN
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

        $this->db->order_by('tanggal_mulai', 'DESC');
        $data['ujian'] = $this->db->get('informasi_ujian')->result();

        $this->render_page('admin/informasi_ujian', $data, 'Informasi Ujian');
    }

    public function tambah_ujian()
    {
        $this->ensure_ujian_schema();

        // Get all kelas for target dropdown
        $data['kelas_list'] = $this->db->get('kelas')->result();

        if (isset($_POST['submit'])) {
            $kelas_target = $this->input->post('kelas_target');
            if (is_array($kelas_target)) {
                $kelas_target = implode(',', $kelas_target);
            }

            $insert = [
                'judul'           => $this->input->post('judul'),
                'mata_pelajaran'  => $this->input->post('mata_pelajaran'),
                'jenis_ujian'     => $this->input->post('jenis_ujian'),
                'kelas_target'    => $kelas_target ?: 'Semua Kelas',
                'tanggal_mulai'   => $this->input->post('tanggal_mulai') ?: null,
                'tanggal_selesai' => $this->input->post('tanggal_selesai') ?: null,
                'jam_mulai'       => $this->input->post('jam_mulai') ?: null,
                'jam_selesai'     => $this->input->post('jam_selesai') ?: null,
                'lokasi'          => $this->input->post('lokasi'),
                'deskripsi'       => $this->input->post('deskripsi'),
                'materi'          => $this->input->post('materi'),
                'status'          => $this->input->post('status') ?: 'aktif',
                'created_at'      => date('Y-m-d H:i:s'),
            ];

            if (!$insert['judul']) {
                $this->session->set_flashdata('error', 'Judul ujian wajib diisi.');
                redirect('admin/tambah_ujian');
                return;
            }

            $this->db->insert('informasi_ujian', $insert);
            $this->session->set_flashdata('success', 'Informasi ujian berhasil ditambahkan dan otomatis tampil ke siswa!');
            redirect('admin/informasi_ujian');
        }

        $this->render_page('admin/tambah_ujian', $data, 'Tambah Informasi Ujian');
    }

    public function edit_ujian($id_ujian)
    {
        $this->ensure_ujian_schema();

        $data['ujian'] = $this->db->get_where('informasi_ujian', ['id_ujian' => $id_ujian])->row();
        if (!$data['ujian']) {
            $this->session->set_flashdata('error', 'Informasi ujian tidak ditemukan.');
            redirect('admin/informasi_ujian');
            return;
        }

        $data['kelas_list'] = $this->db->get('kelas')->result();

        if (isset($_POST['submit'])) {
            $kelas_target = $this->input->post('kelas_target');
            if (is_array($kelas_target)) {
                $kelas_target = implode(',', $kelas_target);
            }

            $update = [
                'judul'           => $this->input->post('judul'),
                'mata_pelajaran'  => $this->input->post('mata_pelajaran'),
                'jenis_ujian'     => $this->input->post('jenis_ujian'),
                'kelas_target'    => $kelas_target ?: 'Semua Kelas',
                'tanggal_mulai'   => $this->input->post('tanggal_mulai') ?: null,
                'tanggal_selesai' => $this->input->post('tanggal_selesai') ?: null,
                'jam_mulai'       => $this->input->post('jam_mulai') ?: null,
                'jam_selesai'     => $this->input->post('jam_selesai') ?: null,
                'lokasi'          => $this->input->post('lokasi'),
                'deskripsi'       => $this->input->post('deskripsi'),
                'materi'          => $this->input->post('materi'),
                'status'          => $this->input->post('status') ?: 'aktif',
            ];

            if (!$update['judul']) {
                $this->session->set_flashdata('error', 'Judul ujian wajib diisi.');
                redirect('admin/edit_ujian/' . $id_ujian);
                return;
            }

            $this->db->where('id_ujian', $id_ujian)->update('informasi_ujian', $update);
            $this->session->set_flashdata('success', 'Informasi ujian berhasil diperbarui!');
            redirect('admin/informasi_ujian');
        }

        $this->render_page('admin/edit_ujian', $data, 'Edit Informasi Ujian');
    }

    public function hapus_ujian($id_ujian)
    {
        $this->ensure_ujian_schema();

        $ujian = $this->db->get_where('informasi_ujian', ['id_ujian' => $id_ujian])->row();
        if ($ujian) {
            $this->db->delete('informasi_ujian', ['id_ujian' => $id_ujian]);
            $this->session->set_flashdata('success', 'Informasi ujian berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Informasi ujian tidak ditemukan.');
        }
        redirect('admin/informasi_ujian');
    }

    // =====================================================
    // END INFORMASI UJIAN
    // =====================================================

}