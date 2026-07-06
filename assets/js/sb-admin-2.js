// Latoro - toggle sidebar (perilaku dasar ala SB Admin 2)
document.addEventListener('DOMContentLoaded', function () {
    var toggleBtn = document.getElementById('sidebarToggleTop');
    var sidebar = document.getElementById('accordionSidebar');
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('d-none');
        });
    }
});
