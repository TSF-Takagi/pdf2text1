<?php

namespace Pdf2Text;

use Smalot\PdfParser\Parser as SmalotParser;
use Exception;

class PdfConverter
{
    private Logger $logger;
    private array $config;
    
    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
        
        // 設定ファイルの読み込み
        $configPath = __DIR__ . '/../config/pdf_config.php';
        if (file_exists($configPath)) {
            $this->config = require $configPath;
        } else {
            $this->config = [
                'password_pdfs' => [],
                'default_passwords' => ['password', '123456'],
                'options' => ['try_default_passwords' => true]
            ];
        }
    }
    
    /**
     * 複数のライブラリを使用してPDFをテキストに変換
     */
    public function convertWithAllLibraries(string $pdfPath, string $outputDir, string $fileName): void
    {
        $this->logger->info("Starting conversion for: $fileName");
        
        // 1. smalot/pdfparser を使用
        $this->convertWithSmalotParser($pdfPath, $outputDir, $fileName);
        
        // 2. poppler-utils (pdftotext) を使用
        $this->convertWithPopplerUtils($pdfPath, $outputDir, $fileName);
        
        // 3. Imagemagick を使用 (PDFを画像に変換後OCR風の処理)
        $this->convertWithImageMagick($pdfPath, $outputDir, $fileName);
        
        $this->logger->info("Completed conversion for: $fileName");
    }
    
    /**
     * PDFファイルのパスワードを取得
     */
    private function getPasswordForPdf(string $fileName): ?string
    {
        // 設定ファイルから直接指定されたパスワードを取得
        if (isset($this->config['password_pdfs'][$fileName])) {
            return $this->config['password_pdfs'][$fileName];
        }
        
        return null;
    }
    
    /**
     * デフォルトパスワードリストを取得
     */
    private function getDefaultPasswords(): array
    {
        return $this->config['default_passwords'] ?? [];
    }
    
    /**
     * smalot/pdfparser ライブラリを使用
     */
    private function convertWithSmalotParser(string $pdfPath, string $outputDir, string $fileName): void
    {
        try {
            $this->logger->info("Converting with smalot/pdfparser: $fileName");
            
            $parser = new SmalotParser();
            $pdf = $parser->parseFile($pdfPath);
            $text = $pdf->getText();
            
            $outputFile = $outputDir . '/' . $fileName . '_smalot.txt';
            file_put_contents($outputFile, $text);
            
            $this->logger->info("smalot/pdfparser conversion completed: $outputFile");
            
        } catch (Exception $e) {
            $errorMessage = $e->getMessage();
            
            // パスワード保護されたPDFの場合の特別なメッセージ
            if (strpos($errorMessage, 'Secured pdf') !== false || strpos($errorMessage, 'encrypted') !== false) {
                $pdfFileName = basename($pdfPath);
                $password = $this->getPasswordForPdf($pdfFileName);
                
                if ($password) {
                    $errorMessage .= " (Note: smalot/pdfparser does not support encrypted PDFs even with password)";
                } else {
                    $errorMessage .= " (Note: This PDF appears to be password-protected. Please add the password to config/pdf_config.php)";
                }
            }
            
            $this->logger->error("smalot/pdfparser failed for $fileName: " . $errorMessage);
            
            // エラー情報を出力ファイルに記録
            $errorFile = $outputDir . '/' . $fileName . '_smalot_error.txt';
            file_put_contents($errorFile, "Error: " . $errorMessage);
        }
    }
    
    /**
     * poppler-utils (pdftotext) を使用
     */
    private function convertWithPopplerUtils(string $pdfPath, string $outputDir, string $fileName): void
    {
        try {
            $this->logger->info("Converting with poppler-utils: $fileName");
            
            $outputFile = $outputDir . '/' . $fileName . '_poppler.txt';
            $pdfFileName = basename($pdfPath);
            
            // パスワードを取得
            $password = $this->getPasswordForPdf($pdfFileName);
            $passwordOption = '';
            
            if ($password) {
                $passwordOption = ' -upw ' . escapeshellarg($password);
                $this->logger->info("Using configured password for: $fileName");
            }
            
            $command = "pdftotext" . $passwordOption . " " . escapeshellarg($pdfPath) . " " . escapeshellarg($outputFile) . " 2>&1";
            
            $output = [];
            $returnVar = 0;
            exec($command, $output, $returnVar);
            
            if ($returnVar === 0 && file_exists($outputFile)) {
                $this->logger->info("poppler-utils conversion completed: $outputFile");
                return;
            }
            
            // パスワードが失敗した場合、デフォルトパスワードを試行
            if ($this->config['options']['try_default_passwords']) {
                $this->logger->info("Trying default passwords for: $fileName");
                
                foreach ($this->getDefaultPasswords() as $defaultPassword) {
                    $this->logger->info("Trying password: '$defaultPassword' for poppler-utils: $fileName");
                    $passwordOption = $defaultPassword ? ' -upw ' . escapeshellarg($defaultPassword) : '';
                    $command = "pdftotext" . $passwordOption . " " . escapeshellarg($pdfPath) . " " . escapeshellarg($outputFile) . " 2>&1";
                    
                    $output = [];
                    $returnVar = 0;
                    exec($command, $output, $returnVar);
                    
                    if ($returnVar === 0 && file_exists($outputFile)) {
                        $this->logger->info("poppler-utils conversion completed with password '$defaultPassword': $outputFile");
                        return;
                    } else {
                        $this->logger->info("Password '$defaultPassword' failed for poppler-utils: " . implode(" ", $output));
                    }
                }
            }
            
            throw new Exception("pdftotext command failed. Output: " . implode("\n", $output));
            
        } catch (Exception $e) {
            $this->logger->error("poppler-utils failed for $fileName: " . $e->getMessage());
            
            // エラー情報を出力ファイルに記録
            $errorFile = $outputDir . '/' . $fileName . '_poppler_error.txt';
            file_put_contents($errorFile, "Error: " . $e->getMessage());
        }
    }
    
    /**
     * ImageMagick を使用してPDFを画像に変換し、基本的なテキスト抽出情報を生成
     */
    private function convertWithImageMagick(string $pdfPath, string $outputDir, string $fileName): void
    {
        try {
            $this->logger->info("Converting with ImageMagick: $fileName");
            
            // PDFを画像に変換
            $imageDir = $outputDir . '/' . $fileName . '_images';
            if (!is_dir($imageDir)) {
                mkdir($imageDir, 0755, true);
            }
            
            $pdfFileName = basename($pdfPath);
            $password = $this->getPasswordForPdf($pdfFileName);
            $passwordOption = '';
            
            if ($password) {
                // ImageMagickでのパスワード指定
                $passwordOption = " -authenticate " . escapeshellarg($password);
                $this->logger->info("Using configured password for ImageMagick: $fileName");
            }
            
            $command = "convert -density 150" . $passwordOption . " " . escapeshellarg($pdfPath) . " " . escapeshellarg($imageDir . '/page_%03d.png') . " 2>&1";
            
            $output = [];
            $returnVar = 0;
            exec($command, $output, $returnVar);
            
            if ($returnVar === 0) {
                // 変換された画像の情報をテキストファイルに記録
                $images = glob($imageDir . '/*.png');
                $infoFile = $outputDir . '/' . $fileName . '_imagemagick.txt';
                
                $info = "ImageMagick Conversion Results\n";
                $info .= "PDF: $pdfPath\n";
                $info .= "Total pages converted: " . count($images) . "\n";
                $info .= "Image files:\n";
                
                foreach ($images as $image) {
                    $info .= "- " . basename($image) . "\n";
                }
                
                file_put_contents($infoFile, $info);
                $this->logger->info("ImageMagick conversion completed: $infoFile");
                return;
            }
            
            // パスワードが失敗した場合、デフォルトパスワードを試行
            if ($this->config['options']['try_default_passwords']) {
                $this->logger->info("Trying default passwords for ImageMagick: $fileName");
                
                foreach ($this->getDefaultPasswords() as $defaultPassword) {
                    $this->logger->info("Trying password: '$defaultPassword' for ImageMagick: $fileName");
                    $passwordOption = $defaultPassword ? " -authenticate " . escapeshellarg($defaultPassword) : "";
                    $command = "convert -density 150" . $passwordOption . " " . escapeshellarg($pdfPath) . " " . escapeshellarg($imageDir . '/page_%03d.png') . " 2>&1";
                    
                    $output = [];
                    $returnVar = 0;
                    exec($command, $output, $returnVar);
                    
                    if ($returnVar === 0) {
                        $images = glob($imageDir . '/*.png');
                        $infoFile = $outputDir . '/' . $fileName . '_imagemagick.txt';
                        
                        $info = "ImageMagick Conversion Results (with password)\n";
                        $info .= "PDF: $pdfPath\n";
                        $info .= "Total pages converted: " . count($images) . "\n";
                        $info .= "Image files:\n";
                        
                        foreach ($images as $image) {
                            $info .= "- " . basename($image) . "\n";
                        }
                        
                        file_put_contents($infoFile, $info);
                        $this->logger->info("ImageMagick conversion completed with password '$defaultPassword': $infoFile");
                        return;
                    } else {
                        $this->logger->info("Password '$defaultPassword' failed for ImageMagick: " . implode(" ", $output));
                    }
                }
            }
            
            throw new Exception("ImageMagick convert command failed. Output: " . implode("\n", $output));
            
        } catch (Exception $e) {
            $this->logger->error("ImageMagick failed for $fileName: " . $e->getMessage());
            
            // エラー情報を出力ファイルに記録
            $errorFile = $outputDir . '/' . $fileName . '_imagemagick_error.txt';
            file_put_contents($errorFile, "Error: " . $e->getMessage());
        }
    }
}
