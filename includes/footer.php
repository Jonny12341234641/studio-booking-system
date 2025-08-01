</main>

<footer class="site-footer">
    <p>&copy; <?php echo date("Y"); ?> Studio Booking System</p>
</footer>

<!-- Page swapping animation script -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const links = document.querySelectorAll('a');
        links.forEach(link => {
            link.addEventListener('click', e => {
                const href = link.getAttribute('href');
                if (href && (href.startsWith('/') || href.includes('.php'))) {
                    e.preventDefault();
                    document.body.classList.add('fade-out');
                    setTimeout(() => {
                        window.location.href = href;
                    }, 400);
                }
            });
        });
    });
</script>

</body>
</html>