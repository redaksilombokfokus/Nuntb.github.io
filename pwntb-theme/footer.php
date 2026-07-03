<?php
// pwntb-theme/footer.php
?>
<footer class="site-footer">
    <div class="wrap">
        <div class="footer-widgets">
            <?php if ( is_active_sidebar( 'footer-1' ) ) { dynamic_sidebar( 'footer-1' ); } ?>
        </div>
        <div class="site-info">
            &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php _e('All rights reserved.', 'pwntb'); ?>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
