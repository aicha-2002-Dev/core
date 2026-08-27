<?php

class SessionManager
{
    private static ?SessionManager $instance = null;

    private function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function getInstance(): SessionManager
    {
        if (self::$instance === null) {
            self::$instance = new SessionManager();
        }
        return self::$instance;
    }

    public static function getData(string $key): mixed
    {
        self::getInstance();
        return $_SESSION[$key] ?? null;
    }

    public static function saveData(string $key, mixed $value): void
    {
        self::getInstance();
        $_SESSION[$key] = $value;
    }

    public static function hasKey(string $key): bool
    {
        self::getInstance();
        return isset($_SESSION[$key]);
    }

    public static function removeData(string $key): void
    {
        self::getInstance();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    public static function currentUser(): string
    {
        self::getInstance();
        return $_SESSION["userConnected"]["nom"];
    }

    public static function isConnected(): bool
    {
        self::getInstance();
        return isset($_SESSION["userConnected"]);
    }

    public static function vider(): void
    {
        self::getInstance();
        $_SESSION = [];
    }
}