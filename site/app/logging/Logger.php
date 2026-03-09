<?php
class Logger {
    private static string $logDir = __DIR__ . '/../../logs';

    private static function init(): void {
        if (!is_dir(self::$logDir)) mkdir(self::$logDir, 0755, true);
    }

    public static function log(string $level, string $message, array $context = []): void {
        self::init();
        $timestamp = date('Y-m-d H:i:s');
        $logFile = self::$logDir . '/' . date('Y-m-d') . '.log';
        $contextStr = !empty($context) ? ' ' . json_encode($context) : '';
        error_log("[$timestamp] $level: $message$contextStr\n", 3, $logFile);
    }

    public static function error(string $message, array $context = []): void { self::log('ERROR', $message, $context); }
    public static function warning(string $message, array $context = []): void { self::log('WARNING', $message, $context); }
    public static function info(string $message, array $context = []): void { self::log('INFO', $message, $context); }
    public static function exceptionToLog(\Throwable $e): void {
        self::error('Exception: ' . $e->getMessage(), ['file' => $e->getFile(), 'line' => $e->getLine()]);
    }
}
