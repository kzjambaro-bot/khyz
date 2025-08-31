<!-- FontAwesome (for sidebar icons) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js" crossorigin="anonymous"></script>

<!-- Bootstrap JS Bundle (with Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

<!-- SB Admin JS (sidebar toggle and layout scripts) -->
<script src="../js/scripts.js"></script>

<!-- jQuery (optional if you're using any jQuery components) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>

<!-- Custom script to ensure sidebar toggle works -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const sidebarToggle = document.getElementById("sidebarToggle");
        if (sidebarToggle) {
            sidebarToggle.addEventListener("click", function (e) {
                e.preventDefault();
                document.body.classList.toggle("sb-sidenav-toggled");
                localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains("sb-sidenav-toggled"));
            });
        }
    });
</script>
