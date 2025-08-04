# PDF to Text Converter (pdf2text1)

PHPでPDFファイルをテキストに変換するライブラリを検証するプロジェクトです。Docker環境で複数のPDFライブラリを使用してテストを行います。

## 特徴

- **PHP 8.1** ベース
- **Docker** 環境での実行
- **複数ライブラリ** での変換テスト
  - smalot/pdfparser (Pure PHP)
  - poppler-utils (pdftotext)
  - ImageMagick (画像変換)
- **バッチ処理** 対応
- **詳細ログ** 出力

## プロジェクト構造

```
pdf2text1/
├── src/
│   ├── main.php          # メインスクリプト
│   ├── Logger.php        # ログクラス
│   └── PdfConverter.php  # PDF変換クラス
├── input/                # 入力PDFファイル
├── output/               # 変換結果
├── logs/                 # ログファイル
├── Dockerfile
├── docker-compose.yml
├── composer.json
└── README.md
```

## セットアップ

### 1. 依存関係のインストール

```bash
composer install
```

### 2. Dockerコンテナの構築・起動

```bash
docker-compose up -d --build
```

### 3. PDFファイルの配置

変換したいPDFファイルを `input/` フォルダに配置してください。

### 4. 変換の実行

```bash
# コンテナ内で実行
docker-compose exec pdf2text php src/main.php

# または、ローカルで実行（PHP 8.1が必要）
php src/main.php
```

## 使用方法

1. `input/` フォルダにPDFファイルを配置
2. 変換スクリプトを実行
3. `output/` フォルダで結果を確認
4. `logs/` フォルダでログを確認

## 出力ファイル

各PDFファイルに対して、以下のファイルが生成されます：

- `{filename}_smalot.txt` - smalot/pdfparserによる変換結果
- `{filename}_poppler.txt` - poppler-utilsによる変換結果
- `{filename}_imagemagick.txt` - ImageMagickによる変換情報
- `{filename}_images/` - PDFから変換された画像ファイル（ImageMagick使用時）

エラーが発生した場合：
- `{filename}_{library}_error.txt` - エラー情報

## 開発

### 新しいライブラリの追加

1. `composer.json` に依存関係を追加
2. `PdfConverter.php` に新しい変換メソッドを追加
3. `convertWithAllLibraries()` メソッドから呼び出し

### ログレベルの変更

`src/Logger.php` でログレベルを調整できます。

## 動作確認

### テスト用PDFファイルの作成

```bash
# シンプルなテスト用PDFを作成（コンテナ内で実行）
echo "This is a test PDF content" | ps2pdf - input/test.pdf
```

### ライブラリのテスト

各ライブラリが正常に動作することを確認：

```bash
# コンテナ内でのテスト
docker-compose exec pdf2text php -m | grep -E "(imagick|fileinfo)"
docker-compose exec pdf2text pdftotext -v
docker-compose exec pdf2text convert --version
```

## トラブルシューティング

### よくある問題

1. **権限エラー**: ディレクトリの権限を確認してください
2. **メモリエラー**: 大きなPDFファイルの場合、PHPメモリ制限を増やしてください
3. **ライブラリエラー**: Dockerコンテナを再構築してください

### デバッグ

詳細なログは `logs/pdf2text.log` で確認できます。

## ライセンス

このプロジェクトはMITライセンスの下で公開されています。
