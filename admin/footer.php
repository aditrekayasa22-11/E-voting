        </main>

        <footer class="admin-footer">
            <span>&copy; <?= date('Y') ?> E-Voting Pemilihan Ketua Organisasi</span>
            <span class="admin-footer-meta">Admin Panel &middot; v1.0</span>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script>
        (function () {
            const body = document.body;
            const toggle = document.getElementById('sidebarToggle');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (toggle) {
                toggle.addEventListener('click', function () {
                    body.classList.toggle('sidebar-open');
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', function () {
                    body.classList.remove('sidebar-open');
                });
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    body.classList.remove('sidebar-open');
                }
            });

            // Close the mobile sidebar after choosing a menu item
            document.querySelectorAll('.admin-sidebar .sidebar-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth < 992) {
                        body.classList.remove('sidebar-open');
                    }
                });
            });
        })();
    </script>
</body>
</html>
