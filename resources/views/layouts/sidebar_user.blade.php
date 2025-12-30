<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h4><i class="fas fa-dumbbell"></i> FitZone</h4>
        <small>Member Panel</small>
    </div>
    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('user.profile.index') }}" class="{{ request()->routeIs('user.profile*') ? 'active' : '' }}">
                <i class="fas fa-user"></i> Kelola Data Diri
            </a>
        </li>
        <li>
            <a href="{{ route('user.paket.index') }}" class="{{ request()->routeIs('user.paket.*') ? 'active' : '' }}">
                <i class="fas fa-box"></i> Pilih Paket Gym
            </a>
        </li>
        <li>
            <a href="{{ route('user.jadwal') }}" class="{{ request()->routeIs('user.jadwal') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Lihat Jadwal Gym
            </a>
        </li>
        <li>
            <a href="{{ route('user.instruktur') }}" class="{{ request()->routeIs('user.instruktur') ? 'active' : '' }}">
                <i class="fas fa-user-tie"></i> Lihat Instruktur
            </a>
        </li>
    </ul>
</aside>
