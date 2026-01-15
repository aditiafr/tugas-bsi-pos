<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('image/icon_univ_bsi.png') }}">
    <title>Point Of Sale</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- DataTables CSS -->
    <link href="{{ asset('backend/libs/datatables.net-bs4/css/dataTables.bootstrap4.css') }}" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        [x-cloak] {
            display: none !important;
        }

        .dataTables_wrapper .dataTables_paginate,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        div.dataTables_wrapper div.dataTables_paginate,
        div.dataTables_wrapper div.dataTables_info,
        div.dataTables_wrapper div.dataTables_length,
        div.dataTables_wrapper div.dataTables_filter,
        .dataTables_paginate,
        .dataTables_info,
        .dataTables_length,
        .dataTables_filter {
            display: none !important;
        }
    </style>
</head>

<body class="bg-gray-50">
    <div id="main-wrapper" class="flex h-screen overflow-hidden">
        <!-- Mobile Overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 md:hidden hidden" onclick="document.getElementById('sidebar').classList.add('-translate-x-full'); document.getElementById('sidebar-overlay').classList.add('hidden');"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed md:static inset-y-0 left-0 z-50 w-64 bg-gray-900 text-white transition-transform duration-300 ease-in-out transform -translate-x-full md:translate-x-0">
            <div class="flex flex-col h-full">
                <!-- Logo -->
                <div class="flex items-center justify-between p-4 border-b border-gray-800">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-shopping-cart w-5"></i>
                        <h1 class="text-2xl font-bold">Point Of Sale</h1>
                        <!-- <img src="{{ asset('image/icon_univ_bsi.png') }}" alt="logo" class="w-10 h-10">
                        <img src="{{ asset('image/logo_text.png') }}" alt="logo text" class="h-8"> -->
                    </div>
                    <button id="sidebar-toggle" class="md:hidden text-gray-400 hover:text-white">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 overflow-y-auto p-4">
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('backend.beranda') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('backend.beranda') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800' }}">
                                <i class="fas fa-home w-5"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        @if (Auth::user()->level == 0)
                        <li>
                            <a href="{{ route('backend.penjualan.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('backend.penjualan.index') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800' }}">
                                <i class="fas fa-shopping-cart w-5"></i>
                                <span>Transaksi Penjualan</span>
                            </a>
                        </li>
                        @endif
                        @if (Auth::user()->level == 1)
                        <li class="mt-4">
                            <div class="px-4 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Master Data</div>
                        </li>
                        <li>
                            <a href="{{ route('backend.user.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('backend.user.*') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800' }}">
                                <i class="fas fa-user w-5"></i>
                                <span>User Kasir</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('backend.produk.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('backend.produk.*') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800' }}">
                                <i class="fas fa-shopping-bag w-5"></i>
                                <span>Produk</span>
                            </a>
                        </li>
                        <li class="mt-4">
                            <div class="px-4 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Laporan</div>
                        </li>
                        <li>
                            <a href="{{ route('backend.penjualan.list') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('backend.penjualan.list') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800' }}">
                                <i class="fas fa-file-invoice-dollar w-5"></i>
                                <span>Laporan Penjualan</span>
                            </a>
                        </li>
                        @endif

                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                    <button id="mobile-sidebar-toggle" class="md:hidden text-gray-600 hover:text-gray-900">
                        <i class="fas fa-bars text-xl"></i>
                    </button>

                    <div class="flex items-center space-x-4 ml-auto">
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                                <p>{{ Auth::user()->fullname }}</p>
                                @if (Auth::user()->foto)
                                <img src="{{ asset('storage/img-user/' . Auth::user()->foto) }}" alt="user" class="w-10 h-10 rounded-full border-2 border-gray-300">
                                @else
                                <img src="{{ asset('storage/img-user/img-default.jpg') }}" alt="user" class="w-10 h-10 rounded-full border-2 border-gray-300">
                                @endif
                                <i class="fas fa-chevron-down text-gray-500"></i>
                            </button>
                            <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200">
                                <a href="{{ route('backend.user.edit', Auth::user()->userid) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user mr-2"></i> Profil Saya
                                </a>
                                <a href="#" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50 p-6">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 px-6 py-4">
                <p class="text-center text-sm text-gray-600">
                    Kelompok 3 - Sistem Point Of Sale <a href="https://bsi.ac.id/" class="text-blue-600 hover:underline">Kuliah..? BSI Aja !!!</a>
                </p>
            </footer>
        </div>
    </div>
    <!-- Alpine.js for dropdowns -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- jQuery -->
    <script src="{{ asset('backend/libs/jquery/dist/jquery.min.js') }}"></script>

    <!-- DataTables -->
    <script src="{{ asset('backend/extra-libs/DataTables/datatables.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            if ($('#zero_config').length) {
                $('#zero_config').DataTable({
                    paging: false,
                    info: false,
                    searching: false,
                    lengthChange: false
                });
            }
        });
    </script>

    <!-- Logout Form -->
    <form id="keluar-app" action="{{ route('backend.logout') }}" method="POST" class="hidden">
        @csrf
    </form>

    <!-- SweetAlert2 -->
    <script src="{{ asset('sweetalert/sweetalert2.all.min.js') }}"></script>

    @if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}"
        });
    </script>
    @endif

    <script type="text/javascript">
        // Konfirmasi delete
        $(document).on('click', '.show_confirm', function(event) {
            var form = $(this).closest("form");
            var konfdelete = $(this).data("konf-delete");
            event.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Hapus Data?',
                html: "Data yang dihapus <strong>" + konfdelete + "</strong> tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, dihapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success')
                        .then(() => {
                            form.submit();
                        });
                }
            });
        });

        // Preview Foto
        function previewFoto() {
            const foto = document.querySelector('input[name="foto"]');
            const fotoPreview = document.querySelector('.foto-preview');
            if (foto && foto.files[0] && fotoPreview) {
                fotoPreview.style.display = 'block';
                const fotoReader = new FileReader();
                fotoReader.readAsDataURL(foto.files[0]);
                fotoReader.onload = function(fotoEvent) {
                    fotoPreview.src = fotoEvent.target.result;
                    fotoPreview.style.width = '100%';
                }
            }
        }

        // Hanya Angka
        function hanyaAngka(event) {
            var charCode = (event.which) ? event.which : event.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                return false;
            }
            return true;
        }

        // Toggle Submenu
        function toggleSubmenu(button) {
            const submenu = button.nextElementSibling;
            const icon = button.querySelector('.fa-chevron-down');
            if (submenu) {
                submenu.classList.toggle('hidden');
                if (icon) {
                    icon.classList.toggle('rotate-180');
                }
            }
        }

        // Mobile Sidebar Toggle
        document.getElementById('mobile-sidebar-toggle')?.addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });

        // Sidebar Toggle (close)
        document.getElementById('sidebar-toggle')?.addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });
    </script>

    <!-- CKEditor -->
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script>
        if (document.querySelector('#ckeditor')) {
            ClassicEditor
                .create(document.querySelector('#ckeditor'))
                .catch(error => {
                    console.error(error);
                });
        }
    </script>

</body>

</html>