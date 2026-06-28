</main> 
    </div> 

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Toggle Sidebar
            const toggleBtn = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');

            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('-ml-64'); 
                });
            }

            // 2. Toggle Dropdown User Menu (Baru)
            const userMenuBtn = document.getElementById('userMenuBtn');
            const userDropdown = document.getElementById('userDropdown');

            if (userMenuBtn && userDropdown) {
                // Saat tombol profil diklik
                userMenuBtn.addEventListener('click', function(e) {
                    e.stopPropagation(); // Mencegah event click merambat ke window
                    userDropdown.classList.toggle('hidden');
                });

                // Troubleshooting UX: Menutup dropdown saat klik area mana saja di luar menu
                window.addEventListener('click', function(e) {
                    if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                        if (!userDropdown.classList.contains('hidden')) {
                            userDropdown.classList.add('hidden');
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>