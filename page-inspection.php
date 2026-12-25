<?php get_header(); ?>

    <!--  main  -->
    <main>
      <!--  ページタイトル  -->
      <div class="page-head">
        <div class="l-container">
          <p class="page-head-en en">INSPECTION</p>
          <h1 class="page-head-title">車検・点検</h1>
        </div>
      </div>

      <!--  車検の流れ  -->
      <section class="l-section">
        <div class="l-container">
          <div class="section-title">
            <p class="section-title-en">FLOW</p>
            <h2 class="section-title-ja">車検の流れ</h2>
          </div>
          <!-- 順番に意味があるので <ol>（番号付きリスト）にする -->
          <ol class="flow-list">
            <li class="flow-item">
              <div class="img-ph flow-img"><img src="<?php echo esc_url(get_template_directory_uri() . '/img/flow-01.jpg'); ?>" alt="お見積り"></div>
              <div class="flow-body">
                <p class="flow-step en">STEP 1</p>
                <h3 class="flow-title">お見積り</h3>
                <p class="flow-text">車両に異常がないか点検し、交換や修理が必要な部分があればお見積りをお伝えします。</p>
              </div>
            </li>
            <li class="flow-item">
              <div class="img-ph flow-img"><img src="<?php echo esc_url(get_template_directory_uri() . '/img/flow-02.jpg'); ?>" alt="受入点検"></div>
              <div class="flow-body">
                <p class="flow-step en">STEP 2</p>
                <h3 class="flow-title">受入点検</h3>
                <p class="flow-text">車検証の情報と、お預かりした車が一致しているかを確認します（車台番号・型式など）。</p>
              </div>
            </li>
            <li class="flow-item">
              <div class="img-ph flow-img"><img src="<?php echo esc_url(get_template_directory_uri() . '/img/flow-03.jpg'); ?>" alt="整備"></div>
              <div class="flow-body">
                <p class="flow-step en">STEP 3</p>
                <h3 class="flow-title">整備</h3>
                <p class="flow-text">お見積りをもとに整備します。整備の後、もう一度異常や不具合がないか確認します。</p>
              </div>
            </li>
            <li class="flow-item">
              <div class="img-ph flow-img"><img src="<?php echo esc_url(get_template_directory_uri() . '/img/flow-04.jpg'); ?>" alt="完成検査"></div>
              <div class="flow-body">
                <p class="flow-step en">STEP 4</p>
                <h3 class="flow-title">完成検査</h3>
                <p class="flow-text">整備が終わった車を検査します（ブレーキ、ライト、排ガスなど）。</p>
              </div>
            </li>
          </ol>
          <p class="flow-goal">車検完了</p>
        </div>
      </section>

      <!--  定期点検の流れ  -->
      <section class="l-section l-section-gray">
        <div class="l-container">
          <div class="section-title">
            <p class="section-title-en">MAINTENANCE</p>
            <h2 class="section-title-ja">定期点検の流れ</h2>
          </div>
          <ol class="flow-list">
            <li class="flow-item">
              <div class="img-ph flow-img"><img src="<?php echo esc_url(get_template_directory_uri() . '/img/flow-05.jpg'); ?>" alt="点検開始"></div>
              <div class="flow-body">
                <p class="flow-step en">STEP 1</p>
                <h3 class="flow-title">点検開始</h3>
                <p class="flow-text">車を点検し、点検整備記録簿にそって状態を確認します。</p>
              </div>
            </li>
            <li class="flow-item">
              <div class="img-ph flow-img"><img src="<?php echo esc_url(get_template_directory_uri() . '/img/flow-06.jpg'); ?>" alt="調整・整備"></div>
              <div class="flow-body">
                <p class="flow-step en">STEP 2</p>
                <h3 class="flow-title">調整・整備</h3>
                <p class="flow-text">ブレーキなどを分解して清掃・調整し、不具合がないか確認します。</p>
              </div>
            </li>
            <li class="flow-item">
              <div class="img-ph flow-img"><img src="<?php echo esc_url(get_template_directory_uri() . '/img/flow-07.jpg'); ?>" alt="点検終了"></div>
              <div class="flow-body">
                <p class="flow-step en">STEP 3</p>
                <h3 class="flow-title">点検終了</h3>
                <p class="flow-text">整備した箇所を点検整備記録簿に記入して完了です。</p>
              </div>
            </li>
          </ol>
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