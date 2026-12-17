<?php get_header(); ?>

    <!--  main  -->
    <main>
      <!--  ページタイトル  -->
      <div class="page-head">
        <div class="l-container">
          <p class="page-head-en en">PRICE</p>
          <h1 class="page-head-title">料金表</h1>
        </div>
      </div>

      <!--  料金表  -->
      <!-- WordPressでは料金を管理画面から更新（カスタム投稿タイプ＋ACF） -->
      <div class="l-section">
        <div class="l-container">
          <!-- ページ内リンク（固定ヘッダーに隠れないよう base.scss の scroll-padding-top で調整済み） -->
          <nav aria-label="料金表の目次">
            <ul class="price-nav">
              <li><a class="btn btn-outline" href="#shaken">車検</a></li>
              <li><a class="btn btn-outline" href="#tenken">12か月点検</a></li>
              <li><a class="btn btn-outline" href="#oil">オイル交換</a></li>
              <li><a class="btn btn-outline" href="#tire">タイヤ交換・組替</a></li>
            </ul>
          </nav>

          <!-- 車検 -->
          <section class="price-block" id="shaken">
            <h2 class="price-title">車検</h2>
            <p class="price-scroll-hint">※表は横にスクロールできます</p>
            <div class="price-table-wrap" tabindex="0" role="region" aria-label="車検の料金表">
              <table class="price-table">
                <thead>
                  <tr>
                    <th scope="col">項目</th>
                    <th scope="col">軽自動車</th>
                    <th scope="col">普通車</th>
                    <th scope="col">RV・SUV・1BOX</th>
                  </tr>
                </thead>
                <?php
                $price_query = new WP_Query(array(
                  'post_type'      => 'price_item',
                  'posts_per_page' => -1,
                  'orderby'        => 'date',
                  'order'          => 'ASC',
                  'meta_key'       => 'price_category',
                  'meta_value'     => '車検',
                ));
                ?>
                <tbody>
                  <?php $total_kei = 0; $total_futsu = 0; $total_rv = 0; ?>
                  <?php while ($price_query->have_posts()) : $price_query->the_post(); ?>
                    <tr>
                      <th scope="row"><?php the_title(); ?></th>
                      <td><?php echo esc_html(number_format(get_field('price_kei'))); ?>円</td>
                      <td><?php echo esc_html(number_format(get_field('price_futsu'))); ?>円</td>
                      <td><?php echo esc_html(number_format(get_field('price_rv'))); ?>円</td>
                    </tr>
                    <?php
                    $total_kei   += (int) get_field('price_kei');
                    $total_futsu += (int) get_field('price_futsu');
                    $total_rv    += (int) get_field('price_rv');
                    ?>
                  <?php endwhile; ?>
                  <?php wp_reset_postdata(); ?>
                  <tr class="price-total">
                    <th scope="row">合計</th>
                    <td><?php echo esc_html(number_format($total_kei)); ?>円</td>
                    <td><?php echo esc_html(number_format($total_futsu)); ?>円</td>
                    <td><?php echo esc_html(number_format($total_rv)); ?>円</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          <!-- 12か月点検 -->
          <section class="price-block" id="tenken">
            <h2 class="price-title">12か月点検</h2>
            <p class="price-scroll-hint">※表は横にスクロールできます</p>
            <div class="price-table-wrap" tabindex="0" role="region" aria-label="12か月点検の料金表">
              <table class="price-table">
                <thead>
                  <tr>
                    <th scope="col">項目</th>
                    <th scope="col">軽自動車</th>
                    <th scope="col">普通車</th>
                    <th scope="col">RV・SUV・1BOX</th>
                  </tr>
                </thead>
                <?php
                $price_query = new WP_Query(array(
                  'post_type'      => 'price_item',
                  'posts_per_page' => -1,
                  'orderby'        => 'date',
                  'order'          => 'ASC',
                  'meta_key'       => 'price_category',
                  'meta_value'     => '法定12か月点検',
                ));
                ?>
                <tbody>
                  <?php while ($price_query->have_posts()) : $price_query->the_post(); ?>
                    <tr>
                      <th scope="row"><?php the_title(); ?></th>
                      <td><?php echo esc_html(number_format(get_field('price_kei'))); ?>円</td>
                      <td><?php echo esc_html(number_format(get_field('price_futsu'))); ?>円</td>
                      <td><?php echo esc_html(number_format(get_field('price_rv'))); ?>円</td>
                    </tr>
                  <?php endwhile; ?>
                  <?php wp_reset_postdata(); ?>
                </tbody>
              </table>
            </div>
          </section>

          <!-- オイル交換 -->
          <section class="price-block" id="oil">
            <h2 class="price-title">オイル交換</h2>
            <p class="price-scroll-hint">※表は横にスクロールできます</p>
            <div class="price-table-wrap" tabindex="0" role="region" aria-label="オイル交換の料金表">
              <table class="price-table">
                <thead>
                  <tr>
                    <th scope="col">項目</th>
                    <th scope="col">軽自動車</th>
                    <th scope="col">普通車</th>
                    <th scope="col">RV・SUV・1BOX</th>
                  </tr>
                </thead>
                <?php
                $price_query = new WP_Query(array(
                  'post_type'      => 'price_item',
                  'posts_per_page' => -1,
                  'orderby'        => 'date',
                  'order'          => 'ASC',
                  'meta_key'       => 'price_category',
                  'meta_value'     => 'オイル交換',
                ));
                ?>
                <tbody>
                  <?php while ($price_query->have_posts()) : $price_query->the_post(); ?>
                    <tr>
                      <th scope="row"><?php the_title(); ?></th>
                      <td><?php echo is_numeric(get_field('price_kei')) ? esc_html(number_format(get_field('price_kei'))) . '円' : '—'; ?></td>
                      <td><?php echo is_numeric(get_field('price_futsu')) ? esc_html(number_format(get_field('price_futsu'))) . '円' : '—'; ?></td>
                      <td><?php echo is_numeric(get_field('price_rv')) ? esc_html(number_format(get_field('price_rv'))) . '円' : '—'; ?></td>
                    </tr>
                  <?php endwhile; ?>
                  <?php wp_reset_postdata(); ?>
                </tbody>
              </table>
            </div>
            <p class="price-table-note">※DL-1はディーゼル車用のオイルです（軽自動車にディーゼル車はありません）。</p>
          </section>

          <!-- タイヤ交換・組替 -->
          <section class="price-block" id="tire">
            <h2 class="price-title">タイヤ交換・組替</h2>
            <p class="price-scroll-hint">※表は横にスクロールできます</p>
            <div class="price-table-wrap" tabindex="0" role="region" aria-label="タイヤ交換・組替の料金表">
              <table class="price-table">
                <thead>
                  <tr>
                    <th scope="col">項目</th>
                    <th scope="col">軽自動車</th>
                    <th scope="col">普通車</th>
                    <th scope="col">RV・SUV・1BOX</th>
                  </tr>
                </thead>
                <?php
                $price_query = new WP_Query(array(
                  'post_type'      => 'price_item',
                  'posts_per_page' => -1,
                  'orderby'        => 'date',
                  'order'          => 'ASC',
                  'meta_key'       => 'price_category',
                  'meta_value'     => 'タイヤ交換・組替',
                ));
                ?>
                <tbody>
                  <?php while ($price_query->have_posts()) : $price_query->the_post(); ?>
                    <tr>
                      <th scope="row"><?php the_title(); ?></th>
                      <td><?php echo esc_html(number_format(get_field('price_kei'))); ?>円</td>
                      <td><?php echo esc_html(number_format(get_field('price_futsu'))); ?>円</td>
                      <td><?php echo esc_html(number_format(get_field('price_rv'))); ?>円</td>
                    </tr>
                  <?php endwhile; ?>
                  <?php wp_reset_postdata(); ?>
                </tbody>
              </table>
            </div>
          </section>

          <!-- 注意書き -->
          <ul class="price-note">
            <li>表示の料金はすべて税込です。</li>
            <li>車検の法定費用は車の重さや年式で変わります。</li>
            <li>部品の交換が必要な場合は、作業の前にお見積りをお伝えします。</li>
          </ul>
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
            <a class="btn btn-dark btn-lg" href="<?php echo esc_url(home_url('/contact/')); ?>">Webで予約・お問い合わせ<i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            <a class="cta-tel en" href="tel:000-0000-0000"><i class="fa-solid fa-phone" aria-hidden="true"></i>000-0000-0000</a>
          </div>
        </div>
      </section>
    </main>

<?php get_footer(); ?>