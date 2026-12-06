'use strict';

// ==============================
// ハンバーガーメニュー（タブレット・スマホ）
// ==============================
const menuToggle = document.querySelector('.menu-toggle');
const globalNav = document.getElementById('global-nav');

const setMenu = (open) => {
  menuToggle.setAttribute('aria-expanded', String(open));
  menuToggle.setAttribute('aria-label', open ? 'メニューを閉じる' : 'メニューを開く');
  globalNav.classList.toggle('is-open', open);
  // 開いている間は後ろの画面をスクロールさせない
  document.body.classList.toggle('is-menu-open', open);
};

if (menuToggle && globalNav) {
  menuToggle.addEventListener('click', () => {
    setMenu(menuToggle.getAttribute('aria-expanded') !== 'true');
  });

  // メニューの中のリンクを押したら閉じる
  globalNav.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setMenu(false));
  });

  // Escキーで閉じて、ボタンに戻る
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && globalNav.classList.contains('is-open')) {
      setMenu(false);
      menuToggle.focus();
    }
  });

  // PCの幅に広げたら閉じる（ナビの切り替えと同じ1280px）
  window.matchMedia('(min-width: 1280px)').addEventListener('change', (e) => {
    if (e.matches) setMenu(false);
  });
}

// ==============================
// スクロールしたらヘッダーを縮める（PC）
// ==============================
const header = document.querySelector('.l-header');

if (header) {
  const onScroll = () => {
    header.classList.toggle('is-scrolled', window.scrollY > 40);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

// ==============================
// メイン画像のスライド（5秒ごとにフェードで切り替え）
// ==============================
const slides = document.querySelectorAll('.hero-slide');
const dots = document.querySelectorAll('.hero-dot');
const pauseBtn = document.querySelector('.hero-pause');

if (slides.length > 1) {
  let current = 0;
  let timer = null;
  // 「視差効果を減らす」設定の人には、最初は止めた状態にする（再生ボタンで動かせる）
  let isPlaying = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const showSlide = (index) => {
    slides[current].classList.remove('is-active');
    dots[current]?.classList.remove('is-active');
    dots[current]?.removeAttribute('aria-current');

    current = (index + slides.length) % slides.length;

    slides[current].classList.add('is-active');
    dots[current]?.classList.add('is-active');
    dots[current]?.setAttribute('aria-current', 'true');
  };

  // 再生中ならタイマーを動かし、止めているならタイマーを止める
  const updateTimer = () => {
    clearInterval(timer);
    if (isPlaying) {
      timer = setInterval(() => showSlide(current + 1), 5000);
    }
  };

  // ボタンの見た目と読み上げを、今の状態に合わせる
  // 再生中は「一時停止」、止めているときは「再生」を表示する（押したら何が起きるかを示す）
  const updatePauseBtn = () => {
    if (!pauseBtn) return;
    pauseBtn.setAttribute('aria-label', isPlaying ? 'スライドを一時停止' : 'スライドを再生');
    const icon = pauseBtn.querySelector('i');
    icon.classList.toggle('fa-pause', isPlaying);
    icon.classList.toggle('fa-play', !isPlaying);
  };

  dots.forEach((dot, i) => {
    dot.addEventListener('click', () => {
      showSlide(i);
      updateTimer(); // 再生中なら、そこから5秒数え直す
    });
  });

  pauseBtn?.addEventListener('click', () => {
    isPlaying = !isPlaying;
    updatePauseBtn();
    updateTimer();
  });

  updatePauseBtn();
  updateTimer();
}

// ==============================
// お問い合わせフォーム：ご用件で入力欄を出し分ける
// ==============================
const typeRadios = document.querySelectorAll('input[name="type"]');
const formGroups = document.querySelectorAll('[data-form-type]');

if (typeRadios.length && formGroups.length) {
  const switchGroup = () => {
    const checked = document.querySelector('input[name="type"]:checked');
    formGroups.forEach((group) => {
      const isActive = group.dataset.formType === checked.value;
      // 見た目を隠す
      group.hidden = !isActive;
      // 隠した方の「必須」チェックを外し、送信もしないようにする
      // （fieldset に disabled を付けると、中の入力欄がまとめて無効になる）
      group.disabled = !isActive;
    });
  };

  typeRadios.forEach((radio) => radio.addEventListener('change', switchGroup));
  switchGroup();
}
