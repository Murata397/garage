<!--  footer  -->
    <footer class="l-footer">
      <a class="l-footer-pagetop" href="#top" aria-label="ページの先頭へ戻る"><i class="fa-solid fa-arrow-up" aria-hidden="true"></i></a>
      <div class="l-container l-footer-inner">
        <div class="l-footer-info">
          <p class="l-footer-logo">
            <span class="logo-icon" aria-hidden="true"><i class="fa-solid fa-wrench"></i></span>ゴッツモータース
          </p>
          <address class="l-footer-address">〒000-0000 〇〇県〇〇市〇〇<br>TEL 000-0000-0000<br>営業時間 9:00〜18:00／定休日 日曜・祝日</address>
        </div>
        <nav class="l-footer-nav" aria-label="フッターメニュー">
          <ul class="l-footer-nav-list">
            <li><a href="<?php echo esc_url(home_url('/')); ?>">ホーム</a></li>
            <li><a href="<?php echo esc_url(home_url('/about/')); ?>">工場・スタッフ紹介</a></li>
            <li><a href="<?php echo esc_url(home_url('/price/')); ?>">料金表</a></li>
            <li><a href="<?php echo esc_url(home_url('/inspection/')); ?>">車検・点検</a></li>
            <li><a href="<?php echo esc_url(home_url('/news/')); ?>">お知らせ</a></li>
            <li><a href="<?php echo esc_url(home_url('/faq/')); ?>">よくある質問</a></li>
            <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">お問い合わせ・ご予約</a></li>
          </ul>
        </nav>
      </div>
      <p class="l-footer-note">※本サイトはポートフォリオ用の自主制作サイトです。工場は架空です。</p>
      <p class="l-footer-copy en"><small>&copy; 2026 GOTTSU MOTORS</small></p>
    </footer>

    <!--  スマホ下の固定メニュー  -->
    <div class="sp-fixnav">
      <a class="sp-fixnav-tel" href="tel:000-0000-0000"><i class="fa-solid fa-phone" aria-hidden="true"></i>電話する</a>
      <a class="sp-fixnav-reserve" href="<?php echo esc_url(home_url('/contact/')); ?>">Webで予約する</a>
    </div>
    <?php wp_footer(); ?>
  </body>
</html>
