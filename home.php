<?php get_header(); ?>

    <!--  main  -->
    <main>
      <!--  ページタイトル  -->
      <div class="page-head">
        <div class="l-container">
          <p class="page-head-en en">NEWS</p>
          <h1 class="page-head-title">お知らせ</h1>
        </div>
      </div>

      <!--  お知らせ一覧  -->

      <section class="l-section" aria-label="お知らせ一覧">
        <div class="l-container">
          <div class="news-archive">
            <?php if (have_posts()) : ?>
              <ul class="news-archive-list">
                <?php while (have_posts()) : the_post(); ?>
                <li>
                  <a class="news-item" href="<?php the_permalink(); ?>">
                    <time class="news-date en" datetime="<?php the_time('Y-m-d'); ?>"><?php the_time('Y.m.d'); ?></time>
                    <span class="news-cat"><?php $cat = get_the_category(); echo esc_html($cat[0]->name); ?></span>
                    <span class="news-title"><?php the_title(); ?></span>
                  </a>
                </li>
                <?php endwhile; ?>
              </ul>
                <?php the_posts_pagination(array(
                  'mid_size'           => 1,
                  'prev_text'          => '前へ',
                  'next_text'          => '次へ',
                  'aria_label'         => 'お知らせのページ送り',
                )); ?>
            <?php else : ?>
              <p>お知らせはまだありません。</p>
            <?php endif; ?>
          </div>
        </div>
      </section>

      <!--  ご予約（帯）  -->
      <section class="cta">
        <div class="l-container cta-inner">
          <div>
            <p class="cta-en en">RESERVATION</p>
            <h2 class="cta-title">車検・点検のご予約はこちら</h2>
            <p class="cta-text">Webからは24時間受付。折り返しご連絡して予約が確定します。</p>
          </div>
          <div class="cta-btns">
            <a class="btn btn-dark btn-lg" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Webで予約・お問い合わせ<i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <a class="cta-tel en" href="tel:000-0000-0000"><i class="fa-solid fa-phone" aria-hidden="true"></i>000-0000-0000</a>
          </div>
        </div>
      </section>
    </main>

<?php get_footer(); ?>