<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'PSALM') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        psalmGreen: "#004d26",
                        psalmLight: "#f7fafc",
                        psalmDark: "#1a202c",
                        psalmAccent: "#ed8936",
                        psalmGray: "#ddd",
                    },
                },
            },
        };
    </script>

    <style>
        .testimonial-card {
            min-width: calc(33.333% - 20px);
        }
        @media (max-width: 768px) {
            .testimonial-card {
                min-width: 100%;
            }
        }
    </style>
</head>

<body class="font-sans text-[#1a202c] bg-[#f7fafc] antialiased">
    <!-- Laravel Login / Register / Dashboard Links: kept unchanged -->
        <header class="w-full lg:max-w-4xl max-w-[300px] text-sm mb-6 not-has-[nav]:hidden">
            <!-- PSALM Navigation -->
            <nav class="sticky top-0 z-50 flex flex-wrap items-center justify-between px-[2%] py-2 bg-white">
                <div class="flex items-center gap-1">
                    <a href="{{ url('/') }}" class="flex items-center gap-1 no-underline">
                        <img src="{{ asset('images/psalm.png') }}" alt="PSALM Logo" class="h-[30px] w-auto block">
                        <span class="text-[#004d26] text-2xl font-extrabold tracking-widest uppercase ml-1">PSALM</span>
                    </a>
                </div>

                @if (Route::has('login'))
                    <nav class="flex items-right justify-end gap-4">
                        @auth
                            <a
                                href="{{ url('/dashboard') }}"
                                class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                            >
                                Dashboard
                            </a>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal"
                            >
                                Log in
                            </a>

                            @if (Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                                    Register
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </nav>
        </header>

    

    <!-- Hero Section -->
    <section class="relative min-h-screen bg-cover bg-center" style="background-image: url('{{ asset('images/background.jpg') }}')">
        <div class="absolute inset-0 bg-[#004d26]/60 flex flex-col justify-center items-center text-center p-5">
            <h1 class="text-6xl md:text-[5em] font-semibold text-white mb-2">PSALM</h1>
            <p class="text-3xl md:text-[3em] font-medium text-white mb-2">Reach The Campus, Transform The World.</p>
        </div>
    </section>

    <!-- Who We Are / History Section -->
    <section id="history-section" class="py-12 bg-[#f7fafc]">
        <h2 class="text-4xl text-[#004d26] text-center mb-8">Who We Are</h2>
        <div class="container max-w-[1500px] mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
            <div class="history-content">
                <h3 class="text-[2rem] text-[#004d26] mb-4 border-b border-[#004d26] pb-2">
                    Raising Student Leaders for Christ since 1969
                </h3>
                <p class="text-xl leading-relaxed">
                    <strong class="text-[#004d26]">PSALM</strong> is a campus and
                    marketplace ministry that envisions to produce dynamic servant
                    leaders committed to transforming the world.
                </p>
                <br>
                <p class="text-xl leading-relaxed">
                    It was established on
                    <strong class="text-[#004d26]">August 8, 1969</strong> as College
                    Youth Center (CYC) in Zamboanga City through
                    <strong class="text-[#004d26]">Dr. Joseph Arthur</strong>.
                </p>
            </div>
            <div class="community-image">
                <img src="{{ asset('images/community.jpg') }}" alt="PSALM Community" class="bg-[#004d26] h-[340px] w-full object-cover rounded-lg block">
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="overflow-hidden p-6">
        <div class="max-w-6xl mx-auto">
            <div id="testimonial-slider" class="flex transition-transform duration-500 gap-5" style="transform: translateX(0px)">
                <!-- Testimonial cards are rendered by the JavaScript file. -->
            </div>
            <div id="pagination-container" class="flex justify-center gap-[10px] mt-[30px]">
                <!-- Pagination dots are rendered by the JavaScript file. -->
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact py-20 px-[5%] bg-[#ddd]" id="contact">
        <h2 class="text-[2.5rem] text-[#004d26] text-center mb-12">Contact Us</h2>
        <div class="max-w-[1000px] mx-auto grid grid-cols-1 md:grid-cols-2 gap-16">
            <form class="flex flex-col gap-4">
                <input type="text" placeholder="Your Name" class="w-full p-4 border border-white rounded" required>
                <input type="email" placeholder="Your Email" class="w-full p-4 border border-white rounded" required>
                <input type="text" placeholder="Subject" class="w-full p-4 border border-white rounded">
                <textarea rows="5" placeholder="Your Message" class="w-full p-4 border border-white rounded" required></textarea>
                <button type="submit" class="bg-[#004d26] text-white px-6 py-3 rounded font-bold hover:scale-105 transition-transform mt-4">
                    Send Message
                </button>
            </form>
            <div class="contact-info">
                <h3 class="text-[#004d26] mb-4 text-xl">Contact Information</h3>
                <p class="mb-2"><strong>Address:</strong> VH Garces Street, Talisay, Cebu, Philippines</p>
                <p class="mb-2"><strong>Phone:</strong> +63 917 303 7257</p>
                <p class="mb-2"><strong>Email:</strong> psalm.nationaloffice@gmail.com</p>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="bg-[#1a202c] text-white py-8 px-[5%] text-center">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 pb-8 border-b border-[#004d26] max-w-[1200px] mx-auto">
            <div class="footer-col">
                <h4 class="text-[#018f48] mb-[10px] text-sm uppercase">CONNECT</h4>
                <p>Contact Us</p>
            </div>
            <div class="footer-col">
                <h4 class="text-[#018f48] mb-[10px] text-sm uppercase">RESOURCES</h4>
                <p>Download App</p>
            </div>
            <div class="footer-col">
                <h4 class="text-[#018f48] mb-[10px] text-sm uppercase">GET INVOLVED</h4>
                <p>Give / Pray</p>
            </div>
        </div>
        <div class="social-links my-4">
            <a href="#" class="text-white mx-2 text-xl hover:text-[#b5e7a0]"><i class="bx bxl-facebook"></i></a>
            <a href="#" class="text-white mx-2 text-xl hover:text-[#b5e7a0]"><i class="bx bxl-twitter"></i></a>
            <a href="#" class="text-white mx-2 text-xl hover:text-[#b5e7a0]"><i class="bx bxl-instagram"></i></a>
            <a href="#" class="text-white mx-2 text-xl hover:text-[#b5e7a0]"><i class="bx bxl-youtube"></i></a>
        </div>
        <p>
            &copy; 1969-2025 PSALM. All rights reserved. |
            <a href="#" class="text-[#b5e7a0] no-underline">Privacy Policy</a>
        </p>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        // Mobile menu hook (the menu behavior can be added to this checkbox).
        const menuBtn = document.getElementById("menu-btn");
    </script>
</body>
</html>
