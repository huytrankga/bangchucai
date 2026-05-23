    </main><!-- .site-main -->

    <footer class="site-footer" role="contentinfo">
        <div class="footer-top">
            <div class="container footer-grid">
                <div class="footer-col footer-about">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo" rel="home">
                        <span class="logo-mark">A<small>a</small></span>
                        <span class="footer-brand"><?php bloginfo( 'name' ); ?></span>
                    </a>
                    <p class="footer-desc">
                        <?php esc_html_e( 'Hành trình học bảng chữ cái vui nhộn, sinh động dành cho các bé. Bắt đầu yêu thích con chữ ngay từ những bài học đầu tiên.', 'bangchucai' ); ?>
                    </p>
                    <div class="footer-social" aria-label="Mạng xã hội">
                        <a href="#" class="social-link" aria-label="Facebook">f</a>
                        <a href="#" class="social-link" aria-label="YouTube">▶</a>
                        <a href="#" class="social-link" aria-label="Instagram">◎</a>
                        <a href="#" class="social-link" aria-label="TikTok">♪</a>
                    </div>
                </div>

                <div class="footer-col">
                    <h3 class="footer-title"><?php esc_html_e( 'Khám phá', 'bangchucai' ); ?></h3>
                    <?php
                    if ( has_nav_menu( 'footer' ) ) {
                        wp_nav_menu( array(
                            'theme_location' => 'footer',
                            'container'      => false,
                            'depth'          => 1,
                            'menu_class'     => 'footer-menu',
                        ) );
                    } else {
                        echo '<ul class="footer-menu">';
                        echo '<li><a href="#">Trang chủ</a></li>';
                        echo '<li><a href="#">Bảng chữ cái</a></li>';
                        echo '<li><a href="#">Bài học</a></li>';
                        echo '<li><a href="#">Trò chơi</a></li>';
                        echo '</ul>';
                    }
                    ?>
                </div>

                <div class="footer-col">
                    <h3 class="footer-title"><?php esc_html_e( 'Hỗ trợ', 'bangchucai' ); ?></h3>
                    <ul class="footer-menu">
                        <li><a href="#"><?php esc_html_e( 'Hướng dẫn', 'bangchucai' ); ?></a></li>
                        <li><a href="#"><?php esc_html_e( 'Câu hỏi thường gặp', 'bangchucai' ); ?></a></li>
                        <li><a href="#"><?php esc_html_e( 'Chính sách bảo mật', 'bangchucai' ); ?></a></li>
                        <li><a href="#"><?php esc_html_e( 'Điều khoản sử dụng', 'bangchucai' ); ?></a></li>
                    </ul>
                </div>

                <div class="footer-col footer-newsletter">
                    <h3 class="footer-title"><?php esc_html_e( 'Đăng ký nhận tin', 'bangchucai' ); ?></h3>
                    <p class="footer-desc">
                        <?php esc_html_e( 'Nhận bài học mới và quà tặng miễn phí mỗi tuần.', 'bangchucai' ); ?>
                    </p>
                    <form class="newsletter-form" action="#" method="post">
                        <label class="screen-reader-text" for="newsletter-email"><?php esc_html_e( 'Email của bạn', 'bangchucai' ); ?></label>
                        <input id="newsletter-email" type="email" placeholder="<?php esc_attr_e( 'Email của bạn...', 'bangchucai' ); ?>" required>
                        <button type="submit"><?php esc_html_e( 'Đăng ký', 'bangchucai' ); ?></button>
                    </form>
                    <p class="footer-contact">
                        <span>📍 123 Đường Học Vui, Quận 1, TP. HCM</span>
                        <span>📞 1900 1234</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container footer-bottom-inner">
                <p class="site-info">
                    &copy; <?php echo esc_html( date( 'Y' ) ); ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>.
                    <?php esc_html_e( 'Bản quyền đã được bảo hộ.', 'bangchucai' ); ?>
                </p>
                <p class="footer-credit">
                    <?php esc_html_e( 'Thiết kế với', 'bangchucai' ); ?> <span class="heart">♥</span> <?php esc_html_e( 'dành cho các bé.', 'bangchucai' ); ?>
                </p>
            </div>
        </div>
    </footer>

<script>
    (function () {
        var toggle = document.querySelector('.menu-toggle');
        var nav = document.getElementById('primary-menu');
        if (toggle && nav) {
            toggle.addEventListener('click', function () {
                var open = nav.classList.toggle('is-open');
                toggle.classList.toggle('is-active', open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }
    })();
</script>

<?php wp_footer(); ?>
</body>
</html>
