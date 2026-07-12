<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@4/dist/js/adminlte.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        let current = window.location.pathname;

        // Normalize
        current = current.replace(/\/$/, "");

        // Home page = dashboard
        if (current === "<?php echo $app['base_url']; ?>") {
            current = "<?php echo $app['base_url']; ?>/dashboard";
        }

        document.querySelectorAll(".sidebar-menu .nav-link").forEach(link => {

            let href = new URL(link.href).pathname.replace(/\/$/, "");

            if (href === current) {
                link.classList.add("active");
            }

        });

    });
</script>
</body>
</html>