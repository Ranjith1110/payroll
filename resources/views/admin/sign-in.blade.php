@extends('admin.layouts.mainwithoutauth')
@section('title', 'Sign In - HRPro')
@section('content')
<body class="min-h-screen flex flex-col justify-between bg-cover bg-center bg-no-repeat bg-fixed"
    style="background-image: url('{{ asset('images/login-bg.jpg') }}')">

    <!-- Main Section -->
    <div class="bg-white/80 flex flex-grow items-center justify-center px-6 md:px-12">
        <div
            class="bg-white shadow-lg md:p-8 rounded-2xl flex flex-col md:flex-row items-center justify-center w-full max-w-4xl mx-auto">

            <!-- Left: Login Form -->
            <div class="w-full md:w-1/2 max-w-md rounded-2xl p-8 md:p-10">
                <div class="text-center mb-8">
                    <h1 class="text-2xl font-bold text-gray-800" id="loginTitle">Sign in</h1>
                    <p class="text-gray-500 text-sm mt-2">to access HRPro</p>
                </div>

                <!-- Tab Buttons -->
                <div class="flex justify-between border-b border-gray-300 mb-8">
                    <button id="hrTab"
                        class="w-1/2 py-3 text-center font-semibold text-gray-500 border-b-2 border-transparent hover:text-[#159AFF] transition duration-300">
                        <i class="fa-solid fa-user-tie mr-2"></i> HR Sign In
                    </button>
                    <button id="userTab"
                        class="w-1/2 py-3 text-center font-semibold text-[#159AFF] border-b-2 border-[#159AFF] transition duration-300">
                        <i class="fa-solid fa-user mr-2"></i> User Sign In
                    </button>
                </div>

                <!-- HR Form -->
                <form id="hrForm" class="hidden">
                    <div class="mb-5">
                        <input type="text" name="hr_email" id="hr_email" placeholder="HR Email ID"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#159AFF] focus:outline-none">
                    </div>
                    <div class="mb-5">
                        <input type="password" name="hr_password" id="hr_password" placeholder="Password"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#159AFF] focus:outline-none">
                    </div>
                    <button type="submit"
                        class="w-full bg-[#159AFF] hover:bg-[#046bba] text-white font-semibold py-3 rounded-lg transition-all duration-300">
                        Sign In
                    </button>
                </form>

                <!-- User Form -->
                <form id="userForm">
                    <div class="mb-5">
                        <input type="text" name="email_or_phone" id="email_or_phone"
                            placeholder="Email address or mobile number"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#159AFF] focus:outline-none">
                    </div>

                    <!-- Password field for email -->
                    <div class="mb-5 hidden" id="passwordField">
                        <input type="password" id="password" name="password" placeholder="Password"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#159AFF] focus:outline-none">
                    </div>

                    <!-- OTP field for phone -->
                    <div class="mb-5 hidden" id="otpField">
                        <input type="text" id="otp" name="otp" placeholder="Enter OTP"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#159AFF] focus:outline-none">
                        <button type="button" id="getOtpBtn"
                            class="mt-3 w-full bg-gray-100 text-[#159AFF] font-semibold py-2 rounded-lg border border-[#159AFF] hover:bg-[#159AFF] hover:text-white transition-all duration-300">
                            Get OTP
                        </button>
                    </div>

                    <button type="submit"
                        class="w-full bg-[#159AFF] hover:bg-[#046bba] text-white font-semibold py-3 rounded-lg transition-all duration-300 mt-3">
                        Sign In
                    </button>
                </form>

                <!-- Signup -->
                <p class="text-center text-gray-600 mt-8 text-sm">
                    Enquiry for an account?
                    <a href="{{ url('/enquiry') }}" class="text-[#159AFF] font-medium hover:underline">Enquiry now</a>
                </p>
            </div>

            <!-- Right: Illustration -->
            <div class="hidden md:flex items-center justify-center w-full md:w-1/2 mt-10 md:mt-0">
                <img src="{{ asset('images/signin-img.png') }}" alt="Login Illustration" class="w-3/4 max-w-sm">
            </div>
        </div>
    </div>

    <!-- Script -->
    <script>
        const hrTab = document.getElementById('hrTab');
        const userTab = document.getElementById('userTab');
        const hrForm = document.getElementById('hrForm');
        const userForm = document.getElementById('userForm');
        const loginTitle = document.getElementById('loginTitle');

        const emailOrPhone = document.getElementById('email_or_phone');
        const passwordField = document.getElementById('passwordField');
        const otpField = document.getElementById('otpField');
        const getOtpBtn = document.getElementById('getOtpBtn');

        // Tab switch logic
        hrTab.addEventListener('click', () => {
            hrTab.classList.add('text-[#159AFF]', 'border-[#159AFF]');
            hrTab.classList.remove('text-gray-500', 'border-transparent');
            userTab.classList.remove('text-[#159AFF]', 'border-[#159AFF]');
            userTab.classList.add('text-gray-500', 'border-transparent');
            hrForm.classList.remove('hidden');
            userForm.classList.add('hidden');
            loginTitle.textContent = 'HR Sign In';
        });

        userTab.addEventListener('click', () => {
            userTab.classList.add('text-[#159AFF]', 'border-[#159AFF]');
            userTab.classList.remove('text-gray-500', 'border-transparent');
            hrTab.classList.remove('text-[#159AFF]', 'border-[#159AFF]');
            hrTab.classList.add('text-gray-500', 'border-transparent');
            userForm.classList.remove('hidden');
            hrForm.classList.add('hidden');
            loginTitle.textContent = 'User Sign In';
        });

        // Detect input type (email or phone)
        emailOrPhone.addEventListener('input', function() {
            const value = this.value.trim();
            const isPhone = /^[0-9]{10}$/.test(value);
            const isEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);

            if (isPhone) {
                passwordField.classList.add('hidden');
                otpField.classList.remove('hidden');
            } else if (isEmail) {
                otpField.classList.add('hidden');
                passwordField.classList.remove('hidden');
            } else {
                otpField.classList.add('hidden');
                passwordField.classList.add('hidden');
            }
        });

        // OTP button (you can connect backend here later)
        getOtpBtn.addEventListener('click', () => {
            alert('OTP sent to your mobile number!');
        });
    </script>

</body>
@endsection