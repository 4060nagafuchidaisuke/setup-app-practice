# profile-app-practice

## 概要
COACHTECH 教材 Tutorial 9-1「Laravel基礎ハンズオン」で作成した成果物です。
- ブラウザーに山田太郎さんのプロフィール（名前、年齢、趣味）を表示させる。
![alt text](image.png)

## 使用技術
- PHP 8.x
- Laravel 10.x
- Blade テンプレート

## 学んだこと
- ブラウザに表示させるものをイメージし、ルーティング→コントローラー→ビューと実装した
- 今回のコントローラーで最初は一つ一つプロパティに情報を入れていた（$nmae,$age,$hobby）。が、回答は$dateにリストを入れていて、「なるほど！」と理解できた。
- 最初、記述が終わって実行させると「Target class [APP\Http\Controllers\ProfileController] does not exist.」とそんなクラスは見つからないというエラーとなった。良く見ると「APP」と大文字になっていた。お大文字では動かないということが分かった。
- view()メソッドはview('Blade名', '配列');ということが理解できた。

## 動作確認
- ブラウザでLocalhost:profileにアクセスし、動作確認を行った。
