<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : "Upschool1"; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* --- RESTORED INTRO SLIDE CSS --- */
        #intro-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #6b8e6b; /* Matching your green theme */
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            animation: slideUp 1s ease-in-out forwards;
            animation-delay: 1.5s;
        }
        .intro-text {
            color: white;
            font-size: 2rem;
            font-weight: bold;
            text-align: center;
        }
        @keyframes slideUp {
            from { transform: translateY(0); }
            to { transform: translateY(-100%); }
        }

        /* --- MENU CSS --- */
        .nav-menu {
            position: fixed;
            right: -100%;
            top: 0;
            width: 250px;
            height: 100%;
            background: #1a1a1a;
            transition: 0.3s;
            z-index: 1000;
            padding-top: 60px;
        }
        .nav-menu.active {
            right: 0;
        }
    </style>
</head>
<body>
    <div id="intro-overlay">
        <div class="intro-text">
            A Place To Vent Your Hostel Issues.
        </div>
    </div>

    <header class="bg-[#6b8e6b] p-4 flex justify-between items-center text-white shadow-md">
        <h2 class="text-2xl font-bold"><a href="index.php">Upschool1</a></h2>
        
        <button id="menu-toggle" class="text-3xl focus:outline-none">☰</button>

        <nav class="nav-menu" id="nav-menu">
            <ul class="text-white">
                <li class="p-4 border-b border-gray-700"><a href="index.php">Home</a></li>
                <li class="p-4 border-b border-gray-700"><a href="reporting.php">Reporting Issues</a></li>
                <li class="p-4 border-b border-gray-700"><a href="tracking.php">Issue Tracking</a></li>
                <li class="p-4 border-b border-gray-700"><a href="about.php">About</a></li>
                <li class="p-4 border-b border-gray-700"><a href="login.php">Login</a></li>
                <li class="p-4"><a href="signup.php">Sign Up</a></li>
            </ul>
        </nav>
    </header>

    <script>
        const btn = document.getElementById('menu-toggle');
        const menu = document.getElementById('nav-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('active');
        });

        document.addEventListener('click', (e) => {
            if (!menu.contains(e.target) && !btn.contains(e.target)) {
                menu.classList.remove('active');
            }
        });
    </script>
<main>