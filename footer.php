<?php
/**
 * Temats sidfot.
 *
 * Visar widgetområdet, copyrightinformation och länk
 * till webbplatsens AI-redovisning.
 *
 * @package Vinylhornan
 */
?>

<!-- Sidfot -->
<footer class="site-footer">

    <!-- Widgetområde i sidfoten -->
    <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>

        <div class="footer-widgets">
            <?php dynamic_sidebar( 'footer-1' ); ?>
        </div>

    <?php endif; ?>

    <!-- Sidfotens nedre del -->
    <div class="footer-bottom">

        <p>
            &copy; <?php echo esc_html( wp_date( 'Y' ) ); ?>
            <?php echo esc_html( get_bloginfo( 'name' ) ); ?>.
            Alla rättigheter förbehållna.
        </p>

        <a href="<?php echo esc_url( home_url( '/ai-redovisning/' ) ); ?>">
            AI-redovisning
        </a>

    </div>

</footer>

<?php wp_footer(); ?>

</body>
</html>