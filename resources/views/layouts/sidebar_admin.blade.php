<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h4><i class="fas fa-dumbbell"></i> FitZone</h4>
        <small>Admin Panel</small>
    </div>
    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('admin.members.index') }}" class="{{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Kelola Data Member
            </a>
        </li>
        <li>
            <a href="{{ route('admin.instrukturs.index') }}" class="{{ request()->routeIs('admin.instrukturs.*') ? 'active' : '' }}">
                <i class="fas fa-user-tie"></i> Kelola Instruktur
            </a>
        </li>
        <li>
            <a href="{{ route('admin.jadwals.index') }}" class="{{ request()->routeIs('admin.jadwals.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Kelola Jadwal Gym
            </a>
        </li>
        <li>
            <a href="{{ route('admin.paket-gyms.index') }}" class="{{ request()->routeIs('admin.paket-gyms.*') ? 'active' : '' }}">
                <i class="fas fa-box"></i> Kelola Paket Gym
            </a>
        </li>
        <li>
            <a href="{{ route('admin.exports.index') }}" class="{{ request()->routeIs('admin.exports.*') || request()->routeIs('admin.export.*') || request()->routeIs('admin.print.*') ? 'active' : '' }}">
                <i class="fas fa-file-export"></i> Export & Cetak Data
            </a>
        </li>
        <li class="sidebar-divider">
            <span>Data Master</span>
        </li>
        <li>
            <a href="{{ route('admin.provinsis.index') }}" class="{{ request()->routeIs('admin.provinsis.*') ? 'active' : '' }}">
                <i class="fas fa-map-marked-alt"></i> Provinsi
            </a>
        </li>
        <li>
            <a href="{{ route('admin.kabupatens.index') }}" class="{{ request()->routeIs('admin.kabupatens.*') ? 'active' : '' }}">
                <i class="fas fa-city"></i> Kabupaten
            </a>
        </li>
        <li>
            <a href="{{ route('admin.kecamatans.index') }}" class="{{ request()->routeIs('admin.kecamatans.*') ? 'active' : '' }}">
                <i class="fas fa-map-marker-alt"></i> Kecamatan
            </a>
        </li>
    </ul>
</aside>
