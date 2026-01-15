<?php
require_once 'config.php';

// Get count for stats only
$query = "SELECT COUNT(*) as total FROM user";
$result = mysqli_query($conn, $query);
$totalUsers = mysqli_fetch_assoc($result)['total'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD User - Tailwind CSS</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#10b981',
                        secondary: '#059669',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gradient-to-br from-green-100 via-emerald-50 to-teal-100 min-h-screen">
    <!-- Menu Bar -->
    <nav class="menu-bar fixed w-full z-50 bg-white/95 backdrop-blur-sm shadow-md">
        <div class="container mx-auto px-6">
            <div class="flex items-center justify-between py-4">
                <!-- Logo & Title -->
                <div class="flex items-center space-x-3">
                    <div class="gradient-bg text-white p-2.5 rounded-xl shadow-lg">
                        <i class="fas fa-users-cog text-xl"></i>
                    </div>
                    <div>
                        <h1 class="font-bold text-lg text-gray-800 leading-tight">CRUD Application</h1>
                        <p class="text-sm gradient-text font-semibold">User Management</p>
                    </div>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="#dashboard" class="px-4 py-2 text-gray-700 hover:text-green-600 hover:bg-green-50 rounded-lg transition-all font-medium">
                        <i class="fas fa-home mr-1"></i> Dashboard
                    </a>

                    <!-- Dropdown: Data -->
                    <div class="dropdown">
                        <button class="px-4 py-2 text-gray-700 hover:text-green-600 hover:bg-green-50 rounded-lg transition-all font-medium flex items-center">
                            <i class="fas fa-database mr-1"></i> Data
                            <i class="fas fa-chevron-down ml-1 text-xs"></i>
                        </button>
                        <div class="dropdown-menu">
                            <a href="#users"><i class="fas fa-users"></i>Data User</a>
                            <a href="#export"><i class="fas fa-file-export"></i>Export Data</a>
                            <a href="#import"><i class="fas fa-file-import"></i>Import Data</a>
                            <a href="#backup"><i class="fas fa-database"></i>Backup Database</a>
                        </div>
                    </div>

                    <!-- Dropdown: Laporan -->
                    <div class="dropdown">
                        <button class="px-4 py-2 text-gray-700 hover:text-green-600 hover:bg-green-50 rounded-lg transition-all font-medium flex items-center">
                            <i class="fas fa-chart-line mr-1"></i> Laporan
                            <i class="fas fa-chevron-down ml-1 text-xs"></i>
                        </button>
                        <div class="dropdown-menu">
                            <a href="#laporan-user"><i class="fas fa-user-check"></i>Laporan User</a>
                            <a href="#statistik"><i class="fas fa-chart-bar"></i>Statistik</a>
                            <a href="#activity"><i class="fas fa-history"></i>Activity Log</a>
                        </div>
                    </div>

                    <!-- Dropdown: Pengaturan -->
                    <div class="dropdown">
                        <button class="px-4 py-2 text-gray-700 hover:text-green-600 hover:bg-green-50 rounded-lg transition-all font-medium flex items-center">
                            <i class="fas fa-cog mr-1"></i> Pengaturan
                            <i class="fas fa-chevron-down ml-1 text-xs"></i>
                        </button>
                        <div class="dropdown-menu">
                            <a href="#profil"><i class="fas fa-user-circle"></i>Profil</a>
                            <a href="#sistem"><i class="fas fa-wrench"></i>Sistem</a>
                            <a href="#security"><i class="fas fa-shield-alt"></i>Keamanan</a>
                        </div>
                    </div>

                    <a href="#bantuan" class="px-4 py-2 text-gray-700 hover:text-green-600 hover:bg-green-50 rounded-lg transition-all font-medium">
                        <i class="fas fa-question-circle mr-1"></i> Bantuan
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-gray-700 text-2xl hover:text-green-600 transition-colors">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200">
            <div class="container mx-auto px-6 py-4">
                <a href="#dashboard" class="block py-3 px-4 text-gray-700 hover:bg-green-50 hover:text-green-600 rounded-lg transition-all font-medium">
                    <i class="fas fa-home mr-2"></i> Dashboard
                </a>

                <!-- Mobile Dropdown: Data -->
                <div class="mobile-dropdown">
                    <button class="mobile-dropdown-toggle w-full text-left py-3 px-4 text-gray-700 hover:bg-green-50 hover:text-green-600 rounded-lg transition-all font-medium flex items-center justify-between">
                        <span><i class="fas fa-database mr-2"></i> Data</span>
                        <i class="fas fa-chevron-down text-sm transition-transform"></i>
                    </button>
                    <div class="mobile-dropdown-menu">
                        <a href="#users"><i class="fas fa-users mr-2"></i>Data User</a>
                        <a href="#export"><i class="fas fa-file-export mr-2"></i>Export Data</a>
                        <a href="#import"><i class="fas fa-file-import mr-2"></i>Import Data</a>
                        <a href="#backup"><i class="fas fa-database mr-2"></i>Backup Database</a>
                    </div>
                </div>

                <!-- Mobile Dropdown: Laporan -->
                <div class="mobile-dropdown">
                    <button class="mobile-dropdown-toggle w-full text-left py-3 px-4 text-gray-700 hover:bg-green-50 hover:text-green-600 rounded-lg transition-all font-medium flex items-center justify-between">
                        <span><i class="fas fa-chart-line mr-2"></i> Laporan</span>
                        <i class="fas fa-chevron-down text-sm transition-transform"></i>
                    </button>
                    <div class="mobile-dropdown-menu">
                        <a href="#laporan-user"><i class="fas fa-user-check mr-2"></i>Laporan User</a>
                        <a href="#statistik"><i class="fas fa-chart-bar mr-2"></i>Statistik</a>
                        <a href="#activity"><i class="fas fa-history mr-2"></i>Activity Log</a>
                    </div>
                </div>

                <!-- Mobile Dropdown: Pengaturan -->
                <div class="mobile-dropdown">
                    <button class="mobile-dropdown-toggle w-full text-left py-3 px-4 text-gray-700 hover:bg-green-50 hover:text-green-600 rounded-lg transition-all font-medium flex items-center justify-between">
                        <span><i class="fas fa-cog mr-2"></i> Pengaturan</span>
                        <i class="fas fa-chevron-down text-sm transition-transform"></i>
                    </button>
                    <div class="mobile-dropdown-menu">
                        <a href="#profil"><i class="fas fa-user-circle mr-2"></i>Profil</a>
                        <a href="#sistem"><i class="fas fa-wrench mr-2"></i>Sistem</a>
                        <a href="#security"><i class="fas fa-shield-alt mr-2"></i>Keamanan</a>
                    </div>
                </div>

                <a href="#bantuan" class="block py-3 px-4 text-gray-700 hover:bg-green-50 hover:text-green-600 rounded-lg transition-all font-medium">
                    <i class="fas fa-question-circle mr-2"></i> Bantuan
                </a>
            </div>
        </div>
    </nav>

    <!-- Background Pattern -->
    <div class="fixed inset-0 z-0 opacity-10">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, #10b981 1px, transparent 0); background-size: 40px 40px;"></div>
    </div>

    <div class="container mx-auto px-4 pt-28 pb-8 relative z-10">
        <!-- Header -->
        <div class="gradient-bg rounded-3xl shadow-2xl p-8 mb-8 card-hover">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="text-white">
                    <h1 class="text-4xl font-bold mb-2 flex items-center gap-3">
                        <i class="fas fa-users-cog"></i>
                        Manajemen Data User
                    </h1>
                    <p class="text-green-100 text-lg">Kelola data user dengan mudah menggunakan Tailwind CSS</p>
                    <div class="mt-3 flex gap-2 items-center">
                        <span class="bg-white/20 backdrop-blur-sm px-4 py-1 rounded-full text-sm">
                            <i class="fas fa-database"></i> <span id="totalDataCount"><?= $totalUsers ?></span> Data
                        </span>
                        <span class="bg-white/20 backdrop-blur-sm px-4 py-1 rounded-full text-sm">
                            <i class="fas fa-code"></i> PHP Native
                        </span>
                    </div>
                </div>
                <button onclick="openAddModal()" class="bg-white text-green-600 hover:bg-green-50 px-8 py-4 rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300">
                    <i class="fas fa-plus-circle mr-2"></i>
                    Tambah User
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-lg p-6 card-hover border-t-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold uppercase">Total User</p>
                        <h3 class="text-3xl font-bold gradient-text mt-1" id="totalUserCount"><?= $totalUsers ?></h3>
                    </div>
                    <div class="bg-green-100 p-4 rounded-xl">
                        <i class="fas fa-users text-green-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 card-hover border-t-4 border-emerald-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold uppercase">Teknologi</p>
                        <h3 class="text-2xl font-bold text-emerald-600 mt-1">Tailwind CSS</h3>
                    </div>
                    <div class="bg-emerald-100 p-4 rounded-xl">
                        <i class="fas fa-palette text-emerald-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 card-hover border-t-4 border-teal-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold uppercase">Status</p>
                        <h3 class="text-2xl font-bold text-teal-600 mt-1">Active</h3>
                    </div>
                    <div class="bg-teal-100 p-4 rounded-xl">
                        <i class="fas fa-check-circle text-teal-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Device Info Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6 card-hover border-t-4 border-blue-500">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold uppercase">Informasi Perangkat</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-xl">
                        <i class="fas fa-laptop text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500 flex items-center">
                            <i class="fas fa-desktop mr-2 text-blue-500 w-4 text-xs"></i>
                            OS
                        </span>
                        <span class="font-semibold text-gray-800 text-xs" id="osInfo">-</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500 flex items-center">
                            <i class="fas fa-mobile-alt mr-2 text-blue-500 w-4 text-xs"></i>
                            Device
                        </span>
                        <span class="font-semibold text-gray-800 text-xs" id="deviceInfo">-</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500 flex items-center">
                            <i class="fas fa-globe mr-2 text-blue-500 w-4 text-xs"></i>
                            Browser
                        </span>
                        <span class="font-semibold text-gray-800 text-xs" id="browserInfo">-</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden card-hover">
            <div class="gradient-bg p-6">
                <h2 class="text-2xl font-bold text-white flex items-center gap-2">
                    <i class="fas fa-table"></i>
                    Daftar Data User
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table id="userTable" class="w-full display">
                    <thead class="bg-gradient-to-r from-green-600 to-emerald-600 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">
                                <i class="fas fa-hashtag mr-2"></i>No
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">
                                <i class="fas fa-user mr-2"></i>Nama
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">
                                <i class="fas fa-id-card mr-2"></i>Username
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">
                                <i class="fas fa-map-marker-alt mr-2"></i>Alamat
                            </th>
                            <th class="px-6 py-4 text-center text-sm font-bold uppercase tracking-wider">
                                <i class="fas fa-cogs mr-2"></i>Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <!-- Data will be loaded via AJAX -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center">
            <p class="text-gray-600 font-medium">
                <i class="fas fa-code text-green-600"></i> Made with
                <i class="fas fa-heart text-red-500 animate-pulse"></i> using
                <span class="gradient-text font-bold">PHP Native</span> &
                <span class="gradient-text font-bold">Tailwind CSS</span>
            </p>
        </div>
    </div>

    <!-- Modal Form User -->
    <div id="userModal" class="hidden fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-50 flex items-center justify-center p-4 animate-fade-in">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-y-auto animate-slide-down">
            <div class="gradient-bg p-6 rounded-t-3xl">
                <div class="flex justify-between items-center">
                    <h3 class="text-2xl font-bold text-white flex items-center gap-2">
                        <i class="fas fa-user-edit"></i>
                        <span id="modalTitle">Tambah User Baru</span>
                    </h3>
                    <button onclick="closeModal()" class="text-white hover:text-gray-200 text-2xl transition-colors">
                        <i class="fas fa-times-circle"></i>
                    </button>
                </div>
            </div>

            <form id="userForm" class="p-6 space-y-5">
                <input type="hidden" name="id" id="userId">
                <input type="hidden" name="action" id="action" value="tambah">

                <div>
                    <label class="block text-gray-700 font-semibold mb-2 flex items-center gap-2">
                        <i class="fas fa-user text-green-600"></i>
                        Nama Lengkap
                    </label>
                    <input type="text" id="nama" name="nama" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-green-500 focus:ring focus:ring-green-200 transition-all outline-none" placeholder="Masukkan nama lengkap">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2 flex items-center gap-2">
                        <i class="fas fa-id-card text-emerald-600"></i>
                        Username
                    </label>
                    <input type="text" id="username" name="username" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-emerald-500 focus:ring focus:ring-emerald-200 transition-all outline-none" placeholder="Masukkan username">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2 flex items-center gap-2">
                        <i class="fas fa-lock text-teal-600"></i>
                        Password
                    </label>
                    <input type="password" id="password" name="password" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-teal-500 focus:ring focus:ring-teal-200 transition-all outline-none" placeholder="Masukkan password">
                    <p id="passwordHelp" class="hidden mt-2 text-sm text-gray-500 flex items-center gap-1">
                        <i class="fas fa-info-circle"></i>
                        Kosongkan jika tidak ingin mengubah password
                    </p>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2 flex items-center gap-2">
                        <i class="fas fa-map-marker-alt text-green-600"></i>
                        Alamat
                    </label>
                    <textarea id="alamat" name="alamat" rows="3" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-green-500 focus:ring focus:ring-green-200 transition-all outline-none resize-none" placeholder="Masukkan alamat lengkap"></textarea>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal()" class="flex-1 px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl font-semibold transition-all duration-200">
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                    <button type="submit" id="submitButton" class="flex-1 px-6 py-3 gradient-bg hover:shadow-xl text-white rounded-xl font-semibold transition-all duration-200 transform hover:scale-105">
                        <i class="fas fa-save mr-2"></i>Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Delete -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-50 flex items-center justify-center p-4 animate-fade-in">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full animate-slide-down">
            <div class="bg-gradient-to-r from-red-500 to-pink-500 p-6 rounded-t-3xl">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white">Konfirmasi Hapus</h3>
                </div>
            </div>

            <div class="p-6">
                <p class="text-gray-700 text-lg mb-6">
                    <i class="fas fa-trash-alt text-red-500 mr-2"></i>
                    Apakah Anda yakin ingin menghapus data user ini?
                </p>
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-6">
                    <p class="text-red-700 text-sm font-semibold">
                        <i class="fas fa-info-circle mr-2"></i>
                        Data yang dihapus tidak dapat dikembalikan!
                    </p>
                </div>

                <div class="flex gap-3">
                    <button onclick="closeDeleteModal()" class="flex-1 px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl font-semibold transition-all duration-200">
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                    <button onclick="confirmDelete()" class="flex-1 px-6 py-3 bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 text-white rounded-xl font-semibold transition-all duration-200 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-trash-alt mr-2"></i>Ya, Hapus!
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Container -->
    <div id="alertContainer" class="fixed top-4 right-4 z-[60] space-y-2"></div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>

    <!-- Page Specific Script - DataTables & CRUD Functions -->
    <script>
        $(document).ready(function() {
            // Initialize DataTables with server-side processing
            var table = $('#userTable').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "datatables_server.php",
                    "type": "GET"
                },
                "columns": [{
                        "data": 0
                    }, // No
                    {
                        "data": 1
                    }, // Nama
                    {
                        "data": 2
                    }, // Username
                    {
                        "data": 3
                    }, // Alamat
                    {
                        "data": 4
                    } // Aksi
                ],
                "pageLength": 10,
                "lengthMenu": [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],
                "ordering": true,
                "searching": true,
                "language": {
                    "processing": "<i class='fas fa-spinner fa-spin text-4xl text-green-600'></i> <br> Memuat data...",
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Data tidak ditemukan",
                    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                    "infoEmpty": "Tidak ada data yang tersedia",
                    "infoFiltered": "(difilter dari _MAX_ total data)",
                    "search": "Cari:",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                },
                "columnDefs": [{
                    "orderable": false,
                    "targets": 4 // Disable sorting on action column
                }],
                "drawCallback": function(settings) {
                    // Update total count after each draw
                    var api = this.api();
                    $('#totalDataCount').text(api.page.info().recordsTotal);
                    $('#totalUserCount').text(api.page.info().recordsTotal);
                }
            });

            // Form submit handler
            $('#userForm').on('submit', function(e) {
                e.preventDefault();

                // Validation
                if ($('#action').val() === 'tambah' && !$('#password').val()) {
                    showAlert('error', 'Password harus diisi!');
                    return false;
                }

                // Show loading
                $('#submitButton').html('<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...').prop('disabled', true);

                $.ajax({
                    url: 'proses.php',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        $('#submitButton').html('<i class="fas fa-save mr-2"></i>Simpan Data').prop('disabled', false);
                        if (response.status === 'success') {
                            closeModal();
                            showAlert('success', response.message);
                            setTimeout(function() {
                                $('#userTable').DataTable().ajax.reload();
                            }, 1000);
                        } else {
                            showAlert('error', response.message);
                        }
                    },
                    error: function() {
                        $('#submitButton').html('<i class="fas fa-save mr-2"></i>Simpan Data').prop('disabled', false);
                        showAlert('error', 'Terjadi kesalahan. Silakan coba lagi.');
                    }
                });
            });
        });

        // Open Add Modal - Specific for User Form
        function openAddModal() {
            resetForm('userForm', 'action');
            document.getElementById('modalTitle').textContent = 'Tambah User Baru';
            document.getElementById('action').value = 'tambah';
            document.getElementById('submitButton').innerHTML = '<i class="fas fa-save mr-2"></i>Simpan Data';
            document.getElementById('passwordHelp').classList.add('hidden');
            document.getElementById('password').setAttribute('required', 'required');
            document.getElementById('userModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        // Close Modal - Specific for User Form
        function closeModal() {
            closeModal('userModal', 'userForm', 'action');
        }

        // Edit User
        function editUser(id) {
            $.ajax({
                url: 'proses.php',
                type: 'GET',
                data: {
                    action: 'get',
                    id: id
                },
                dataType: 'json',
                success: function(data) {
                    document.getElementById('userId').value = data.id;
                    document.getElementById('nama').value = data.nama;
                    document.getElementById('username').value = data.username;
                    document.getElementById('alamat').value = data.alamat;
                    document.getElementById('password').value = '';
                    document.getElementById('action').value = 'update';
                    document.getElementById('modalTitle').textContent = 'Edit Data User';
                    document.getElementById('submitButton').innerHTML = '<i class="fas fa-save mr-2"></i>Update Data';
                    document.getElementById('passwordHelp').classList.remove('hidden');
                    document.getElementById('password').removeAttribute('required');
                    document.getElementById('userModal').classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                },
                error: function() {
                    showAlert('error', 'Gagal mengambil data user');
                }
            });
        }

        // Delete User Variables
        let deleteUserId = null;

        // Delete User
        function deleteUser(id) {
            deleteUserId = id;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        // Close Delete Modal
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
            deleteUserId = null;
        }

        // Confirm Delete
        function confirmDelete() {
            if (deleteUserId) {
                $.ajax({
                    url: 'proses.php',
                    type: 'POST',
                    data: {
                        action: 'delete',
                        id: deleteUserId
                    },
                    dataType: 'json',
                    success: function(response) {
                        closeDeleteModal();
                        if (response.status === 'success') {
                            showAlert('success', response.message);
                            setTimeout(function() {
                                $('#userTable').DataTable().ajax.reload();
                            }, 1000);
                        } else {
                            showAlert('error', response.message);
                        }
                    },
                    error: function() {
                        closeDeleteModal();
                        showAlert('error', 'Gagal menghapus data');
                    }
                });
            }
        }

        // Close modal when clicking outside
        document.getElementById('userModal').addEventListener('click', function(e) {
            if (e.target === this) {
                document.getElementById('userModal').classList.add('hidden');
                document.body.style.overflow = 'auto';
                resetForm('userForm', 'action');
            }
        });

        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        // Detect Device and OS Information
        function detectDeviceInfo() {
            const userAgent = navigator.userAgent;

            // Detect OS
            let os = 'Unknown OS';
            if (userAgent.indexOf('Win') !== -1) os = 'Windows';
            else if (userAgent.indexOf('Mac') !== -1) os = 'MacOS';
            else if (userAgent.indexOf('Linux') !== -1) os = 'Linux';
            else if (userAgent.indexOf('Android') !== -1) os = 'Android';
            else if (userAgent.indexOf('iPhone') !== -1 || userAgent.indexOf('iPad') !== -1) os = 'iOS';

            // Detect Device Type
            let device = 'Desktop';
            if (/Mobi|Android/i.test(userAgent)) {
                device = 'Mobile';
            } else if (/Tablet|iPad/i.test(userAgent)) {
                device = 'Tablet';
            }

            // Detect Browser
            let browser = 'Unknown';
            if (userAgent.indexOf('Firefox') !== -1) {
                browser = 'Firefox';
            } else if (userAgent.indexOf('Opera') !== -1 || userAgent.indexOf('OPR') !== -1) {
                browser = 'Opera';
            } else if (userAgent.indexOf('Edg') !== -1) {
                browser = 'Edge';
            } else if (userAgent.indexOf('Chrome') !== -1) {
                browser = 'Chrome';
            } else if (userAgent.indexOf('Safari') !== -1) {
                browser = 'Safari';
            } else if (userAgent.indexOf('MSIE') !== -1 || userAgent.indexOf('Trident') !== -1) {
                browser = 'IE';
            }

            // Update UI
            document.getElementById('osInfo').textContent = os;
            document.getElementById('deviceInfo').textContent = device;
            document.getElementById('browserInfo').textContent = browser;
        }

        // Call on page load
        detectDeviceInfo();
    </script>
</body>

</html>