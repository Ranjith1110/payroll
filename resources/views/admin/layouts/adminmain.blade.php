<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - HRPro')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite('resources/css/app.css')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        body {
            font-family: "Poppins", sans-serif;
            background-color: #f9fafb;
        }

        :root {
            --primary: #159AFF;
            --sidebar-bg: #313955;
        }
    </style>
</head>

<body class="">

    <!-- Navbar -->
    <header class="bg-white text-[#159AFF] flex justify-between items-center px-2 md:px-6 py-3 shadow-md fixed top-0 left-0 w-full z-40">
        <div class="flex items-center space-x-1 md:space-x-4">
            <!-- Hamburger menu -->
            <button id="menu-btn" class="flex flex-col justify-between w-8 h-8 p-2 rounded-md focus:outline-none group bg-[#313955]">
                <span class="block h-1 bg-white rounded group-[.active]:rotate-45 group-[.active]:translate-y-2 transition"></span>
                <span class="block h-1 bg-white rounded group-[.active]:opacity-0 transition"></span>
                <span class="block h-1 bg-white rounded group-[.active]:-rotate-45 group-[.active]:-translate-y-2 transition"></span>
            </button>
            <h1 class="text-lg md:text-2xl font-extrabold tracking-wide bg-[#313955] bg-clip-text text-transparent select-none">
                HRPro Dashboard
            </h1>
        </div>

        <div class="flex items-center space-x-1 md:space-x-4">
            <span class="hidden md:inline-block font-medium text-gray-700">Welcome, Admin</span>
            <img src="https://i.pravatar.cc/40" alt="User Avatar" class="rounded-full w-8 h-8 md:w-10 md:h-10 border-2 border-[#4F46E5] shadow">
            <button
                class="bg-[#4F46E5] text-white px-2 md:px-4 py-1 md:py-2 rounded-lg text-sm font-semibold flex items-center transition hover:bg-[#3730a3]">
                <i class="fa-solid fa-right-from-bracket mr-1 md:mr-2 mt-[1px]"></i> Logout
            </button>
        </div>
    </header>

    <div class="flex pt-16 h-screen overflow-hidden">

        <!-- Sidebar -->
        <aside id="sidebar"
            class="fixed md:relative top-0 left-0 h-full w-72 bg-[#313955] text-white flex flex-col transition-all duration-300 z-30 md:translate-x-0 -translate-x-full md:w-72">
            <nav class="mt-20 md:mt-4 flex-1 overflow-y-auto">
                <ul class="space-y-2 text-base font-medium">

                    <!-- Dashboard -->
                    <li>
                        <a href="{{ route('admin.dashboard.dashboard') }}"
                            class="flex items-center px-6 py-3 rounded-lg hover:bg-white/20 {{ Route::is('admin.dashboard.dashboard') ? 'bg-white/20 font-semibold' : '' }}">
                            <i class="fa-solid fa-gauge w-10 text-center mr-1"></i>
                            <span class="sidebar-text">Dashboard</span>
                        </a>
                    </li>

                    <!-- Company Enquiries -->
                    <li>
                        <a href="{{ route('admin.dashboard.company-enquiries') }}"
                            class="flex items-center px-6 py-3 rounded-lg hover:bg-white/20 {{ Route::is('admin.dashboard.company-enquiries') ? 'bg-white/20 font-semibold' : '' }}">
                            <i class="fa-solid fa-building w-10 text-center mr-1"></i>
                            <span class="sidebar-text">Company Enquiries</span>
                        </a>
                    </li>

                    <!-- Organization List -->
                    <li>
                        <a href="{{ route('admin.dashboard.organization-list') }}"
                            class="flex items-center px-6 py-3 rounded-lg hover:bg-white/20 {{ Route::is('admin.dashboard.organization-list') ? 'bg-white/20 font-semibold' : '' }}">
                            <i class="fa-solid fa-users w-10 text-center mr-1"></i>
                            <span class="sidebar-text">Organization List</span>
                        </a>
                    </li>

                    <!-- Roles -->
                    <li>
                        <a href="{{ route('admin.dashboard.roles') }}"
                            class="flex items-center px-6 py-3 rounded-lg hover:bg-white/20 {{ Route::is('admin.dashboard.roles') ? 'bg-white/20 font-semibold' : '' }}">
                            <i class="fa-solid fa-user-shield w-10 text-center mr-1"></i>
                            <span class="sidebar-text">Roles</span>
                        </a>
                    </li>

                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto bg-gray-50 p-6 h-[calc(100vh-4rem)] transition-all duration-300">
            @yield('content')
        </main>
    </div>

    <!-- Overlay for mobile -->
    <div id="overlay" class="fixed inset-0 bg-black/50 hidden z-20 md:hidden"></div>

    <script>
        const menuBtn = document.getElementById("menu-btn");
        const sidebar = document.getElementById("sidebar");
        const overlay = document.getElementById("overlay");
        const textLabels = document.querySelectorAll(".sidebar-text");

        let isCollapsed = false;

        menuBtn.addEventListener("click", () => {
            // MOBILE toggle
            if (window.innerWidth < 768) {
                sidebar.classList.toggle("-translate-x-full");
                overlay.classList.toggle("hidden");
            } else {
                // DESKTOP collapse toggle
                isCollapsed = !isCollapsed;
                sidebar.classList.toggle("md:w-17");
                sidebar.classList.toggle("md:w-72");

                textLabels.forEach(el => {
                    el.classList.toggle("hidden");
                });
            }
        });

        // Overlay click (mobile only)
        overlay.addEventListener("click", () => {
            sidebar.classList.add("-translate-x-full");
            overlay.classList.add("hidden");
        });

        window.addEventListener("resize", () => {
            if (window.innerWidth >= 768) overlay.classList.add("hidden");
        });
    </script>

</body>

</html>