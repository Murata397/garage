<!DOCTYPE html>
<html lang="ja">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- 検索エンジンのデータベース登録を回避 -->
    <meta name="robots" content="noindex">
    <meta name="description" content="ゴッツモータースは、車検・点検・整備の料金が事前に分かる地域密着の整備工場です。Webからのご予約は24時間受け付けています。">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;800&family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style.css">
    <script src="<?php echo get_template_directory_uri(); ?>/js/main.js" defer></script>
    <?php wp_head(); ?>
  </head>

  <body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <!--  header  -->
    <header class="l-header">
      <div class="l-header-inner">
        <a class="logo" href="<?php echo esc_url(home_url('/')); ?>">
          <span class="logo-icon" aria-hidden="true"><i class="fa-solid fa-wrench"></i></span>
          <span class="logo-text">
            <span class="logo-sub">みんなに寄り添う整備工場</span>
            <span class="logo-name">ゴッツモータース</span>
          </span>
        </a>

        <!-- nav（PC：横並び／タブレット・スマホ：開閉メニュー） -->
        <nav class="gnav" id="global-nav" aria-label="メインメニュー">
          <ul class="gnav-list">
            <!-- 表示中のページのリンクにだけ aria-current="page" を付ける -->
            <li><a class="gnav-link" href="<?php echo esc_url(home_url('/')); ?>" <?php if (is_front_page()) echo 'aria-current="page"'; ?>><span class="gnav-en">HOME</span><span class="gnav-ja">ホーム</span></a></li>
            <li><a class="gnav-link" href="<?php echo esc_url(home_url('/about/')); ?>" <?php if (is_page('about')) echo 'aria-current="page"'; ?>><span class="gnav-en">ABOUT</span><span class="gnav-ja">工場・スタッフ紹介</span></a></li>
            <li><a class="gnav-link" href="<?php echo esc_url(home_url('/price/')); ?>" <?php if (is_page('price')) echo 'aria-current="page"'; ?>><span class="gnav-en">PRICE</span><span class="gnav-ja">料金表</span></a></li>
            <li><a class="gnav-link" href="<?php echo esc_url(home_url('/inspection/')); ?>" <?php if (is_page('inspection')) echo 'aria-current="page"'; ?>><span class="gnav-en">INSPECTION</span><span class="gnav-ja">車検・点検</span></a></li>
            <!-- お知らせは、一覧（is_home）と記事の詳細（is_single）のどちらでも現在地にする -->
            <li><a class="gnav-link" href="<?php echo esc_url(home_url('/news/')); ?>" <?php if (is_page('news') || is_home() || is_single()) echo 'aria-current="page"'; ?>><span class="gnav-en">NEWS</span><span class="gnav-ja">お知らせ</span></a></li>
            <li><a class="gnav-link" href="<?php echo esc_url(home_url('/faq/')); ?>" <?php if (is_page('faq')) echo 'aria-current="page"'; ?>><span class="gnav-en">FAQ</span><span class="gnav-ja">よくある質問</span></a></li>
            <li class="gnav-item-contact"><a class="gnav-link" href="<?php echo esc_url(home_url('/contact/')); ?>" <?php if (is_page('contact')) echo 'aria-current="page"'; ?>><span class="gnav-en">CONTACT</span><span class="gnav-ja">お問い合わせ・ご予約</span></a></li>
          </ul>

          <!-- メニューを開いたときだけ表示 -->
          <div class="gnav-actions">
            <a class="btn btn-yellow" href="<?php echo esc_url(home_url('/contact/')); ?>">Webで予約する<i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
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
          <a class="btn btn-yellow header-btn" href="<?php echo esc_url(home_url('/contact/')); ?>">ご予約・お問い合わせ</a>
        </div>

        <!-- ハンバーガーメニュー（タブレット・スマホ） -->
        <button class="menu-toggle" type="button" aria-label="メニューを開く" aria-expanded="false" aria-controls="global-nav">
          <span class="menu-toggle-bar"></span>
          <span class="menu-toggle-bar"></span>
          <span class="menu-toggle-bar"></span>
        </button>
      </div>
    </header>