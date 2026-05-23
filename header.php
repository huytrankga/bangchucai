<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Bỏ qua tới nội dung', 'bangchucai' ); ?></a>

<header class="site-header" role="banner">
    <div class="header-topbar">
        <div class="container topbar-inner">
            <div class="topbar-info">
                <span class="topbar-item"><span class="ti-icon">📞</span> 1900 1234</span>
                <span class="topbar-item"><span class="ti-icon">✉️</span> hello@bangchucai.vn</span>
            </div>
            <div class="topbar-social" aria-label="Mạng xã hội">
                <a href="#" class="social-link" aria-label="Facebook">f</a>
                <a href="#" class="social-link" aria-label="YouTube">▶</a>
                <a href="#" class="social-link" aria-label="Instagram">◎</a>
                <a href="#" class="social-link" aria-label="TikTok">♪</a>
            </div>
        </div>
    </div>

    <div class="header-main">
        <div class="container header-inner">
            <div class="site-branding">
                <?php if ( has_custom_logo() ) : ?>
                    <div class="site-logo"><?php the_custom_logo(); ?></div>
                <?php else : ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo-fallback" rel="home" aria-label="<?php bloginfo( 'name' ); ?>">
                        <span class="logo-mark">A<small>a</small></span>
                    </a>
                <?php endif; ?>

                <div class="site-identity">
                    <p class="site-title">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                            <?php bloginfo( 'name' ); ?>
                        </a>
                    </p>
                    <?php $description = get_bloginfo( 'description', 'display' ); ?>
                    <?php if ( $description ) : ?>
                        <p class="site-description"><?php echo esc_html( $description ); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                <span class="menu-toggle-bar"></span>
                <span class="menu-toggle-bar"></span>
                <span class="menu-toggle-bar"></span>
                <span class="screen-reader-text"><?php esc_html_e( 'Mở menu', 'bangchucai' ); ?></span>
            </button>

            <nav id="primary-menu" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Menu chính', 'bangchucai' ); ?>">
                <?php
                if ( has_nav_menu( 'primary' ) ) {
                    wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'nav-menu',
                    ) );
                } else {
                    echo '<ul class="nav-menu">';
                    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Trang chủ</a></li>';
                    echo '<li><a href="#">Bảng chữ cái</a></li>';
                    echo '<li><a href="#">Bài học</a></li>';
                    echo '<li><a href="#">Trò chơi</a></li>';
                    echo '<li><a href="#">Liên hệ</a></li>';
                    echo '</ul>';
                }
                ?>

                <a href="#" class="btn-cta"><?php esc_html_e( 'Học ngay', 'bangchucai' ); ?></a>
            </nav>
        </div>
    </div>
</header>

<main id="content" class="site-main" role="main">
