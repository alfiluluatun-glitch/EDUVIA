<div class="sidebar">
    <div class="brand">
        <h4><i class="bi bi-mortarboard-fill me-2"></i>EDUVIA</h4>
        <small>Smart Education, Better Future.</small>
    </div>

    <div class="menu-label">MENU UTAMA</div>
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i> Beranda
    </a>
    <a href="{{ route('siswa.index') }}" class="{{ request()->routeIs('siswa.index','siswa.show','siswa.edit') ? 'active' : '' }}">
        <i class="bi bi-people-fill"></i> Data Siswa
    </a>
    <a href="{{ route('siswa.create') }}" class="{{ request()->routeIs('siswa.create') ? 'active' : '' }}">
        <i class="bi bi-person-plus-fill"></i> Tambah Siswa
    </a>

    <div class="sidebar-footer">
        EDUVIA <br> Student Management System
    </div>
</div>