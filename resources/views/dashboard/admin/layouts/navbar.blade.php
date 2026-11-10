<header class="app-header">
    <nav class="navbar navbar-expand-lg navbar-light">
        <ul class="navbar-nav align-items-center">
            <li class="nav-item d-block d-xl-none">
                <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                    <i class="ti ti-menu-2"></i>
                </a>
            </li>

            <!-- Notification Bell: Early Warning Kalibrasi & Umur Pakai -->
            <li class="nav-item dropdown">
                <a class="nav-link nav-icon-hover position-relative" href="javascript:void(0)" id="dropNotification"
                   data-bs-toggle="dropdown" aria-expanded="false" title="Pusat Pengingat & Peringatan Dini">
                    <i class="ti ti-bell-ringing"></i>
                    @if(isset($totalAlerts) && $totalAlerts > 0)
                        <span class="position-absolute top-25 start-75 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                            {{ $totalAlerts > 99 ? '99+' : $totalAlerts }}
                        </span>
                    @endif
                </a>
                <div class="dropdown-menu dropdown-menu-animate-up py-0 shadow-lg border" aria-labelledby="dropNotification" style="width: 340px; max-width: 90vw;">
                    <div class="p-3 border-bottom d-flex align-items-center justify-content-between bg-light rounded-top">
                        <div class="fw-semibold text-dark d-flex align-items-center gap-2">
                            <i class="ti ti-bell text-primary"></i> Pengingat & Peringatan Dini
                        </div>
                        @if(isset($totalAlerts) && $totalAlerts > 0)
                            <span class="badge bg-danger">{{ $totalAlerts }} Perlu Tindakan</span>
                        @else
                            <span class="badge bg-success">Semua Aman</span>
                        @endif
                    </div>
                    <div class="list-group list-group-flush" style="max-height: 380px; overflow-y: auto;">
                        @if(isset($countExpiredKalibrasi) && $countExpiredKalibrasi > 0)
                            <a href="{{ route('kalibrasi.barang.index', ['status' => 'expired']) }}" class="list-group-item list-group-item-action p-3 border-bottom">
                                <div class="d-flex align-items-start gap-2">
                                    <div class="p-2 rounded bg-danger-subtle text-danger mt-1">
                                        <i class="ti ti-alert-triangle fs-5"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold text-danger small">Kalibrasi Kedaluwarsa ({{ $countExpiredKalibrasi }} Unit)</div>
                                        <p class="mb-0 text-muted" style="font-size: 0.75rem;">Sertifikat uji telah habis masa berlaku. Klik untuk meninjau.</p>
                                    </div>
                                </div>
                            </a>
                        @endif

                        @if(isset($countSegeraKalibrasi) && $countSegeraKalibrasi > 0)
                            <a href="{{ route('kalibrasi.barang.index', ['status' => 'segera']) }}" class="list-group-item list-group-item-action p-3 border-bottom">
                                <div class="d-flex align-items-start gap-2">
                                    <div class="p-2 rounded bg-warning-subtle text-warning-emphasis mt-1">
                                        <i class="ti ti-clock fs-5"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold text-warning-emphasis small">Jatuh Tempo Kalibrasi ({{ $countSegeraKalibrasi }} Unit)</div>
                                        <p class="mb-0 text-muted" style="font-size: 0.75rem;">Perlu dijadwalkan ulang dalam 30 hari ke depan.</p>
                                    </div>
                                </div>
                            </a>
                        @endif

                        @if(isset($countHabisUmur) && $countHabisUmur > 0)
                            <a href="{{ route('barang.index') }}" class="list-group-item list-group-item-action p-3 border-bottom">
                                <div class="d-flex align-items-start gap-2">
                                    <div class="p-2 rounded text-primary mt-1" style="background-color: #f3e8ff;">
                                        <i class="ti ti-hourglass fs-5" style="color: #7e22ce;"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold small" style="color: #7e22ce;">Habis Masa Pakai ({{ $countHabisUmur }} Aset)</div>
                                        <p class="mb-0 text-muted" style="font-size: 0.75rem;">Melebihi umur ekonomis. Rekomendasi audit / peremajaan.</p>
                                    </div>
                                </div>
                            </a>
                        @endif

                        @if((!isset($totalAlerts) || $totalAlerts === 0))
                            <div class="p-4 text-center text-muted">
                                <i class="ti ti-circle-check fs-8 text-success d-block mb-2"></i>
                                <div class="small fw-semibold">Tidak ada peringatan mendesak.</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Semua sertifikat kalibrasi & masa pakai aset masih aktif.</div>
                            </div>
                        @endif
                    </div>
                    <div class="p-2 bg-light border-top text-center rounded-bottom">
                        <a href="{{ route('kalibrasi.barang.index') }}" class="small fw-semibold text-primary text-decoration-none">
                            Buka Seluruh Daftar Kalibrasi &rarr;
                        </a>
                    </div>
                </div>
            </li>
        </ul>
        <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                <li class="nav-item dropdown">
                    <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ asset('assets/images/profile/user-1.jpg') }}" alt="" width="35"
                            height="35" class="rounded-circle">
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                        <div class="message-body">
                            <form action="{{ route('logout') }}" method="post">
                                @csrf
                                <button class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</button>
                            </form>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</header>
