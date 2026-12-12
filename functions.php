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