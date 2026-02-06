    
   <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
    
                if (isset($_SESSION['user_id'])) {
                    // fetch user's profile image
                    include_once __DIR__ . '/configs/database.php';
                    $uid = intval($_SESSION['user_id']);
                    $profile_image = '';
                    $display_name = $_SESSION['username'] ?? '';
                    $stmt2 = $conn->prepare("SELECT full_name, profile_image FROM users WHERE id = ? LIMIT 1");
                    if ($stmt2) {
                        $stmt2->bind_param('i', $uid);
                        $stmt2->execute();
                        $res2 = $stmt2->get_result();
                        if ($row2 = $res2->fetch_assoc()) {
                            $profile_image = $row2['profile_image'];
                            if (!empty($row2['full_name'])) $display_name = $row2['full_name'];
                        }
                        $stmt2->close();}
                    }
                    // avatar button + dropdown
                
?>
    <nav class="fixed top-0 left-0 right-0 z-[9999] glass border-b border-cyan-900/30 backdrop-blur-lg bg-black/30 transition-all duration-300" id="main-nav">
        <div class="container mx-auto px-4 sm:px-6 py-3 md:py-4">
            <div class="flex items-center justify-between gap-4 md:gap-6">

                <a href="index.html" class="flex items-center gap-2 sm:gap-3 group shrink-0">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 bg-cyan-500 rounded-lg flex items-center justify-center group-hover:shadow-[0_0_20px_rgba(0,212,255,0.6)]">
                        <i class="fas fa-user-shield text-black text-lg sm:text-xl"></i>
                    </div>
                    <span class="text-xl sm:text-2xl font-black tracking-tighter text-white uppercase" id="brand-text">
                        Cyber<span class="text-cyan-500">Security</span>
                    </span>
                </a>

                <div class="hidden lg:flex items-center justify-center gap-5 xl:gap-8 flex-grow mx-auto">
                    <a href="index.php" class="nav-link text-xs md:text-sm font-black text-gray-300 hover:text-cyan-400 uppercase whitespace-nowrap">HOME</a>
                    <a href="about_us.php" class="nav-link text-xs md:text-sm font-black text-gray-300 hover:text-cyan-400 uppercase whitespace-nowrap">ABOUT US</a>
                    <a href="awareness.php" class="nav-link text-xs md:text-sm font-black text-gray-300 hover:text-cyan-400 uppercase whitespace-nowrap">AWARENESS</a>
                    <a href="phishing.php" class="nav-link text-xs md:text-sm font-black text-gray-300 hover:text-cyan-400 uppercase whitespace-nowrap">PHISHING</a>
                    <a href="tools.php" class="nav-link text-xs md:text-sm font-black text-gray-300 hover:text-cyan-400 uppercase whitespace-nowrap">TOOLS</a>
                    <a href="videos.php" class="nav-link text-xs md:text-sm font-black text-gray-300 hover:text-cyan-400 uppercase whitespace-nowrap">VIDEOS</a>
                    <a href="contact_us.php" class="nav-link text-xs md:text-sm font-black text-gray-300 hover:text-cyan-400 uppercase whitespace-nowrap">CONTACT US</a>
              
                      <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <a href="./dashboard/admin_dashboard.php"
       class="nav-link text-xs md:text-sm font-black text-gray-300 hover:text-cyan-400 uppercase whitespace-nowrap">
        DASHBOARD
    </a>
<?php endif; ?>
<?php 
if(isset($_SESSION['role'])){
echo '<a href="auth/logout.php">Logout</a>';
}?>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2 bg-black/20 p-1.5 rounded-full border border-cyan-900/30" id="toggle-wrapper">
                        <i class="fas fa-sun text-amber-400 text-xs"></i>
                        <div class="relative inline-block w-10 h-5">
                            <input type="checkbox" id="theme-toggle" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-cyan-500 appearance-none cursor-pointer z-10" onclick="toggleTheme()">
                            <label for="theme-toggle" class="toggle-label block overflow-hidden h-5 rounded-full bg-gray-700 cursor-pointer"></label>
                        </div>
                        <i class="fas fa-moon text-blue-400 text-xs"></i>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <style>
        /* Light Mode CSS */
        body.light-mode-on { background-color: #f8fafc !important; color: #0f172a !important; }
        body.light-mode-on nav#main-nav { background-color: rgba(255, 255, 255, 0.9) !important; border-bottom-color: #e2e8f0 !important; }
        body.light-mode-on .nav-link { color: #334155 !important; }
        body.light-mode-on #brand-text { color: #0f172a !important; }
        body.light-mode-on #toggle-wrapper { background-color: rgba(0,0,0,0.05) !important; }
        
        .toggle-checkbox:checked { transform: translateX(20px); background-color: white !important; }
        .toggle-checkbox { transition: transform 0.3s ease; }
    </style>

    <script>
        function toggleTheme() {
            const toggle = document.getElementById('theme-toggle');
            const body = document.body;
            if (!toggle) return;

            if (toggle.checked) {
                body.classList.add('light-mode-on');
                body.style.setProperty('background-color', '#f8fafc', 'important');
                localStorage.setItem('userTheme', 'light');
            } else {
                body.classList.remove('light-mode-on');
                body.style.setProperty('background-color', '#020617', 'important');
                localStorage.setItem('userTheme', 'dark');
            }
        }

        // Isko check karna zaroori hai load par
        function applySavedTheme() {
            const saved = localStorage.getItem('userTheme');
            const toggle = document.getElementById('theme-toggle');
            if (saved === 'light' && toggle) {
                toggle.checked = true;
                toggleTheme();
            }
        }
    </script>