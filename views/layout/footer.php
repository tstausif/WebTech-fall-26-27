        </main>

        <script src="public/js/app.js"></script>
        <?php if ($init): ?>
            <script src="public/js/<?= $script ?>"></script>
            <script> <?= $init ?>(); </script>
        <?php endif; ?>
    </body>
</html>
