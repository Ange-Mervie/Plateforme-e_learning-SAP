    </main>
    <footer class="admin-footer">
        <div class="container">
            <span>ELEVATE By IBN · Administration</span>
            <?php if (admin_logged_in()): ?>
            <a href="/admin/logout"><?php echo $isEn ? 'Log out' : 'Déconnexion'; ?></a>
            <?php endif; ?>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
