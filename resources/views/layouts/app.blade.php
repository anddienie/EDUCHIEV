<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - EduChiev</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1E3A8A;
            --secondary: #10B981;
            --highlight: #A3E635;
            --background: #F3F4F6;
            --text: #1F2937;
            --accent: #FBBF24;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .transition-smooth {
            transition: all 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .badge-pending {
            background-color: #FEF3C7;
            color: #92400E;
        }

        .badge-verified {
            background-color: #D1FAE5;
            color: #065F46;
        }

        .badge-rejected {
            background-color: #FEE2E2;
            color: #7F1D1D;
        }

        .progress-bar {
            background: linear-gradient(90deg, #10B981, #A3E635);
        }

        .card-shadow {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            @apply px-4 py-2 bg-blue-900 text-white rounded-lg font-medium hover-lift transition-smooth;
        }

        .btn-secondary {
            @apply px-4 py-2 bg-emerald-500 text-white rounded-lg font-medium hover-lift transition-smooth;
        }

        .btn-outline {
            @apply px-4 py-2 border-2 border-blue-900 text-blue-900 rounded-lg font-medium hover-lift transition-smooth;
        }

        .skeleton-loading {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% {
                background-position: 200% 0;
            }
            100% {
                background-position: -200% 0;
            }
        }
    </style>
    @yield('extra-css')
</head>
<body class="bg-gray-100">
    @yield('content')
    
    <script>
        // Add interactive features
        function toggleDropdown(id) {
            const dropdown = document.getElementById(id);
            if (dropdown) {
                dropdown.classList.toggle('hidden');
            }
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdowns = document.querySelectorAll('[data-dropdown]');
            dropdowns.forEach(dropdown => {
                if (!event.target.closest('[data-dropdown-toggle]') && 
                    !event.target.closest('[data-dropdown]')) {
                    dropdown.classList.add('hidden');
                }
            });
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                }
            });
        });
    </script>

    @yield('extra-js')
</body>
</html>
