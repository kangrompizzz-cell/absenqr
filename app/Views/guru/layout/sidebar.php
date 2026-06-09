<?php $active = $active ?? '' ?>

<style>
    #guruSidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: 240px;
        z-index: 100;
        display: flex;
        flex-direction: column;
        background-color: #343a40;
        color: white;
        padding: 1rem;
        transition: width 0.3s ease, transform 0.3s ease;
    }
    #guruSidebar.collapsed {
        width: 0;
        overflow: hidden;
        transform: translateX(-240px);
    }
    .sidebar-brand {
        text-align: center;
        margin-bottom: 1.5rem;
    }
    .sidebar-brand img {
        max-height: 55px;
        width: auto;
        object-fit: contain;
        margin-bottom: 0.5rem;
    }
    .sidebar-brand h6 {
        color: white;
        font-weight: bold;
        padding: 0 0.5rem;
        margin-bottom: 0.5rem;
        letter-spacing: 0.5px;
        font-size: 13.5px;
        transition: opacity 0.3s ease;
    }
    .sidebar-role {
        text-align: center;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.7);
        transition: opacity 0.3s ease;
    }
    #guruSidebar.collapsed .sidebar-brand {
        display: none;
    }
    #guruSidebar-toggle-btn {
        position: fixed;
        top: 15px;
        left: 15px;
        background-color: #343a40;
        border: 2px solid #495057;
        color: white;
        cursor: pointer;
        padding: 10px 12px;
        border-radius: 4px;
        font-size: 18px;
        transition: all 0.3s ease;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
    }
    #guruSidebar-toggle-btn:hover {
        background-color: #495057;
        border-color: #6c757d;
    }
    .nav-link {
        color: white !important;
        display: flex;
        align-items: center;
        transition: all 0.2s ease;
    }
    .nav-link i {
        min-width: 20px;
        display: inline-block;
    }
    .sidebar-text {
        margin-left: 0.5rem;
        transition: opacity 0.3s ease;
    }
    #guruSidebar.collapsed .sidebar-text {
        opacity: 0;
        display: none;
    }
    #guruSidebar.collapsed .nav-link {
        justify-content: center;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    #guruSidebar.collapsed .pt-3 {
        padding-top: 1rem !important;
    }
</style>

<button id="guruSidebar-toggle-btn" title="Toggle Sidebar">
    <i class="fas fa-bars"></i>
</button>

<div class="sidebar bg-dark text-white p-3" id="guruSidebar">
    <div class="sidebar-brand">
        <img src="<?= logo_sekolah_url() ?>" alt="<?= nama_sekolah() ?>" class="img-fluid">
        <h6><?= nama_sekolah() ?></h6>
        <small class="sidebar-role">Role: Guru</small>
    </div>

    <nav class="nav flex-column flex-grow-1">
        <a href="/guru/dashboard" class="nav-link text-white <?= ($active == 'dashboard') ? 'bg-primary' : '' ?>">
            <i class="fas fa-tachometer-alt"></i><span class="sidebar-text"> Dashboard</span>
        </a>
        <a href="/guru/absensi-siswa" class="nav-link text-white <?= ($active == 'absensi_siswa') ? 'bg-primary' : '' ?>">
            <i class="fas fa-users"></i><span class="sidebar-text"> Absensi Siswa</span>
        </a>
        <a href="/guru/data-siswa" class="nav-link text-white <?= ($active == 'data_siswa') ? 'bg-primary' : '' ?>">
            <i class="fas fa-database"></i><span class="sidebar-text"> Data Siswa</span>
        </a>
        <a href="/guru/laporan-siswa" class="nav-link text-white <?= ($active == 'laporan_siswa') ? 'bg-primary' : '' ?>">
            <i class="fas fa-chart-line"></i><span class="sidebar-text"> Laporan Siswa</span>
        </a>
        <a href="/guru/setoran-quran" class="nav-link text-white <?= ($active == 'setoran_quran') ? 'bg-primary' : '' ?>">
            <i class="fas fa-book-open"></i><span class="sidebar-text"> Setoran Al-Qur'an</span>
        </a>
        <a href="/guru/laporan-setoran" class="nav-link text-white <?= ($active == 'laporan_setoran') ? 'bg-primary' : '' ?>">
            <i class="fas fa-file-alt"></i><span class="sidebar-text"> Laporan Setoran</span>
        </a>
        <a href="/scan" class="nav-link text-white <?= ($active == 'scan') ? 'bg-primary' : '' ?>">
            <i class="fas fa-qrcode"></i><span class="sidebar-text"> Scan Absensi Siswa</span>
        </a>
    </nav>

    <div class="mt-auto pt-3 border-top border-secondary">
        <a href="#" class="nav-link text-danger fw-semibold" onclick="btnLogout(event)">
            <i class="fas fa-sign-out-alt"></i><span class="sidebar-text"> Keluar</span>
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('guruSidebar');
    const toggleBtn = document.getElementById('guruSidebar-toggle-btn');
    const storageKey = 'guruSidebarCollapsed';
    
    // Restore saved state
    if (localStorage.getItem(storageKey) === 'true') {
        sidebar.classList.add('collapsed');
        document.body.classList.add('guru-sidebar-collapsed');
    }
    
    // Toggle event
    toggleBtn.addEventListener('click', function() {
        sidebar.classList.toggle('collapsed');
        document.body.classList.toggle('guru-sidebar-collapsed');
        localStorage.setItem(storageKey, sidebar.classList.contains('collapsed'));
    });
});

function btnLogout(e) {
    e.preventDefault(); // Mencegah link langsung berpindah halaman
    
    Swal.fire({
        title: 'Yakin ingin keluar?',
      
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545', // Warna merah Bootstrap untuk tombol Keluar
        cancelButtonColor: '#6c757d',  // Warna abu-abu untuk tombol Batal
        confirmButtonText: '<i class="fas fa-sign-out-alt"></i> Ya, Keluar',
        cancelButtonText: 'Batal',
        reverseButtons: true, // Membuat tombol Batal berada di sebelah kiri
        customClass: {
            popup: 'rounded-4', // Membuat sudut popup melengkung estetik jika pakai bootstrap 5
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Jika user memilih 'Ya, Keluar', arahkan ke route logout guru
            window.location.href = "/guru/logout";
        }
    })
}
</script>