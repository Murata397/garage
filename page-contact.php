<?php get_header(); ?>

    <!--  main  -->
    <main>
      <!--  ページタイトル  -->
      <div class="page-head">
        <div class="l-container">
          <p class="page-head-en en">CONTACT</p>
          <h1 class="page-head-title">お問い合わせ・ご予約</h1>
        </div>
      </div>

      <!--  お問い合わせ・ご予約  -->
      <section class="l-section" aria-label="お問い合わせ・ご予約の方法">
        <div class="l-container contact">
          <p class="contact-lead">お電話またはフォームからご連絡ください。<br class="u-pc-only">フォームは24時間受付、工場から折り返しご連絡します。</p>

          <!-- お電話 -->
          <div class="contact-tel">
            <p class="contact-tel-label">お電話でのご予約・お問い合わせ</p>
            <a class="contact-tel-num en" href="tel:000-0000-0000"><i class="fa-solid fa-phone" aria-hidden="true"></i>000-0000-0000</a>
            <p class="contact-tel-hours">営業時間 9:00〜18:00／定休日 日曜・祝日</p>
          </div>

          <!-- フォーム -->
          <?php echo do_shortcode('[contact-form-7 id="d7bc8dd" title="お問い合わせ" html_class="form"]'); ?>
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
