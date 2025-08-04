#!/usr/bin/env python3
"""
Sample PDF creation script for testing PDF to text conversion
"""

from reportlab.pdfgen import canvas
from reportlab.lib.pagesizes import letter
from reportlab.lib import colors
import sys
import os

def create_sample_pdf(filename):
    """Create an invoice-style PDF file for testing table extraction"""
    c = canvas.Canvas(filename, pagesize=letter)
    width, height = letter
    
    # タイトル
    c.setFont('Helvetica-Bold', 20)
    c.drawString(100, height - 80, '請求書 / INVOICE')
    
    # 基本情報
    c.setFont('Helvetica', 12)
    c.drawString(100, height - 120, '請求書番号: INV-2025-001')
    c.drawString(100, height - 140, '発行日: 2025年8月4日')
    c.drawString(100, height - 160, '支払期限: 2025年8月31日')
    
    # 請求先・差出人情報
    c.setFont('Helvetica-Bold', 12)
    c.drawString(100, height - 200, '請求先: 株式会社テストカンパニー')
    c.drawString(350, height - 200, '差出人: PDF変換テスト株式会社')
    
    # 請求明細表のタイトル
    c.setFont('Helvetica-Bold', 14)
    c.drawString(100, height - 250, '請求明細')
    
    # 表の枠線とヘッダー
    table_start_y = height - 280
    row_height = 25
    col_widths = [50, 200, 60, 80, 100]  # No, 商品名, 数量, 単価, 金額
    
    # ヘッダー行の背景
    c.setFillGray(0.8)
    c.rect(100, table_start_y - row_height, sum(col_widths), row_height, fill=1, stroke=1)
    
    # ヘッダーテキスト
    c.setFillGray(0)
    c.setFont('Helvetica-Bold', 11)
    headers = ['No.', '商品名', '数量', '単価', '金額']
    x_pos = 100
    for i, header in enumerate(headers):
        c.drawString(x_pos + 5, table_start_y - 15, header)
        x_pos += col_widths[i]
    
    # データ行
    items = [
        ['1', 'PDFパーサーライブラリ開発', '1', '500,000円', '500,000円'],
        ['2', 'テキスト抽出機能実装', '1', '300,000円', '300,000円'],
        ['3', 'ImageMagick連携設定', '1', '150,000円', '150,000円'],
        ['4', 'Docker環境構築', '1', '100,000円', '100,000円'],
        ['5', 'ログシステム構築', '1', '80,000円', '80,000円']
    ]
    
    c.setFont('Helvetica', 10)
    current_y = table_start_y - row_height
    
    for item in items:
        current_y -= row_height
        # 行の枠線
        c.rect(100, current_y, sum(col_widths), row_height, fill=0, stroke=1)
        
        x_pos = 100
        for i, value in enumerate(item):
            # 金額は右寄せ、その他は左寄せ
            if i >= 3:  # 単価と金額
                text_width = c.stringWidth(value, 'Helvetica', 10)
                c.drawString(x_pos + col_widths[i] - text_width - 5, current_y + 8, value)
            else:
                c.drawString(x_pos + 5, current_y + 8, value)
            x_pos += col_widths[i]
    
    # 小計・税・合計
    current_y -= row_height + 10
    c.setFont('Helvetica-Bold', 12)
    c.drawString(350, current_y, '小計: 1,130,000円')
    current_y -= 20
    c.drawString(350, current_y, '消費税(10%): 113,000円')
    current_y -= 20
    c.setFillGray(0.9)
    c.rect(340, current_y - 5, 150, 20, fill=1, stroke=1)
    c.setFillGray(0)
    c.drawString(350, current_y, '合計: 1,243,000円')
    
    # 支払い条件
    current_y -= 50
    c.setFont('Helvetica', 11)
    c.drawString(100, current_y, '支払い条件: 請求書発行日より30日以内')
    current_y -= 20
    c.drawString(100, current_y, '振込先: みずほ銀行 新宿支店 普通預金 1234567')
    
    # 備考
    current_y -= 40
    c.setFont('Helvetica-Bold', 12)
    c.drawString(100, current_y, '備考:')
    current_y -= 20
    c.setFont('Helvetica', 10)
    notes = [
        '・本請求書はPDF to Text変換テスト用のサンプルです',
        '・表形式データの抽出精度を検証するために作成されました',
        '・各ライブラリの表認識能力をテストします'
    ]
    for note in notes:
        c.drawString(100, current_y, note)
        current_y -= 15
    
    c.save()
    print(f'Invoice PDF created successfully: {filename}')

if __name__ == '__main__':
    if len(sys.argv) > 1:
        filename = sys.argv[1]
    else:
        filename = 'input/sample.pdf'
    
    # 出力ディレクトリを作成
    os.makedirs(os.path.dirname(filename), exist_ok=True)
    
    create_sample_pdf(filename)
