<?php

//<title>をWordPressに出力させる
add_theme_support('title-tag');

//タイトルの区切り文字を『｜』にする
add_filter('document_title_separator' , function () {
  return '｜';
});

//タイトルの中身を『ページ名｜ゴッツモータース　〜キャッチコピ〜』の形にする
add_filter('document_title_parts' , function ($title) {
  //管理画面『設定→一般』のサイトのタイトルとキャッチフレーズを使う
  $site = get_bloginfo('name') . ' ～' . get_bloginfo('description') . '～';

  if (is_front_page()) {
    //トップページはサイト名だけ
    $title['title'] = $site;
  } else {
    //他のページは「ページ名｜サイト名」
    $title['site'] = $site;
  }
  unset($title['tagline']); //キャッチフレーズは上で入れたので消す
  return $title;
});

//CSSとJSの読み込み
add_action('wp_enqueue_scripts' , function () {
  wp_enqueue_style('garage-fonts' , 'https://fonts.googleapis.com/css2?family=Archivo:wght@600;800&family=Noto+Sans+JP:wght@400;500;700&display=swap' , array() , null);
  wp_enqueue_style('garage-fontawesome' , 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css');
  wp_enqueue_style('garage-style' , get_template_directory_uri() . '/css/style.css' , array('garage-fonts' , 'garage-fontawesome') , filemtime(get_template_directory() . '/css/style.css'));
  wp_enqueue_script('garage-main' , get_template_directory_uri() . '/js/main.js' , array() , null , array('strategy' => 'defer'));
});

//Contact Form 7 が <p> と <br> を自動で足さないようにする
add_filter('wpcf7_autop_or_not', '__return_false');