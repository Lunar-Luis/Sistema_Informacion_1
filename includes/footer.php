            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    <script>
        // Sidebar colapsable en pantallas pequeñas.
        (function () {
            const btn = document.getElementById('toggleSidebar');
            const shell = document.querySelector('.app-shell');
            if (btn && shell) {
                btn.addEventListener('click', () => shell.classList.toggle('sidebar-collapsed'));
            }
        })();

        // Confirmación reutilizable para enlaces de eliminar (data-confirm).
        document.addEventListener('click', function (ev) {
            const link = ev.target.closest('[data-confirm]');
            if (link && !confirm(link.getAttribute('data-confirm'))) {
                ev.preventDefault();
            }
        });

        // Búsqueda en vivo dentro de la tabla principal (si existe #searchInput).
        (function () {
            const input = document.getElementById('searchInput');
            const form = document.getElementById('searchForm');
            if (form) form.addEventListener('submit', e => e.preventDefault());
            if (!input) return;
            input.addEventListener('input', function () {
                const term = this.value.toLowerCase();
                document.querySelectorAll('tbody tr').forEach(function (row) {
                    row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
                });
            });
        })();
    </script>
</body>

</html>
