<?php
/**
 * PDF変換設定ファイル
 */

return [
    // パスワード付きPDFの設定
    'password_pdfs' => [
        // ファイル名 => パスワード
        '生産台数 6月月度dmc.pdf' => 'dmc',  // 実際のパスワードは 'dmc'
        // 他のパスワード付きPDFもここに追加
        // 'sample_protected.pdf' => 'mypassword',
    ],
    
    // デフォルトパスワード（試行用）
    'default_passwords' => [
        'password',
        '123456',
        '12345678',
        'admin',
        'user',
        'password123',
        '0000',
        '1234',
        '1111',
        '2023',
        '2024',
        '2025',
        'pdf',
        'document',
        'file',
        // 日本語関連のパスワード
        'nihon',
        'japan',
        'company',
        'seisan',   // 生産
        'dmc',      // ファイル名の一部
        '6月',      // 月度
        'rokutsu',  // 6月の読み
        '',         // 空パスワード
    ],
    
    // PDF処理オプション
    'options' => [
        'try_default_passwords' => true,  // デフォルトパスワードを試行するか
        'skip_encrypted_on_failure' => false,  // パスワード失敗時にスキップするか
    ]
];
