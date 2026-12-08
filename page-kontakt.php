<?php
/**
 * Template Name: Kontaktsida
 * Description: Kontaktsida med introduktion, kontaktinformation och formulär.
 */

get_header();
?>

<main>

    <!-- Introduktion -->
    <section class="page-intro">

        <p class="eyebrow">Vi finns här för dig</p>

        <h1>Kontakta oss</h1>

        <p>
            Har du frågor om vårt sortiment eller letar du efter
            en speciell skiva? Hör gärna av dig!
        </p>

    </section>

    <!-- Kontaktinformation och formulär -->
    <section class="contact-section section">

        <div class="contact-info">

            <h2>Vi hjälper dig gärna</h2>

            <p>
                Du är alltid välkommen att kontakta oss.
                Vi hjälper dig med frågor om produkter,
                beställningar och vårt sortiment.
            </p>

            <div class="contact-details">

                <h3>Adress</h3>
                <p>Musikgatan 12<br>252 20 Helsingborg</p>

                <h3>E-post</h3>
                <p>info@vinylhornan.se</p>

                <h3>Telefon</h3>
                <p>042-123 45 67</p>

                <h3>Öppettider</h3>
                <p>
                    Måndag–fredag: 10.00–18.00<br>
                    Lördag: 10.00–15.00<br>
                    Söndag: Stängt
                </p>

            </div>

        </div>

        <div class="contact-form-container">

            <h2>Skicka en förfrågan</h2>

            <?php
            echo do_shortcode(
                '[contact-form-7 id="6bdfeec" title="Kontaktformulär 1"]'
            );
            ?>

        </div>

    </section>

</main>

<?php
get_footer();