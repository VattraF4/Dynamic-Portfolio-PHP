        </div> <!-- Close tab-content -->
        
        <div class="admin-footer">
            <p>Portfolio Admin Panel &copy; <?php echo date('Y'); ?></p>
            <p>Logged in as: <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'; ?></p>
            <?php if (isset($_GET['debug'])): ?>
            <p><a href="?debug=0" style="color: #3498db;">Hide Debug</a></p>
            <?php else: ?>
            <p><a href="?debug=1" style="color: #3498db;">Debug Mode</a></p>
            <?php endif; ?>
        </div>
    </div> <!-- Close admin-container -->
    
    <script src="<?php echo adminUrl('js/admin.js'); ?>"></script>
    
    <?php if (isset($_GET['debug'])): ?>
    <div class="debug-info">
        <h3>Debug Information</h3>
        <pre>POST: <?php print_r($_POST); ?></pre>
        <pre>GET: <?php print_r($_GET); ?></pre>
        <pre>SESSION: <?php print_r($_SESSION); ?></pre>
        <pre>FILES: <?php print_r($_FILES); ?></pre>
    </div>
    <?php endif; ?>
</body>
</html>