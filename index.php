<?php get_header(); ?>

<?php if ( have_posts() ) : ?>

    <?php if ( is_home() && ! is_front_page() ) : ?>
        <header class="page-header">
            <h1 class="page-title"><?php single_post_title(); ?></h1>
        </header>
    <?php endif; ?>

    <?php while ( have_posts() ) : the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="entry-header">
                <?php
                if ( is_singular() ) :
                    the_title( '<h1 class="entry-title">', '</h1>' );
                else :
                    the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' );
                endif;
                ?>

                <?php if ( 'post' === get_post_type() ) : ?>
                    <div class="entry-meta">
                        <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                            <?php echo esc_html( get_the_date() ); ?>
                        </time>
                        <span class="byline"><?php esc_html_e( 'bởi', 'bangchucai' ); ?> <?php the_author(); ?></span>
                    </div>
                <?php endif; ?>
            </header>

            <?php if ( has_post_thumbnail() && ! is_singular() ) : ?>
                <a href="<?php the_permalink(); ?>" class="post-thumbnail" aria-hidden="true" tabindex="-1">
                    <?php the_post_thumbnail( 'large' ); ?>
                </a>
            <?php endif; ?>

            <div class="entry-content">
                <?php
                if ( is_singular() ) {
                    the_content();
                } else {
                    the_excerpt();
                }
                ?>
            </div>
        </article>

    <?php endwhile; ?>

    <?php the_posts_pagination(); ?>

<?php else : ?>

    <section class="no-results not-found">
        <h2><?php esc_html_e( 'Không tìm thấy nội dung', 'bangchucai' ); ?></h2>
        <p><?php esc_html_e( 'Rất tiếc, không có bài viết nào phù hợp.', 'bangchucai' ); ?></p>
        <?php get_search_form(); ?>
    </section>

<?php endif; ?>

<?php get_footer(); ?>
