<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CRUD Application</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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

<body class="bg-gradient-to-br from-green-100 via-emerald-50 to-teal-100 min-h-screen flex items-center justify-center">
    <!-- Background Pattern -->
    <div class="fixed inset-0 z-0 opacity-10">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, #10b981 1px, transparent 0); background-size: 40px 40px;"></div>
    </div>

    <!-- Login Container -->
    <div class="relative z-10 w-full max-w-md px-6">
        <!-- Logo & Title -->
        <div class="text-center mb-8 animate-fade-in">
            <div class="inline-block gradient-bg text-white p-4 rounded-3xl shadow-2xl mb-4">
                <i class="fas fa-users-cog text-5xl"></i>
            </div>
            <h1 class="text-4xl font-bold gradient-text mb-2">CRUD Application</h1>
            <p class="text-gray-600 text-lg">User Management System</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-3xl shadow-2xl p-8 card-hover">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">
                    <i class="fas fa-sign-in-alt mr-2 text-green-600"></i>
                    Login ke Sistem
                </h2>
                <p class="text-gray-500">Masukkan kredensial Anda untuk melanjutkan</p>
            </div>

            <form id="loginForm" method="POST">
                <!-- Username -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-user mr-2 text-green-600"></i>
                        Username
                    </label>
                    <input type="text" name="username" id="username" required
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none transition-all"
                        placeholder="Masukkan username Anda">
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-lock mr-2 text-green-600"></i>
                        Password
                    </label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none transition-all pr-12"
                            placeholder="Masukkan password Anda">
                        <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-green-600 transition-colors">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="remember" class="w-5 h-5 text-green-600 border-gray-300 rounded focus:ring-2 focus:ring-green-200">
                        <span class="ml-2 text-gray-700">Ingat Saya</span>
                    </label>
                    <a href="#" class="text-green-600 hover:text-green-700 font-semibold transition-colors">
                        Lupa Password?
                    </a>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="submitBtn"
                    class="w-full gradient-bg text-white py-4 rounded-xl font-bold text-lg shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Login Sekarang
                </button>
            </form>

            <!-- Divider -->
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t-2 border-gray-200"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white text-gray-500 font-semibold">ATAU</span>
                </div>
            </div>

            <!-- Register Link -->
            <div class="text-center mb-6">
                <p class="text-gray-600">
                    Belum punya akun?
                    <a href="#" class="text-green-600 hover:text-green-700 font-bold transition-colors">
                        Daftar Sekarang
                    </a>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-6 text-gray-600">
            <p class="text-sm">
                <i class="fas fa-shield-alt mr-1"></i>
                Sistem dilindungi dengan enkripsi end-to-end
            </p>
        </div>
    </div>

    <!-- Alert Container -->
    <div id="alertContainer" class="fixed top-4 right-4 z-[60] space-y-2"></div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        // Toggle Password Visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Form Submit Handler
        $('#loginForm').on('submit', function(e) {
            e.preventDefault();

            const username = $('#username').val();
            const password = $('#password').val();

            // Validation
            if (!username || !password) {
                showAlert('error', 'Username dan password harus diisi!');
                return false;
            }

            // Show loading
            $('#submitBtn').html('<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...').prop('disabled', true);

            // Simulate login (replace with actual AJAX call to your backend)
            setTimeout(function() {
                // Success simulation
                showAlert('success', 'Login berhasil! Mengalihkan...');
                setTimeout(function() {
                    window.location.href = 'index.php';
                }, 1500);

                // Uncomment below for actual login implementation
                /*
                $.ajax({
                    url: 'auth.php',
                    type: 'POST',
                    data: {
                        action: 'login',
                        username: username,
                        password: password
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#submitBtn').html('<i class="fas fa-sign-in-alt mr-2"></i>Login Sekarang').prop('disabled', false);
                        if (response.status === 'success') {
                            showAlert('success', response.message);
                            setTimeout(function() {
                                window.location.href = 'index.php';
                            }, 1500);
                        } else {
                            showAlert('error', response.message);
                        }
                    },
                    error: function() {
                        $('#submitBtn').html('<i class="fas fa-sign-in-alt mr-2"></i>Login Sekarang').prop('disabled', false);
                        showAlert('error', 'Terjadi kesalahan. Silakan coba lagi.');
                    }
                });
                */
            }, 1500);
        });

        // Show Alert Function
        function showAlert(type, message) {
            const alertContainer = document.getElementById('alertContainer');
            const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
            const bgColor = type === 'success' ? 'from-green-500 to-emerald-500' : 'from-red-500 to-pink-500';

            const alertDiv = document.createElement('div');
            alertDiv.className = `bg-gradient-to-r ${bgColor} text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3 min-w-[300px] animate-slide-down`;
            alertDiv.innerHTML = `
                <i class="fas ${icon} text-2xl"></i>
                <span class="font-semibold">${message}</span>
            `;

            alertContainer.appendChild(alertDiv);

            setTimeout(function() {
                alertDiv.style.opacity = '0';
                alertDiv.style.transform = 'translateX(100%)';
                alertDiv.style.transition = 'all 0.5s ease';
                setTimeout(function() {
                    alertDiv.remove();
                }, 500);
            }, 3500);
        }

        // Auto-focus on username field
        window.onload = function() {
            document.getElementById('username').focus();
        };
    </script>
</body>

</html>