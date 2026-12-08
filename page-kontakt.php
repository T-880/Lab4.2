<?php
/**
 * Template Name: Kontaktsida
 * Description: Kontaktsida med redigerbart innehåll och kontaktformulär.
 *
 * @package Vinylhornan
 */

get_header();
?>

<!-- Sidans huvudinnehåll -->
<main>

    <!-- Introduktion -->
    <section class="page-intro">

        <p class="eyebrow">
            <?php echo esc_html( get_field( 'contact_eyebrow' ) ); ?>
        </p>

        <h1>
            <?php echo esc_html( get_field( 'contact_title' ) ); ?>
        </h1>

        <p>
            <?php echo esc_html( get_field( 'contact_intro' ) ); ?>
        </p>

    </section>

    <!-- Kontaktinformation och formulär -->
    <section class="contact-section section">

        <!-- Kontaktuppgifter -->
        <div class="contact-info">

            <h2>
                <?php echo esc_html( get_field( 'contact_info_title' ) ); ?>
            </h2>

            <p>
                <?php echo esc_html( get_field( 'contact_info_text' ) ); ?>
            </p>

            <div class="contact-details">

                <!-- Adress -->
                <h3>
                    <?php echo esc_html( get_field( 'contact_address_label' ) ); ?>
                </h3>

                <p>
                    <?php echo nl2br( esc_html( get_field( 'contact_address' ) ) ); ?>
                </p>

                <!-- E-postadress -->
                <h3>
                    <?php echo esc_html( get_field( 'contact_email_label' ) ); ?>
                </h3>

                <p>
                    <?php
                    $email = get_field( 'contact_email' );

                    if ( $email ) :
                    ?>
                        <a href="<?php echo esc_url( 'mailto:' . $email ); ?>">
                            <?php echo esc_html( $email ); ?>
                        </a>
                    <?php endif; ?>
                </p>

                <!-- Telefonnummer -->
                <h3>
                    <?php echo esc_html( get_field( 'contact_phone_label' ) ); ?>
                </h3>

                <p>
                    <?php
                    $phone = get_field( 'contact_phone' );

                    if ( $phone ) :
                    ?>
                        <a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ); ?>">
                            <?php echo esc_html( $phone ); ?>
                        </a>
                    <?php endif; ?>
                </p>

                <!-- Öppettider -->
                <h3>
                    <?php echo esc_html( get_field( 'contact_hours_label' ) ); ?>
                </h3>

                <p>
                    <?php echo nl2br( esc_html( get_field( 'contact_hours' ) ) ); ?>
                </p>

            </div>

        </div>

        <!-- Kontaktformulär -->
        <div class="contact-form-container">

            <h2>
                <?php echo esc_html( get_field( 'contact_form_title' ) ); ?>
            </h2>

            <?php
            // Hämtar kontaktformuläret från Contact Form 7.
            echo do_shortcode(
                '[contact-form-7 id="6bdfeec" title="Kontaktformulär 1"]'
            );
            ?>

        </div>

    </section>

</main>

<?php
get_footer();
?>