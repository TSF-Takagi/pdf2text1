#!/bin/bash

# サンプルPDFファイルを作成するスクリプト

echo "Creating sample PDF files for testing..."

# シンプルなテストPDFを作成
echo "Hello World! This is a test PDF document.
This PDF contains multiple lines of text.
It can be used to test PDF parsing libraries.

Features to test:
- Simple text extraction
- Multi-line content
- Special characters: àáâãäåæçèéêë
- Numbers: 1234567890
- Symbols: !@#$%^&*()_+-=[]{}|;:,.<>?

End of test document." > /tmp/sample_text.txt

# テキストファイルをPDFに変換（LinuxのみでPythonが利用可能な場合）
python3 -c "
from reportlab.pdfgen import canvas
from reportlab.lib.pagesizes import letter
import sys
import os

def create_pdf(filename):
    c = canvas.Canvas(filename, pagesize=letter)
    width, height = letter
    
    # タイトル
    c.setFont('Helvetica-Bold', 16)
    c.drawString(100, height - 100, 'PDF to Text Conversion Test Document')
    
    # 本文
    c.setFont('Helvetica', 12)
    y_position = height - 150
    
    lines = [
        'Hello World! This is a test PDF document.',
        'This PDF contains multiple lines of text.',
        'It can be used to test PDF parsing libraries.',
        '',
        'Features to test:',
        '• Simple text extraction',
        '• Multi-line content',
        '• Special characters: àáâãäåæçèéêë',
        '• Numbers: 1234567890',
        '• Symbols: !@#\$%^&*()_+-=[]{}|;:,.<>?',
        '',
        'This document helps verify that PDF parsing',
        'libraries can correctly extract text content.',
        '',
        'End of test document.'
    ]
    
    for line in lines:
        c.drawString(100, y_position, line)
        y_position -= 20
        if y_position < 100:  # 新しいページ
            c.showPage()
            c.setFont('Helvetica', 12)
            y_position = height - 100
    
    c.save()

if __name__ == '__main__':
    filename = sys.argv[1] if len(sys.argv) > 1 else 'sample.pdf'
    create_pdf(filename)
    print(f'PDF created: {filename}')
"

echo "Sample PDF creation script ready."
echo "To create a sample PDF, run this script inside the Docker container:"
echo "docker-compose exec pdf2text python3 create_sample_pdf.py input/sample.pdf"
