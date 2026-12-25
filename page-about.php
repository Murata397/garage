<?php get_header(); ?>

    <!--  main  -->
    <main>
      <!--  ページタイトル  -->
      <div class="page-head">
        <div class="l-container">
          <p class="page-head-en en">ABOUT</p>
          <h1 class="page-head-title">工場・スタッフ紹介</h1>
        </div>
      </div>

      <!--  工場について  -->
      <section class="l-section">
        <div class="l-container">
          <div class="section-title">
            <p class="section-title-en">FACTORY</p>
            <h2 class="section-title-ja">工場について</h2>
          </div>
          <div class="factory-list">
            <div class="factory-item">
              <div class="img-ph factory-img"><img src="<?php echo esc_url(get_template_directory_uri() . '/img/factory-01.jpg'); ?>" alt="ピット（整備工場）"></div>
              <div class="factory-body">
                <h3 class="factory-title">ピット（整備工場）</h3>
                <p class="factory-text">ゴッツモータースのピットは、最新の設備を備えた整備工場です。お客様の大切なお車を丁寧に整備し、安全で快適なドライブをサポートします。</p>
              </div>
            </div>
            <div class="factory-item">
              <div class="img-ph factory-img"><img src="<?php echo esc_url(get_template_directory_uri() . '/img/factory-02.jpg'); ?>" alt="検査場"></div>
              <div class="factory-body">
                <h3 class="factory-title">検査場</h3>
                <p class="factory-text">ゴッツモータースの検査場は、最新の検査設備を備えた専門の場所です。お客様のお車を丁寧に検査し、安全で快適なドライブをサポートします。</p>
              </div>
            </div>
            <div class="factory-item">
              <div class="img-ph factory-img"><img src="<?php echo esc_url(get_template_directory_uri() . '/img/factory-03.jpg'); ?>" alt="設備・待合スペース"></div>
              <div class="factory-body">
                <h3 class="factory-title">設備・待合スペース</h3>
                <p class="factory-text">ゴッツモータースの待合室は、快適で清潔な空間です。お客様が整備中にリラックスしてお待ちいただけるよう、快適な環境を提供しています。</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!--  スタッフ紹介  -->
      <section class="l-section l-section-gray">
        <div class="l-container">
          <div class="section-title">
            <p class="section-title-en">STAFF</p>
            <h2 class="section-title-ja">スタッフ紹介</h2>
          </div>
          <!-- スタッフの人数分 .staff-item をコピーする -->
          <div class="staff-list">
            <article class="staff-item">
              <div class="img-ph staff-img"><img src="<?php echo esc_url(get_template_directory_uri() . '/img/message.jpg'); ?>" alt="伍津 太郎"></div>
              <div class="staff-body">
                <h3 class="staff-name">伍津 太郎</h3>
                <p class="staff-role">工場長／二級自動車整備士／自動車検査員</p>
                <dl class="staff-data">
                  <dt>心がけていること</dt><dd>お客様にとって安心安全な整備を提供すること</dd>
                  <dt>得意な作業</dt><dd>エンジンのオーバーホール（ロータリーエンジンならショートエンジン2時間で組めます。）</dd>
                  <dt>趣味</dt><dd>自分の車のメンテナンスやチューニング</dd>
                  <dt>ひとこと</dt><dd>お客様に笑顔と安心をお届けできるよう、常に丁寧に取り組んでいます。不安なことや気になることがあれば、お気軽にご相談ください。</dd>
                </dl>
              </div>
            </article>
            <article class="staff-item">
              <div class="img-ph staff-img"><img src="<?php echo esc_url(get_template_directory_uri() . '/img/staff-02.jpg'); ?>" alt="後通 一郎"></div>
              <div class="staff-body">
                <h3 class="staff-name">後通 一郎</h3>
                <p class="staff-role">二級自動車整備士</p>
                <dl class="staff-data">
                  <dt>心がけていること</dt><dd>お客様に寄り添った整備</dd>
                  <dt>得意な作業</dt><dd>ブレーキのオーバーホール</dd>
                  <dt>趣味</dt><dd>釣り</dd>
                  <dt>ひとこと</dt><dd>お客様に満足いただけるよう頑張ります。</dd>
                </dl>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- 会社概要 -->
      <section class="l-section">
        <div class="l-container">
          <div class="section-title">
            <p class="section-title-en">COMPANY</p>
            <h2 class="section-title-ja">会社概要</h2>
          </div>
          <table class="company-table">
            <tr>
              <th scope="row">会社名</th>
              <td>ゴッツモータース</td>
            </tr>
            <tr>
              <th scope="row">代表者</th>
              <td>村田 陸</td>
            </tr>
            <tr>
              <th scope="row">所在地</th>
              <td>〒000-0000 〇〇県〇〇市〇〇</td>
            </tr>
            <tr>
              <th scope="row">電話番号</th>
              <td><a href="tel:000-0000-0000">000-0000-0000</a></td>
            </tr>
            <tr>
              <th scope="row">営業時間・定休日</th>
              <td>9:00〜18:00／日曜・祝日</td>
            </tr>
            <tr>
              <th scope="row">事業内容</th>
              <td>車検、法定点検、一般整備</td>
            </tr>
          </table>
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
            <a class="btn btn-dark btn-lg" href="<?php echo esc_url(home_url('/contact/')); ?>">Webで予約・お問い合わせ<i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <a class="cta-tel en" href="tel:000-0000-0000"><i class="fa-solid fa-phone" aria-hidden="true"></i>000-0000-0000</a>
          </div>
        </div>
      </section>

    </main>

<?php get_footer(); ?>