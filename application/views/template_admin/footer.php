    </div>
</div>

<script>
    // Load kelas dari database saat halaman muncul
    document.addEventListener('DOMContentLoaded', function() {
        loadDataKelas();
    });

    // Toggle menu kelas dan load data jika belum ada
    function toggleKelasMenu() {
        const menu = document.getElementById('kelasMenu');
        const icon = document.getElementById('iconToggle');
        
        menu.classList.toggle('show');
        icon.style.transform = menu.classList.contains('show') ? 'rotate(180deg)' : 'rotate(0deg)';
        
        // Load kelas jika belum ada
        if(document.getElementById('kelasLoading')) {
            loadDataKelas();
        }
    }

    // Load semua data kelas dari controller
    function loadDataKelas() {
        fetch('<?= base_url("index.php/admin/get_kelas_json") ?>')
            .then(response => response.json())
            .then(data => {
                const menu = document.getElementById('kelasMenu');
                
                if(data && data.length > 0) {
                    let html = '';
                    data.forEach(kelas => {
                        html += `
                            <a href="<?= base_url('index.php/admin/kelas_pembayaran/') ?>${kelas.id_kelas}" 
                               class="nav-link text-white" title="${kelas.nama_kelas}">
                                <i class="fas fa-class"></i> ${kelas.nama_kelas}
                            </a>
                        `;
                    });
                    menu.innerHTML = html;
                } else {
                    menu.innerHTML = '<a class="nav-link text-white" style="padding-left: 3rem; font-size: 12px;"><em>Belum ada kelas</em></a>';
                }
            })
            .catch(error => {
                console.error('Error loading kelas:', error);
                const menu = document.getElementById('kelasMenu');
                menu.innerHTML = '<a class="nav-link text-white" style="padding-left: 3rem; font-size: 12px;"><em>Error loading data</em></a>';
            });
    }
</script>

</body>
</html>