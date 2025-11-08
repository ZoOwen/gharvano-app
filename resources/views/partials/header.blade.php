<header class="pc-header">
    <div class="header-wrapper flex max-sm:px-[15px] px-[25px] grow">
        <!-- [Mobile Media Block] start -->
        <div class="me-auto pc-mob-drp">
            <ul class="inline-flex items-center min-h-header-height">
                <!-- Menu collapse Icon -->
                <li class="pc-h-item pc-sidebar-collapse max-lg:hidden lg:inline-flex">
                    <a href="#" class="pc-head-link ltr:!ml-0 rtl:!mr-0" id="sidebar-hide">
                        <i data-feather="menu"></i>
                    </a>
                </li>
                <li class="pc-h-item pc-sidebar-popup lg:hidden">
                    <a href="#" class="pc-head-link ltr:!ml-0 rtl:!mr-0" id="mobile-collapse">
                        <i data-feather="menu"></i>
                    </a>
                </li>
            </ul>
        </div>
        <!-- [Mobile Media Block end] -->

        <div class="ms-auto">
            <ul class="inline-flex items-center min-h-header-height">
                <!-- Mode Switch -->
                <li class="dropdown pc-h-item">
                    <a class="pc-head-link dropdown-toggle me-0" data-pc-toggle="dropdown" href="#" role="button">
                        <i data-feather="sun"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end pc-h-dropdown">
                        <a href="#!" class="dropdown-item" onclick="layout_change('dark')">
                            <i data-feather="moon"></i> <span>Gelap</span>
                        </a>
                        <a href="#!" class="dropdown-item" onclick="layout_change('light')">
                            <i data-feather="sun"></i> <span>Terang</span>
                        </a>
                        <a href="#!" class="dropdown-item" onclick="layout_change_default()">
                            <i data-feather="settings"></i> <span>Standar</span>
                        </a>
                    </div>
                </li>

                <!-- Notifications -->
                <li class="dropdown pc-h-item">
                    <a class="pc-head-link dropdown-toggle me-0" data-pc-toggle="dropdown" href="#" role="button">
                        <i data-feather="bell"></i>
                        <span class="badge bg-success-500 text-white rounded-full z-10 absolute right-0 top-0">

                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-notification dropdown-menu-end pc-h-dropdown p-2">
                        <div class="dropdown-header flex items-center justify-between py-4 px-5">
                            <h5 class="m-0">Notifikasi</h5>
                            <a href="#"
   onclick="event.preventDefault(); document.getElementById('markAllAsReadForm').submit();"
   class="btn btn-link btn-sm">
   Tandai Sudah Baca semua
</a>

<form id="markAllAsReadForm" action="#" method="POST" style="display: none;">
    @csrf
</form>
                        </div>
                        <div class="dropdown-body header-notification-scroll py-4 px-5" style="max-height: calc(100vh - 215px)">
                            <p class="text-span mb-3">Hari ini</p>


                            <div class="text-center py-2">
                                <a href="#!" class="text-danger-500 hover:text-danger-600">Clear all Notifications</a>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- User Profile -->
                <li class="dropdown pc-h-item header-user-profile">
                    <a class="pc-head-link dropdown-toggle me-0" data-pc-toggle="dropdown" href="#" role="button">
                        <i data-feather="user"></i>
                    </a>
                    <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown p-2 overflow-hidden">
                        <div class="dropdown-header flex items-center justify-between py-4 px-5 bg-primary-500">
                            <div class="flex items-center">
                                <div class="shrink-0">
                                    <img src="../assets/images/user/avatar-2.jpg" alt="user-image" class="w-10 rounded-full">
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-1 text-white">{{ auth()->user()->name ?? 'Guest' }}</h6>
                                    <span class="text-white">{{ auth()->user()->username ?? 'No Username' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-body py-4 px-5">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-primary w-full flex items-center justify-center">
                                    <i data-feather="log-out" class="me-2"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</header>
