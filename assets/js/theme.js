// assets/js/theme.js
(function() {
    const body = document.body;
    const toggleBtn = document.getElementById('themeToggle');
    const icon = toggleBtn ? toggleBtn.querySelector('i') : null;

    // Cek localStorage saat halaman dimuat
    const savedTheme = localStorage.getItem('yesteg-theme');
    if (savedTheme === 'dark') {
        body.classList.add('dark-mode');
        if (icon) {
            icon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
        }
    }

    // Toggle saat tombol diklik
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            // Tambahkan class untuk transisi smooth
            body.style.transition = 'background-color 0.4s ease, color 0.4s ease';
            
            body.classList.toggle('dark-mode');
            const isDark = body.classList.contains('dark-mode');
            localStorage.setItem('yesteg-theme', isDark ? 'dark' : 'light');

            // Ganti ikon dengan animasi
            if (icon) {
                icon.style.transform = 'rotate(360deg)';
                icon.style.transition = 'transform 0.5s ease';
                
                setTimeout(() => {
                    if (isDark) {
                        icon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
                    } else {
                        icon.classList.replace('bi-sun-fill', 'bi-moon-stars-fill');
                    }
                    icon.style.transform = 'rotate(0deg)';
                }, 250);
            }

            // Hapus inline style setelah transisi selesai
            setTimeout(() => {
                body.style.transition = '';
            }, 500);
        });
    }
})();