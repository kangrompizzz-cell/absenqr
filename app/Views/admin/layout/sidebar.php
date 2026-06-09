<style>
    #adminSidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: 250px;
        transition: width 0.3s ease, transform 0.3s ease;
        z-index: 100;
        overflow-y: auto;
        background-color: #343a40;
        color: white;
        padding: 1rem;
    }
    #adminSidebar.collapsed {
        width: 0;
        overflow: hidden;
        transform: translateX(-250px);
    }
    .sidebar-brand {
        text-align: center;
        margin-bottom: 1.5rem;
    }
    .sidebar-brand img {
        max-height: 60px;
        width: auto;
        object-fit: contain;
        margin-bottom: 0.5rem;
    }
    .sidebar-brand h6 {
        color: white;
        font-weight: bold;
        padding: 0 0.5rem;
        margin: 0;
        letter-spacing: 0.5px;
        font-size: 14px;
        transition: opacity 0.3s ease;
    }
    #adminSidebar.collapsed .sidebar-brand {
        display: none;
    }
    #adminSidebar-toggle-btn {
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
    #adminSidebar-toggle-btn:hover {
        background-color: #495057;
        border-color: #6c757d;
    }
    .nav-link {
        color: #ddd !important;
        text-decoration: none;
        padding: 10px 12px !important;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
    }
    .nav-link i {
        min-width: 20px;
        display: inline-block;
    }
    .sidebar-text {
        margin-left: 10px;
        transition: opacity 0.3s ease;
    }
    #adminSidebar.collapsed .sidebar-text {
        opacity: 0;
        display: none;
    }
    #adminSidebar.collapsed .nav-link {
        justify-content: center;
        padding: 10px !important;
    }
    #adminSidebar.collapsed hr {
        margin: 1rem 0;
    }
</style>

<button id="adminSidebar-toggle-btn" title="Toggle Sidebar">
    <i class="fas fa-bars"></i>
</button>

<nav class="col-md-2 d-md-block sidebar bg-dark text-white vh-100 p-3" id="adminSidebar">
    <div class="sidebar-brand">
        <img src="<?= logo_sekolah_url() ?>" alt="<?= nama_sekolah() ?>" class="img-fluid">
        <h6><?= nama_sekolah() ?></h6>
    </div>

    <div class="nav flex-column">
        <a href="/admin/dashboard" class="nav-link text-white <?= ($active == 'dashboard') ? 'bg-primary' : '' ?>">
            <i class="fas fa-tachometer-alt"></i><span class="sidebar-text"> Dashboard</span>
        </a>
        <a href="/admin/absensi-siswa" class="nav-link text-white <?= ($active == 'absensi_siswa') ? 'bg-primary' : '' ?>">
            <i class="fas fa-users"></i><span class="sidebar-text"> Absensi Siswa</span>
        </a>
        <a href="/admin/absensi-guru" class="nav-link text-white <?= ($active == 'absensi_guru') ? 'bg-primary' : '' ?>">
            <i class="fas fa-chalkboard-user"></i><span class="sidebar-text"> Absensi Guru</span>
        </a>
        <a href="/admin/data-siswa" class="nav-link text-white <?= ($active == 'data_siswa') ? 'bg-primary' : '' ?>">
            <i class="fas fa-database"></i><span class="sidebar-text"> Data Siswa</span>
        </a>
        <a href="/admin/data-guru" class="nav-link text-white <?= ($active == 'data_guru') ? 'bg-primary' : '' ?>">
            <i class="fas fa-person-chalkboard"></i><span class="sidebar-text"> Data Guru</span>
        </a>
        <a href="/admin/kelas" class="nav-link text-white <?= ($active == 'kelas') ? 'bg-primary' : '' ?>">
            <i class="fas fa-school"></i><span class="sidebar-text"> Kelas</span>
        </a>
        <a href="/admin/generate-qr" class="nav-link text-white <?= ($active == 'generate_qr') ? 'bg-primary' : '' ?>">
            <i class="fas fa-qrcode"></i><span class="sidebar-text"> Generate QR</span>
        </a>
        <a href="/admin/laporan-siswa" class="nav-link text-white <?= ($active == 'laporan_siswa') ? 'bg-primary' : '' ?>">
            <i class="fas fa-chart-line"></i><span class="sidebar-text"> Laporan Siswa</span>
        </a>
        <a href="/admin/laporan-guru" class="nav-link text-white <?= ($active == 'laporan_guru') ? 'bg-primary' : '' ?>">
            <i class="fas fa-chart-simple"></i><span class="sidebar-text"> Laporan Guru</span>
        </a>
        <a href="/admin/data-petugas" class="nav-link text-white <?= ($active == 'data_petugas') ? 'bg-primary' : '' ?>">
            <i class="fas fa-user-shield"></i><span class="sidebar-text"> Data Petugas</span>
        </a>
        <a href="/admin/pengaturan" class="nav-link text-white <?= ($active == 'pengaturan') ? 'bg-primary' : '' ?>">
            <i class="fas fa-gear"></i><span class="sidebar-text"> Pengaturan</span>
        </a>
        
        <a href="<?= base_url('scan'); ?>" class="nav-link text-white <?= url_is('scan*') ? 'bg-primary' : '' ?>">
            <i class="fas fa-qrcode"></i><span class="sidebar-text"> Scan QR Absensi</span>
        </a>
        
        <hr class="text-secondary">
        <a href="/logout" class="nav-link text-white"><i class="fas fa-sign-out-alt"></i><span class="sidebar-text"> Logout</span></a>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('adminSidebar');
        const toggleBtn = document.getElementById('adminSidebar-toggle-btn');
        const storageKey = 'adminSidebarCollapsed';
        
        // Restore saved state
        if (localStorage.getItem(storageKey) === 'true') {
            sidebar.classList.add('collapsed');
            document.body.classList.add('admin-sidebar-collapsed');
        }
        
        // Toggle event
        toggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            document.body.classList.toggle('admin-sidebar-collapsed');
            localStorage.setItem(storageKey, sidebar.classList.contains('collapsed'));
        });
    });
</script>