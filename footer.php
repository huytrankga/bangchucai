    </main><!-- .site-main -->

    <footer class="site-footer" role="contentinfo">
        <nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Menu chân trang', 'bangchucai' ); ?>">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'footer',
                'container'      => false,
                'depth'          => 1,
                'fallback_cb'    => false,
            ) );
            ?>
        </nav>

        <p class="site-info">
            &copy; <?php echo esc_html( date( 'Y' ) ); ?>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>.
            <?php esc_html_e( 'Bản quyền đã được bảo hộ.', 'bangchucai' ); ?>
        </p>
    </footer>
</div><!-- .site-container -->

<?php wp_footer(); ?>
</body>
</html>
