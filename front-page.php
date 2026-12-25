<?php get_header(); ?>

    <!--  main  -->
    <main>
      <!--  hero  -->
      <section class="hero" aria-label="メインビジュアル">
        <div class="hero-slides">
          <div class="hero-slide is-active"><div class="img-ph hero-ph"><img src="<?php echo esc_url( get_template_directory_uri() . '/img/factory-01.jpg' ); ?>" alt="メイン画像1：清潔なピットの写真"></div></div>
          <div class="hero-slide"><div class="img-ph hero-ph"><img src="<?php echo esc_url( get_template_directory_uri() . '/img/policy-02.jpg' ); ?>" alt="メイン画像2：お客様への説明"></div></div>
          <div class="hero-slide"><div class="img-ph hero-ph"><img src="<?php echo esc_url( get_template_directory_uri() . '/img/factory-03.jpg' ); ?>" alt="メイン画像3：清潔な待合室の写真"></div></div>
        </div>
        <div class="hero-body l-container">
          <p class="hero-en en">GOTTSU MOTORS</p>
          <h1 class="hero-title">みんなに寄り添う<br>整備工場</h1>
          <p class="hero-lead">車検・点検・整備は、料金が分かる地元の工場へ。<br class="u-pc-only">初めての方にも、作業内容をわかりやすくご説明します。</p>
          <div class="hero-btns">
            <a class="btn btn-yellow btn-lg hero-btn-reserve" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Webで予約する<i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <a class="btn btn-white btn-lg" href="<?php echo esc_url( home_url( '/price/' ) ); ?>">料金表を見る</a>
          </div>
          <div class="hero-controls">
            <div class="hero-dots">
              <button class="hero-dot is-active" type="button" aria-label="1枚目の画像を表示" aria-current="true"></button>
              <button class="hero-dot" type="button" aria-label="2枚目の画像を表示"></button>
              <button class="hero-dot" type="button" aria-label="3枚目の画像を表示"></button>
            </div>
            <!-- 自動の切り替えを止める・再開する（アイコンと aria-label はJSで切り替え） -->
            <button class="hero-pause" type="button" aria-label="スライドを一時停止">
              <i class="fa-solid fa-pause" aria-hidden="true"></i>
            </button>
          </div>
        </div>
      </section>

      <!--  営業情報  -->
      <div class="info">
        <dl class="info-inner">
          <div class="info-item">
            <dt class="info-label">営業時間</dt>
            <dd class="info-value en">9:00 – 18:00</dd>
          </div>
          <div class="info-item">
            <dt class="info-label">定休日</dt>
            <dd class="info-value">日曜・祝日</dd>
          </div>
          <div class="info-item info-item-tel">
            <dt class="info-label">お電話でのご予約</dt>
            <dd class="info-value en"><a href="tel:000-0000-0000">000-0000-0000</a></dd>
          </div>
        </dl>
      </div>

      <!--  整備で心がけていること  -->
      <section class="l-section">
        <div class="l-container">
          <div class="section-title">
            <p class="section-title-en">OUR POLICY</p>
            <h2 class="section-title-ja">整備で心がけていること</h2>
          </div>
          <div class="policy-list">
            <article class="policy-card">
              <div class="img-ph policy-img"><img src="<?php echo esc_url( get_template_directory_uri() . '/img/policy-02.jpg' ); ?>" alt="作業説明の写真"></div>
              <div class="policy-body">
                <p class="policy-num en">01</p>
                <h3 class="policy-title">丁寧な作業説明</h3>
                <p class="policy-text">現在のお車の状態や整備内容について、丁寧に説明させていただきます。</p>
              </div>
            </article>
            <article class="policy-card">
              <div class="img-ph policy-img"><img src="<?php echo esc_url( get_template_directory_uri() . '/img/service-02.jpg' ); ?>" alt="お客様への説明"></div>
              <div class="policy-body">
                <p class="policy-num en">02</p>
                <h3 class="policy-title">丁寧な料金説明</h3>
                <p class="policy-text">どうしてこの料金になるのか、<br>なぜ今この整備が必要なのかを丁寧に説明させていただきます。</p>
              </div>
            </article>
            <article class="policy-card">
              <div class="img-ph policy-img"><img src="<?php echo esc_url( get_template_directory_uri() . '/img/factory-01.jpg' ); ?>" alt="清潔なピット"></div>
              <div class="policy-body">
                <p class="policy-num en">03</p>
                <h3 class="policy-title">清潔なピット</h3>
                <p class="policy-text">常に清潔なピットを維持し、最高の整備環境を提供します。</p>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!--  料金と点検の内容  -->
      <section class="l-section l-section-gray">
        <div class="l-container">
          <div class="section-title">
            <p class="section-title-en">SERVICE</p>
            <h2 class="section-title-ja">料金と点検の内容</h2>
          </div>
          <div class="service-list">
            <a class="service-card" href="<?php echo esc_url( home_url( '/price/' ) ); ?>">
              <div class="img-ph service-img"><img src="<?php echo esc_url( get_template_directory_uri() . '/img/estimate.jpg' ); ?>" alt="料金の説明シーン"></div>
              <div class="service-body">
                <div>
                  <p class="service-en en">PRICE</p>
                  <h3 class="service-title">料金表</h3>
                  <p class="service-text">車検・点検・オイル交換の料金を車種ごとに掲載</p>
                </div>
                <span class="arrow-circle" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>
              </div>
            </a>
            <a class="service-card" href="<?php echo esc_url( home_url( '/inspection/' ) ); ?>">
              <div class="img-ph service-img"><img src="<?php echo esc_url( get_template_directory_uri() . '/img/pit.jpg' ); ?>" alt="車検・点検の流れ"></div>
              <div class="service-body">
                <div>
                  <p class="service-en en">INSPECTION</p>
                  <h3 class="service-title">車検・点検の流れ</h3>
                  <p class="service-text">お見積りから完了まで、何をするのかを写真で紹介</p>
                </div>
                <span class="arrow-circle" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>
              </div>
            </a>
          </div>
        </div>
      </section>

      <!--  お知らせ・お客様の声  -->
      <div class="l-section">
        <div class="l-container topics">
          <section class="news">
            <div class="section-title">
              <p class="section-title-en">NEWS</p>
              <h2 class="section-title-ja">お知らせ</h2>
            </div>
            <ul class="news-list">
              <?php
                $args = array(
                  'post_type' => 'post',
                  'posts_per_page' => 3,
                );
                $news_query = new WP_Query($args);
                if ($news_query->have_posts()) :
                  while ($news_query->have_posts()) : $news_query->the_post();
              ?>
                    <li>
                      <a class="news-item" href="<?php the_permalink(); ?>">
                        <time class="news-date en" datetime="<?php the_time('Y-m-d'); ?>"><?php the_time('Y.m.d'); ?></time>
                        <span class="news-cat"><?php $cat = get_the_category(); echo esc_html($cat[0]->name); ?></span>
                        <span class="news-title"><?php the_title(); ?></span>
                      </a>
                    </li>
              <?php
                  endwhile;
                  wp_reset_postdata();
                else :
              ?>
                  <li>
                    <p>お知らせはありません。</p>
                  </li>
              <?php endif; ?>
            </ul>
            <p class="news-more"><a class="link-arrow" href="<?php echo esc_url( home_url( '/news/' ) ); ?>">一覧を見る<i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></p>
          </section>

          <section class="voice">
            <div class="section-title">
              <p class="section-title-en">VOICE</p>
              <h2 class="section-title-ja">お客様の声</h2>
            </div>
            <ul class="voice-list">
              <?php
                $args = array(
                  'post_type' => 'voice',
                  'posts_per_page' => 2,
                );
                $voice_query = new WP_Query($args);
                if ($voice_query->have_posts()) :
                  while ($voice_query->have_posts()) : $voice_query->the_post();
              ?>
                    <li class="voice-card">
                      <i class="fa-solid fa-quote-left voice-icon" aria-hidden="true"></i>
                      <p class="voice-text"><?php echo wp_kses_post(get_field('voice_text')); ?></p>
                      <p class="voice-meta"><?php echo esc_html(get_field('voice_car')); ?>／<?php echo esc_html(get_field('voice_age')); ?></p>
                    </li>
              <?php
                  endwhile;
                  wp_reset_postdata();
                else :
              ?>
                  <li class="voice-card">
                    <p>お客様の声はありません。</p>
                  </li>
              <?php endif; ?>
            </ul>
          </section>
        </div>
      </div>

      <!--  代表あいさつ  -->
      <section class="l-section l-section-gray">
        <div class="l-container message">
          <div class="img-ph message-img"><img src="<?php echo get_template_directory_uri(); ?>/img/message.jpg" alt="代表画像"></div>
          <div class="message-body">
            <div class="section-title">
              <p class="section-title-en">MESSAGE</p>
              <h2 class="section-title-ja">工場長あいさつ</h2>
            </div>
            <p class="message-lead">いつもゴッツモータースを選んでいただきありがとうございます！</p>
            <p class="message-text">お客様のお車を自分の車よりも大切に丁寧に整備することを心が得ています。</p>
            <p class="message-name">[工場長名]：伍津 太郎</p>
            <p class="message-license">[保有資格]：二級自動車整備士／自動車検査員</p>
            <p class="message-btn"><a class="btn btn-outline" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">スタッフ紹介を見る<i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></p>
          </div>
        </div>
      </section>

      <!--  アクセス  -->
      <section class="l-section" id="access">
        <div class="l-container">
          <div class="section-title">
            <p class="section-title-en">ACCESS</p>
            <h2 class="section-title-ja">アクセス</h2>
          </div>
          <div class="access">
            <!-- Googleマップの埋め込み -->
            <div class="img-ph access-map"><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d13833.631630878292!2d141.47345537196546!3d43.05110141834909!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x5f0b2c8d8ae2d0a5%3A0xed8bdb4d6a0e683c!2z44CSMDA0LTAwMDQ!5e1!3m2!1sja!2sjp!4v1797773007008!5m2!1sja!2sjp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe></div>
            <dl class="access-list">
              <dt>住所</dt>
              <dd>〒004-0004 北海道札幌市厚別区厚別東4条</dd>
              <dt>電話番号</dt>
              <dd class="access-tel en"><a href="tel:000-0000-0000">000-0000-0000</a></dd>
              <dt>営業時間</dt>
              <dd>9:00〜18:00</dd>
              <dt>定休日</dt>
              <dd>日曜・祝日</dd>
            </dl>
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