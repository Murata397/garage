<?php get_header(); ?>

    <!--  main  -->
    <main>
      <!--  ページタイトル  -->
      <div class="page-head">
        <div class="l-container">
          <p class="page-head-en en">FAQ</p>
          <h1 class="page-head-title">よくある質問</h1>
        </div>
      </div>

      <!--  よくある質問  -->
      <!-- 質問をクリックすると回答が開く（<details> の機能なのでJSは不要） -->
      <section class="l-section" aria-label="よくある質問の一覧">
        <div class="l-container">
          <!-- カテゴリへのページ内リンク -->
          <nav class="faq-nav" aria-label="質問のカテゴリ">
            <ul class="faq-nav-list">
              <li><a class="faq-nav-link" href="#faq-shaken">車検</a></li>
              <li><a class="faq-nav-link" href="#faq-maintenance">点検・整備</a></li>
              <li><a class="faq-nav-link" href="#faq-repair">修理・トラブル</a></li>
              <li><a class="faq-nav-link" href="#faq-price">料金・支払い</a></li>
              <li><a class="faq-nav-link" href="#faq-reservation">予約・入庫</a></li>
            </ul>
          </nav>

          <!--  車検  -->
          <section class="faq-category" id="faq-shaken">
            <h2 class="faq-category-title"><span class="faq-category-en en">INSPECTION</span>車検について</h2>
            <div class="faq-list">
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">車検は何日前から受けられますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>車検の有効期間が満了する日の2か月前から受けられます。この期間内に受ければ、次の有効期間は今の満了日から数えられるので損はありません。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">車検にはどれくらい時間がかかりますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>年式・車種・走行距離等によって異なりますが、最短1日で返車可能です。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">車検の際に必要な書類は何ですか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>車検証、自賠責保険証明書、自動車税（種別割）納税証明書をご用意ください。納税証明書は、電子で確認できる場合は不要です。ご不明な点はお気軽にお問い合わせください。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">車検費用はどれくらいかかりますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>車検費用は、重量税・自賠責保険料などの法定費用と、点検・整備費用の合計です。車種や車の状態によって異なりますので、<a href="<?php echo esc_url( home_url( '/price/' ) ); ?>">料金案内</a>をご覧いただくか、お見積もりをご依頼ください。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">車検に通らなかった場合はどうなりますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>不合格の箇所をご説明し、必要な整備のお見積もりをお出しします。ご了承いただいてから整備を行い、再検査を受けます。</p></div>
              </details>
            </div>
          </section>

          <!--  点検・整備  -->
          <section class="faq-category" id="faq-maintenance">
            <h2 class="faq-category-title"><span class="faq-category-en en">MAINTENANCE</span>点検・整備について</h2>
            <div class="faq-list">
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">オイル交換だけでもお願いできますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>はい、オイル交換だけでも承ります。お気軽にお越しください。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">タイヤ交換や履き替えにも対応していますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>はい、タイヤの交換や、夏タイヤ・冬タイヤの履き替えに対応しています。シーズン前は混み合いますので、早めのご予約をおすすめします。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">エンジンから異音がするのですが、点検してもらえますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>はい、点検いたします。いつ・どんな音がするか（走り出し、加速時、ブレーキ時など）を教えていただけると、原因を見つけやすくなります。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">警告灯が点灯した場合、すぐに持ち込んでも大丈夫ですか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>はい、お持ち込みください。ただし、赤色の警告灯が点灯している場合は、無理に走行せず安全な場所に停車し、まずはお電話でご相談ください。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">他店で購入した車でも車検や整備を受けられますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>はい、他のお店で買った車でも診断や整備が可能です。ただし、別途追加料金（診断料￥6,000）が発生いたします。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">輸入車の整備にも対応していますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>車種によって対応できる内容が異なります。メーカー・車種・年式をお知らせいただければ、対応可能かどうかをご案内します。</p></div>
              </details>
            </div>
          </section>

          <!--  修理・トラブル  -->
          <section class="faq-category" id="faq-repair">
            <h2 class="faq-category-title"><span class="faq-category-en en">REPAIR</span>修理・トラブルについて</h2>
            <div class="faq-list">
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">修理費用は事前に教えてもらえますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>はい、作業の前にお見積もりをお出しし、ご了承いただいてから修理を始めます。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">修理期間はどれくらいかかりますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>修理の内容や部品の取り寄せ状況によって異なります。お見積もりの際に、おおよその期間をお伝えします。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">急な故障にも対応してもらえますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>はい、できる限り対応いたします。まずはお電話で車の状態をお知らせください。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">走行中に車が故障した場合はどうすればいいですか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>まずはハザードランプをつけて安全な場所に停車し、ご自身の安全を確保してください。そのうえで、ご加入の保険のロードサービスやJAFにご連絡いただき、当店へもお電話ください。</p></div>
              </details>
            </div>
          </section>

          <!--  料金・支払い  -->
          <section class="faq-category" id="faq-price">
            <h2 class="faq-category-title"><span class="faq-category-en en">PRICE</span>料金・支払いについて</h2>
            <div class="faq-list">
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">見積もりは無料ですか？見積もりだけでもお願いできますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>はい、お見積もりは無料です。お見積もりだけのご依頼でもお気軽にどうぞ。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">支払い方法には何がありますか？クレジットカードは使えますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>お支払いは、現金、クレジットカードの2種類から選択いただけます。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">整備内容を相談してから依頼できますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>はい、もちろんです。車の状態とご予算をうかがい、「今すぐ必要な整備」と「様子を見てもよい整備」を分けてご提案します。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">追加整備が必要になった場合、事前に連絡してもらえますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>はい、必ず事前にご連絡し、内容と費用をご説明します。ご了承いただくまで追加の作業は行いません。</p></div>
              </details>
            </div>
          </section>

          <!--  予約・入庫  -->
          <section class="faq-category" id="faq-reservation">
            <h2 class="faq-category-title"><span class="faq-category-en en">RESERVATION</span>予約・入庫について</h2>
            <div class="faq-list">
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">点検や整備に予約は必要ですか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>いいえ、予約なしでも来店していただけます。ただし、混雑時にはお待ちいただく場合があります。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">当日予約でも対応できますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>空きがあれば当日でも対応いたします。まずはお電話でお問い合わせください。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">予約の変更やキャンセルはできますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>はい、できます。ご予約日の前日までに、お電話または<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせフォーム</a>からご連絡ください。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">代車を借りることはできますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>はい、修理の間は無料代車を借りることができます。ただし、車種の選択はできません。</p></div>
              </details>
              <details class="faq-item">
                <summary class="faq-q"><span class="faq-mark">Q</span><span class="faq-q-text">車を預ける際に必要なものはありますか？</span></summary>
                <div class="faq-a"><span class="faq-mark">A</span><p>点検・整備のときは、車のカギと車検証をお持ちください。車検のときは、上記の「車検の際に必要な書類」もあわせてご用意ください。</p></div>
              </details>
            </div>
          </section>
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