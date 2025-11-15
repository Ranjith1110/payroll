@extends('admin.layouts.mainwithoutauth')
@section('title', 'Sign Up - HRPro')
@section('content')

<body class="min-h-screen flex flex-col justify-between bg-cover bg-center bg-no-repeat bg-fixed"
    style="background-image: url('{{ asset('images/login-bg.jpg') }}')">

    <!-- Main Section -->
    <div class="bg-white/80 flex flex-grow items-center justify-center px-6 md:px-12">
        <div class="bg-white shadow-lg rounded-2xl flex flex-col md:flex-row items-center justify-center w-full max-w-4xl mx-auto">

            <!-- Left: enquiry Form -->
            <div class="w-full md:w-1/2 max-w-md rounded-2xl p-8">
                <div class="text-center mb-8">
                    <h1 class="text-2xl font-bold text-gray-800">Enquiry form</h1>
                </div>

                <!-- enquiry Form -->
                <form action="{{ route('enquiry.store') }}" method="POST">
                    @csrf

                    <!-- Company Name -->
                    <div class="mb-4">
                        <input type="text" name="company_name" id="company_name" placeholder="Company Name"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#159AFF] focus:outline-none"
                            required>
                        @error('company_name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <input type="email" name="email" id="email" placeholder="Email Address"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#159AFF] focus:outline-none"
                            required>
                        @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="mb-4">
                        <input type="text" name="phone" id="phone" placeholder="Phone Number"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#159AFF] focus:outline-none">
                        @error('phone')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Employee Count -->
                    <div class="mb-4">
                        <input type="number" name="employee_count" id="employee_count" placeholder="Number of Employees"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#159AFF] focus:outline-none">
                        @error('employee_count')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Signup Button -->
                    <button type="submit"
                        class="w-full bg-[#159AFF] hover:bg-[#046bba] text-white font-semibold py-3 rounded-lg transition-all duration-300">
                        Sign Up Now
                    </button>
                </form>

                <!-- Success Message -->
                @if (session('success'))
                <p class="text-green-600 text-center mt-3 font-medium">{{ session('success') }}</p>
                @endif


                <!-- Already Have Account -->
                <p class="text-center text-gray-600 mt-6 text-sm">
                    Already have an account?
                    <a href="{{ url('/sign-in') }}" class="text-[#159AFF] font-medium hover:underline">Sign In</a>
                </p>
            </div>

            <!-- Right: Illustration -->
            <div class="hidden md:flex items-center justify-center w-full md:w-1/2 mt-10 md:mt-0">
                <img src="{{ asset('images/signup-img.png') }}" alt="Signup Illustration" class="w-3/4 max-w-sm">
            </div>
        </div>
    </div>

</body>
@endsection