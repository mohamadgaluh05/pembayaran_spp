<?php
class Auth extends CI_Controller {

    public function index(){
        // Pilih role login
        $this->load->view('auth/select_role');
    }

    public function login($role = null){
        // Pastikan role valid
        $role = $role ?: $this->input->post('role');
        if(!$role){
            redirect('auth');
            return;
        }

        $role = strtolower($role);
        if(!in_array($role, ['admin','siswa'])){
            redirect('auth');
            return;
        }

        // Jika bukan post (kunjungan langsung), tampilkan form login khusus role
        if($this->input->method() !== 'post'){
            if($role === 'admin'){
                $this->load->view('auth/login_admin');
            } else {
                $this->load->view('auth/login_siswa');
            }
            return;
        }

        $user = $this->input->post('username');
        $pass = $this->input->post('password');

        // Cek apakah input kosong
        if(!$user || !$pass){
            $data['error'] = 'Username dan password tidak boleh kosong!';
            if($role === 'admin'){
                $this->load->view('auth/login_admin', $data);
            } else {
                $this->load->view('auth/login_siswa', $data);
            }
            return;
        }

        $pass_hash = md5($pass);

        if($role === 'admin'){
            $admin = $this->db->get_where('admin',[
                'username'=>$user,
                'password'=>$pass_hash
            ])->row();

            if($admin){
                $this->session->set_userdata('role','admin');
                $this->session->set_userdata('username',$admin->username);
                redirect('admin');
                return;
            }

            $data['error'] = 'Username atau password salah!';
            $this->load->view('auth/login_admin', $data);
            return;
        }

        // ===== Login siswa =====

        // Pastikan kolom password ada di tabel siswa (untuk login siswa)
        if(!$this->db->field_exists('password','siswa')){
            $this->load->dbforge();
            $fields = [
                'password' => [
                    'type' => 'VARCHAR',
                    'constraint' => '255',
                    'default' => ''
                ]
            ];
            $this->dbforge->add_column('siswa', $fields);
        }

        // Isi password default untuk baris yang belum punya password (gunakan NIK/nis)
        if($this->db->field_exists('nis','siswa')){
            $this->db->set('password', 'MD5(nis)', false);
            $this->db->where("(password IS NULL OR password = '')", null, false);
            $this->db->update('siswa');
        }

        // Cek siswa berdasarkan NIK (kolom nis)
        if($this->db->field_exists('nis','siswa')){
            $siswa = $this->db->get_where('siswa',[
                'nis'=>$user,
                'password'=>$pass_hash
            ])->row();

            if($siswa){
                $this->session->set_userdata('role','siswa');
                $this->session->set_userdata('nisn',$siswa->nisn);
                redirect('siswa');
                return;
            }
        }

        // Cek siswa berdasarkan NISN (fallback)
        if($this->db->field_exists('nisn','siswa')){
            $siswa = $this->db->get_where('siswa',[
                'nisn'=>$user,
                'password'=>$pass_hash
            ])->row();

            if($siswa){
                $this->session->set_userdata('role','siswa');
                $this->session->set_userdata('nisn',$siswa->nisn);
                redirect('siswa');
                return;
            }
        }

        // Login gagal
        $data['error'] = 'NISN/NIS atau password salah!';
        $this->load->view('auth/login_siswa', $data);
    }

    public function register(){
        // Load model kelas untuk daftar
        $this->load->model('Model_kelas');
        $data['kelas_list'] = $this->Model_kelas->get_all();

        // Jika bukan POST, tampilkan form registrasi
        if($this->input->method() !== 'post'){
            $this->load->view('auth/register_siswa', $data);
            return;
        }

        // Proses registrasi
        $nisn = trim($this->input->post('nisn'));
        $nis = trim($this->input->post('nis'));
        $nama = trim($this->input->post('nama'));
        $id_kelas = $this->input->post('id_kelas');
        $password = $this->input->post('password');
        $password_confirm = $this->input->post('password_confirm');

        // Validasi input
        if(!$nisn || !$nis || !$nama || !$id_kelas || !$password){
            $data['error'] = 'Semua field harus diisi!';
            $this->load->view('auth/register_siswa', $data);
            return;
        }

        if(strlen($password) < 6){
            $data['error'] = 'Password minimal 6 karakter!';
            $this->load->view('auth/register_siswa', $data);
            return;
        }

        if($password !== $password_confirm){
            $data['error'] = 'Password tidak cocok!';
            $this->load->view('auth/register_siswa', $data);
            return;
        }

        // Cek NISN sudah ada
        $cek_nisn = $this->db->get_where('siswa', ['nisn' => $nisn])->row();
        if($cek_nisn){
            $data['error'] = 'NISN sudah terdaftar!';
            $this->load->view('auth/register_siswa', $data);
            return;
        }

        // Cek NIS sudah ada
        $cek_nis = $this->db->get_where('siswa', ['nis' => $nis])->row();
        if($cek_nis){
            $data['error'] = 'NIS sudah terdaftar!';
            $this->load->view('auth/register_siswa', $data);
            return;
        }

        // Insert data siswa baru
        $insert_data = [
            'nisn' => $nisn,
            'nis' => $nis,
            'nama' => $nama,
            'id_kelas' => $id_kelas,
            'password' => md5($password)
        ];

        if($this->db->insert('siswa', $insert_data)){
            // Ambil data siswa yang baru terdaftar beserta nama kelas
            $this->db->select('siswa.*, kelas.nama_kelas as kelas');
            $this->db->join('kelas', 'kelas.id_kelas = siswa.id_kelas', 'left');
            $siswa = $this->db->get_where('siswa', ['siswa.nisn' => $nisn])->row();
            
            $data['siswa'] = $siswa;
            $this->load->view('auth/register_success', $data);
        } else {
            $data['error'] = 'Terjadi kesalahan saat mendaftar. Silakan coba lagi.';
            $this->load->view('auth/register_siswa', $data);
        }
    }

    public function logout(){
        $role = $this->session->userdata('role');
        $this->session->sess_destroy();
        
        if($role === 'admin'){
            redirect('auth/login/admin');
        } else if($role === 'siswa'){
            redirect('auth/login/siswa');
        } else {
            redirect('auth');
        }
    }
}