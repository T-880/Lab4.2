<?php
/**
 * Temats sidfot.
 *
 * @package Vinylhornan
 */
?>

<footer class="site-footer">

    <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>

        <div class="footer-widgets">
            <?php dynamic_sidebar( 'footer-1' ); ?>
        </div>

    <?php endif; ?>

    <div class="footer-bottom">

        <p>
            &copy; <?php echo esc_html( wp_date( 'Y' ) ); ?>
            <?php bloginfo( 'name' ); ?>. Alla rättigheter förbehållna.
        </p>

        <a href="<?php echo esc_url( home_url( '/ai-redovisning/' ) ); ?>">
            AI-redovisning
        </a>

    </div>

</footer>

<?php wp_footer(); ?>

</body>
</html>