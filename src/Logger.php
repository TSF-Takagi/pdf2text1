<?php

namespace Pdf2Text;

use Monolog\Logger as MonologLogger;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\RotatingFileHandler;
use Monolog\Formatter\LineFormatter;

class Logger
{
    private MonologLogger $logger;
    
    public function __construct()
    {
        $this->logger = new MonologLogger('pdf2text');
        
        // コンソール出力ハンドラー
        $consoleHandler = new StreamHandler('php://stdout', MonologLogger::INFO);
        $consoleHandler->setFormatter(new LineFormatter("[%datetime%] %level_name%: %message%\n"));
        $this->logger->pushHandler($consoleHandler);
        
        // ファイル出力ハンドラー（日次ローテーション）
        $logDir = __DIR__ . '/../logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        $fileHandler = new RotatingFileHandler($logDir . '/pdf2text.log', 7, MonologLogger::DEBUG);
        $fileHandler->setFormatter(new LineFormatter("[%datetime%] %level_name%: %message% %context%\n"));
        $this->logger->pushHandler($fileHandler);
    }
    
    public function info(string $message, array $context = []): void
    {
        $this->logger->info($message, $context);
    }
    
    public function warning(string $message, array $context = []): void
    {
        $this->logger->warning($message, $context);
    }
    
    public function error(string $message, array $context = []): void
    {
        $this->logger->error($message, $context);
    }
    
    public function debug(string $message, array $context = []): void
    {
        $this->logger->debug($message, $context);
    }
}
