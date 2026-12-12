<!DOCTYPE html>
<html lang="ja">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- 検索エンジンのデータベース登録を回避 -->
    <meta name="robots" content="noindex">
    <title>ゴッツモータース ～みんなに寄り添う整備工場～</title>
    <meta name="description" content="ゴッツモータースは、車検・点検・整備の料金が事前に分かる地域密着の整備工場です。Webからのご予約は24時間受け付けています。">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;800&family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/main.js" defer></script>
  </head>

  <body>
    <!--  header  -->
    <header class="l-header">
      <div class="l-header-inner">
        <a class="logo" href="index.html">
          <span class="logo-icon" aria-hidden="true"><i class="fa-solid fa-wrench"></i></span>
          <span class="logo-text">
            <span class="logo-sub">みんなに寄り添う整備工場</span>
            <span class="logo-name">ゴッツモータース</span>
          </span>
        </a>

        <!-- nav（PC：横並び／タブレット・スマホ：開閉メニュー） -->
        <nav class="gnav" id="global-nav" aria-label="メインメニュー">
          <ul class="gnav-list">
            <li><a class="gnav-link" href="index.html" aria-current="page"><span class="gnav-en">HOME</span><span class="gnav-ja">ホーム</span></a></li>
            <li><a class="gnav-link" href="about.html"><span class="gnav-en">ABOUT</span><span class="gnav-ja">工場・スタッフ紹介</span></a></li>
            <li><a class="gnav-link" href="price.html"><span class="gnav-en">PRICE</span><span class="gnav-ja">料金表</span></a></li>
            <li><a class="gnav-link" href="inspection.html"><span class="gnav-en">INSPECTION</span><span class="gnav-ja">車検・点検</span></a></li>
            <li><a class="gnav-link" href="news.html"><span class="gnav-en">NEWS</span><span class="gnav-ja">お知らせ</span></a></li>
            <li><a class="gnav-link" href="faq.html"><span class="gnav-en">FAQ</span><span class="gnav-ja">よくある質問</span></a></li>
            <li class="gnav-item-contact"><a class="gnav-link" href="contact.html"><span class="gnav-en">CONTACT</span><span class="gnav-ja">お問い合わせ・ご予約</span></a></li>
          </ul>

          <!-- メニューを開いたときだけ表示 -->
          <div class="gnav-actions">
            <a class="btn btn-yellow" href="contact.html">Webで予約する<i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <a class="btn btn-dark" href="tel:000-0000-0000"><i class="fa-solid fa-phone" aria-hidden="true"></i><span class="en">000-0000-0000</span></a>
            <p class="gnav-hours">営業時間 9:00〜18:00／定休日 日曜・祝日</p>
          </div>
          <div class="gnav-catch">
            <p class="gnav-catch-title">みんなに寄り添う整備工場</p>
            <p class="gnav-catch-text">車検・点検・整備のことなら、地元のゴッツモータースへ</p>
          </div>
        </nav>

        <!-- 電話・予約（PCのみ） -->
        <div class="header-contact">
          <a class="header-tel en" href="tel:000-0000-0000"><i class="fa-solid fa-phone" aria-hidden="true"></i>000-0000-0000</a>
          <a class="btn btn-yellow header-btn" href="contact.html">ご予約・お問い合わせ</a>
        </div>

        <!-- ハンバーガーメニュー（タブレット・スマホ） -->
        <button class="menu-toggle" type="button" aria-label="メニューを開く" aria-expanded="false" aria-controls="global-nav">
          <span class="menu-toggle-bar"></span>
          <span class="menu-toggle-bar"></span>
          <span class="menu-toggle-bar"></span>
        </button>
      </div>
    </header>

    <!--  main  -->
    <main>
      <!--  hero  -->
      <section class="hero" aria-label="メインビジュアル">
        <div class="hero-slides">
          <!-- 写真が決まったら .img-ph を <img src="" alt=""> に差し替える -->
          <div class="hero-slide is-active"><div class="img-ph hero-ph">メイン画像1：整備中の写真</div></div>
          <div class="hero-slide"><div class="img-ph hero-ph">メイン画像2：整備中の写真</div></div>
          <div class="hero-slide"><div class="img-ph hero-ph">メイン画像3：整備中の写真</div></div>
        </div>
        <div class="hero-body l-container">
          <p class="hero-en en">GOTTSU MOTORS</p>
          <h1 class="hero-title">みんなに寄り添う<br>整備工場</h1>
          <p class="hero-lead">車検・点検・整備は、料金が分かる地元の工場へ。<br class="u-pc-only">初めての方にも、作業内容をわかりやすくご説明します。</p>
          <div class="hero-btns">
            <a class="btn btn-yellow btn-lg hero-btn-reserve" href="contact.html">Webで予約する<i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <a class="btn btn-white btn-lg" href="price.html">料金表を見る</a>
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
              <div class="img-ph policy-img">写真：点検中の手元</div>
              <div class="policy-body">
                <p class="policy-num en">01</p>
                <h3 class="policy-title">[こだわり1の見出し]</h3>
                <p class="policy-text">[こだわり1の説明文]</p>
              </div>
            </article>
            <article class="policy-card">
              <div class="img-ph policy-img">写真：お客様への説明</div>
              <div class="policy-body">
                <p class="policy-num en">02</p>
                <h3 class="policy-title">[こだわり2の見出し]</h3>
                <p class="policy-text">[こだわり2の説明文]</p>
              </div>
            </article>
            <article class="policy-card">
              <div class="img-ph policy-img">写真：清潔なピット</div>
              <div class="policy-body">
                <p class="policy-num en">03</p>
                <h3 class="policy-title">[こだわり3の見出し]</h3>
                <p class="policy-text">[こだわり3の説明文]</p>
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
            <a class="service-card" href="price.html">
              <div class="img-ph service-img">写真：料金の説明シーン</div>
              <div class="service-body">
                <div>
                  <p class="service-en en">PRICE</p>
                  <h3 class="service-title">料金表</h3>
                  <p class="service-text">車検・点検・オイル交換の料金を車種ごとに掲載</p>
                </div>
                <span class="arrow-circle" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>
              </div>
            </a>
            <a class="service-card" href="inspection.html">
              <div class="img-ph service-img">写真：検査ラインでの作業</div>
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
              <li>
                <a class="news-item" href="news-detail.html">
                  <time class="news-date en" datetime="2026-00-00">2026.00.00</time>
                  <span class="news-cat">[カテゴリ]</span>
                  <span class="news-title">[お知らせのタイトル]</span>
                </a>
              </li>
              <li>
                <a class="news-item" href="news-detail.html">
                  <time class="news-date en" datetime="2026-00-00">2026.00.00</time>
                  <span class="news-cat">[カテゴリ]</span>
                  <span class="news-title">[お知らせのタイトル]</span>
                </a>
              </li>
              <li>
                <a class="news-item" href="news-detail.html">
                  <time class="news-date en" datetime="2026-00-00">2026.00.00</time>
                  <span class="news-cat">[カテゴリ]</span>
                  <span class="news-title">[お知らせのタイトル]</span>
                </a>
              </li>
            </ul>
            <p class="news-more"><a class="link-arrow" href="news.html">一覧を見る<i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></p>
          </section>

          <section class="voice">
            <div class="section-title">
              <p class="section-title-en">VOICE</p>
              <h2 class="section-title-ja">お客様の声</h2>
            </div>
            <ul class="voice-list">
              <li class="voice-card">
                <i class="fa-solid fa-quote-left voice-icon" aria-hidden="true"></i>
                <p class="voice-text">[お客様の声]</p>
                <p class="voice-meta">[車種]／[年代]</p>
              </li>
              <li class="voice-card">
                <i class="fa-solid fa-quote-left voice-icon" aria-hidden="true"></i>
                <p class="voice-text">[お客様の声]</p>
                <p class="voice-meta">[車種]／[年代]</p>
              </li>
            </ul>
          </section>
        </div>
      </div>

      <!--  代表あいさつ  -->
      <section class="l-section l-section-gray">
        <div class="l-container message">
          <div class="img-ph message-img">写真：代表</div>
          <div class="message-body">
            <div class="section-title">
              <p class="section-title-en">MESSAGE</p>
              <h2 class="section-title-ja">代表あいさつ</h2>
            </div>
            <p class="message-lead">[あいさつの見出し]</p>
            <p class="message-text">[あいさつ文：整備で心がけていること、得意な整備などを短く]</p>
            <p class="message-name">[代表者名]</p>
            <p class="message-license">[保有資格]</p>
            <p class="message-btn"><a class="btn btn-outline" href="about.html">スタッフ紹介を見る<i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></p>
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
            <div class="img-ph access-map">Googleマップ</div>
            <dl class="access-list">
              <dt>住所</dt>
              <dd>〒000-0000 〇〇県〇〇市〇〇</dd>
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
            <a class="btn btn-dark btn-lg" href="contact.html">Webで予約・お問い合わせ<i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <a class="cta-tel en" href="tel:000-0000-0000"><i class="fa-solid fa-phone" aria-hidden="true"></i>000-0000-0000</a>
          </div>
        </div>
      </section>
    </main>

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
            <li><a href="index.html">ホーム</a></li>
            <li><a href="about.html">工場・スタッフ紹介</a></li>
            <li><a href="price.html">料金表</a></li>
            <li><a href="inspection.html">車検・点検</a></li>
            <li><a href="news.html">お知らせ</a></li>
            <li><a href="faq.html">よくある質問</a></li>
            <li><a href="contact.html">お問い合わせ・ご予約</a></li>
          </ul>
        </nav>
      </div>
      <p class="l-footer-note">※本サイトはポートフォリオ用の自主制作サイトです。工場は架空です。</p>
      <p class="l-footer-copy en"><small>&copy; 2026 GOTTSU MOTORS</small></p>
    </footer>

    <!--  スマホ下の固定メニュー  -->
    <div class="sp-fixnav">
      <a class="sp-fixnav-tel" href="tel:000-0000-0000"><i class="fa-solid fa-phone" aria-hidden="true"></i>電話する</a>
      <a class="sp-fixnav-reserve" href="contact.html">Webで予約する</a>
    </div>
  </body>
</html>
