<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Pdf2Text\PdfConverter;
use Pdf2Text\Logger;

try {
    // ログシステムの初期化
    $logger = new Logger();
    $logger->info('PDF to Text conversion started');

    // PDF変換システムの初期化
    $converter = new PdfConverter($logger);
    
    // inputフォルダからPDFファイルを取得
    $inputDir = __DIR__ . '/../input';
    $outputDir = __DIR__ . '/../output';
    
    if (!is_dir($inputDir)) {
        $logger->error("Input directory not found: $inputDir");
        exit(1);
    }
    
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0755, true);
    }
    
    $pdfFiles = glob($inputDir . '/*.pdf');
    
    if (empty($pdfFiles)) {
        $logger->warning('No PDF files found in input directory');
        echo "No PDF files found in input directory.\n";
        exit(0);
    }
    
    $logger->info('Found ' . count($pdfFiles) . ' PDF files to process');
    
    // 各PDFファイルを処理
    foreach ($pdfFiles as $pdfFile) {
        $fileName = basename($pdfFile, '.pdf');
        $logger->info("Processing file: $fileName.pdf");
        
        // 複数のライブラリでテスト
        $converter->convertWithAllLibraries($pdfFile, $outputDir, $fileName);
    }
    
    $logger->info('PDF to Text conversion completed');
    echo "Conversion completed. Check the output folder for results.\n";
    
} catch (Exception $e) {
    $logger->error('Error during conversion: ' . $e->getMessage());
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
