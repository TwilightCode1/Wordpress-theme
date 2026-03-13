<aside>
    <h3>Bara laterală</h3>

    <?php if ( is_active_sidebar( 'main-sidebar' ) ) : ?>
        <?php dynamic_sidebar( 'main-sidebar' ); ?>
    <?php else : ?>
        <p>Adaugă widgeturi din WordPress.</p>
    <?php endif; ?>
</aside>