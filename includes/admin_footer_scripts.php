<!-- Lucide Icons -->
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
    
    // Toggle Dark Mode (Simple implementation)
    const moonBtn = document.querySelector('.fa-moon') || document.querySelector('[data-lucide="moon"]').parentElement;
    if(moonBtn) {
        moonBtn.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-theme');
            if(current === 'dark') {
                document.documentElement.setAttribute('data-theme', 'light');
            } else {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        });
    }
</script>
