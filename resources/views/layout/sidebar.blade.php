<!-- resources/views/layout/sidebar.blade.php -->
<div class="bg-dark text-white d-flex flex-column p-3 shadow" style="width:250px; min-height:100vh; position:fixed;">

    <!-- User Box -->
    <div class="d-flex align-items-center bg-primary rounded p-3 mb-4 border-bottom border-light">
        <i class="bi bi-person-circle fs-2 me-3"></i>
        <div>
            <h6 class="mb-0">{{ Auth::user()->name ?? 'User' }}</h6>
            <small class="text-light text-capitalize">{{ Auth::user()->role ?? '' }}</small>
        </div>
    </div>

    <!-- Menu Role Admin -->
    @if(Auth::user() && Auth::user()->role === 'admin')
        <ul class="nav flex-column">

            <li class="mb-2 border-bottom pb-2">
                <a href="{{ route('admin.dashboard') }}" class="nav-link text-white px-3 py-2 rounded sidebar-link">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>

            <li class="mb-2 border-bottom pb-2">
                <a class="nav-link text-white px-3 py-2 rounded sidebar-link" data-bs-toggle="collapse" href="#menuPenduduk" role="button">
                    <i class="bi bi-people-fill me-2"></i> Penduduk
                    <i class="bi bi-caret-down-fill float-end"></i>
                </a>
                <div class="collapse ps-3" id="menuPenduduk">
                    <ul class="nav flex-column">
                        <li class="mb-1">
                            <a href="{{ route('admin.penduduk.index') }}" class="nav-link text-white px-3 py-1 rounded sidebar-link">
                                <i class="bi bi-list-ul me-2"></i> Data Penduduk
                            </a>
                        </li>
                        <li class="mb-1">
                            <a href="#" class="nav-link text-white px-3 py-1 rounded sidebar-link">
                                <i class="bi bi-person-plus-fill me-2"></i> Tambah Penduduk
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="mb-2 border-bottom pb-2">
                <a href="{{ route('admin.surat.index') }}" class="nav-link text-white px-3 py-2 rounded sidebar-link">
                    <i class="bi bi-envelope-fill me-2"></i> Surat
                </a>
            </li>

            <li class="mb-2 border-bottom pb-2">
                <a href="{{ route('admin.profil') }}" class="nav-link text-white px-3 py-2 rounded sidebar-link">
                    <i class="bi bi-person-badge-fill me-2"></i> Profil
                </a>
            </li>
        </ul>
    @endif

    <!-- Menu Role Penduduk -->
    @if(Auth::user() && Auth::user()->role === 'penduduk')
        <ul class="nav flex-column">

            <li class="mb-2 border-bottom pb-2">
                <a href="{{ route('penduduk.dashboard') }}" class="nav-link text-white px-3 py-2 rounded sidebar-link">
                    <i class="bi bi-house-door-fill me-2"></i> Dashboard
                </a>
            </li>

            <li class="mb-2 border-bottom pb-2">
                <a href="{{ route('request_surat') }}" class="nav-link text-white px-3 py-2 rounded sidebar-link">
                    <i class="bi bi-envelope-open-fill me-2"></i> Surat Saya
                </a>
            </li>

            <li class="mb-2 border-bottom pb-2">
                <a href="{{ route('riwayat_surat') }}" class="nav-link text-white px-3 py-2 rounded sidebar-link">
                    <i class="bi bi-envelope-open-fill me-2"></i>Riwayat Surat
                </a>
            </li>

            <li class="mb-2 border-bottom pb-2">
                <a href="{{ route('penduduk.profil') }}" class="nav-link text-white px-3 py-2 rounded sidebar-link">
                    <i class="bi bi-person-circle me-2"></i> Profil
                </a>
            </li>
        </ul>
    @endif

    <!-- Logout -->
    <div class="mt-auto pt-3 border-top">
        <a href="{{ route('logout') }}"
           class="nav-link bg-danger text-white px-3 py-2 rounded text-center sidebar-link"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</div>

<style>
    .sidebar-link { transition: all 0.3s ease; }
    .sidebar-link:hover { background-color: rgba(255,255,255,0.1); }
    .sidebar-link.active { background-color: #0d6efd; font-weight: bold; }
</style>
