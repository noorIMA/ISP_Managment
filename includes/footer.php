<footer class="footer">
    <small>© 2025 All Rights Reserved | ISP Management</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const toggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');

    toggle.addEventListener('click', () => {
        sidebar.classList.toggle('active');
    });
</script>
</body>
</html>
