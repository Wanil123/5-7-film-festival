document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.getElementById('menuToggle');
    const closeMenu = document.getElementById('closeMenu');
    const mobileNav = document.getElementById('mobileNav');

    if (!menuToggle || !closeMenu || !mobileNav) {
        return;
    }

    function openMobileMenu() {
        mobileNav.classList.remove('hidden');
        setTimeout(() => {
            mobileNav.classList.add('open');
        }, 50);
    }

    function closeMobileMenu() {
        mobileNav.classList.remove('open');
        setTimeout(() => {
            mobileNav.classList.add('hidden');
        }, 500);
    }

    menuToggle.addEventListener('click', openMobileMenu);
    closeMenu.addEventListener('click', closeMobileMenu);
});
