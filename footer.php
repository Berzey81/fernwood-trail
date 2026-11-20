<footer>
    <p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Fernwood Trail Co.</p>

<?php 
wp_nav_menu(
    array (
        'theme_location' => 'footer',
        'fallback_cb' => false,
    )
 )
?>
</footer>

<?php wp_footer(); ?>

</body>
</html>