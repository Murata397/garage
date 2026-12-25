<?php get_header(); ?>
    <!--  main  -->
    <main>
      <!--  ページタイトル（このページは記事のタイトルを h1 にするので、ここは p） -->
      <div class="page-head">
        <div class="l-container">
          <p class="page-head-en en">NEWS</p>
          <p class="page-head-title">お知らせ</p>
        </div>
      </div>

      <!--  お知らせ詳細（ワイヤーなし。一覧と同じ見た目の部品で組んでいる）  -->
      <div class="l-section">
        <div class="l-container">
          <?php while (have_posts()) : the_post(); ?>
            <article class="news-detail">
              <header class="news-detail-head">
                <div class="news-detail-meta">
                  <time class="news-date en" datetime="<?php the_time('Y-m-d'); ?>"><?php the_time('Y.m.d'); ?></time>
                  <span class="news-cat"><?php $cat = get_the_category(); echo esc_html($cat[0]->name); ?></span>
                </div>
                <h1 class="news-detail-title"><?php the_title(); ?></h1>
              </header>
              <div class="news-detail-body">
                <?php the_content(); ?>
              </div>
            </article>
          <?php endwhile; ?>
          <p class="news-detail-back"><a class="btn btn-outline" href="<?php echo esc_url( home_url( '/news/' ) ); ?>">お知らせ一覧へ戻る</a></p>
        </div>
      </div>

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