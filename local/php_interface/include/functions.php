<?php

use Bitrix\Main\Diag\Debug;

// Сервисные функции
/**
 * Выводит дамп с данными на экран
 */
if (!function_exists('dd')) {
    function dd($data, $die = false, $all = false)
    {
        global $USER;
        if ($USER->isAdmin() || $all) {
            $debug = debug_backtrace();
            echo "<p><b>file:</b> " . $debug[0]['file'] . "\r\n</p>";
            echo "<p><b>line:</b> " . $debug[0]['line'] . "\r\n</p>";
            echo "<p><b>data:</b>\r\n</p>";
            Debug::dump($data);
        }
        if ($die) die;
    }
}
/**
 * Выводит дамп с данными в лог
 */
if (!function_exists('dd_log')) {
    function dd_log($data)
    {
        if (!defined('LOG_FILENAME')) define("LOG_FILENAME", __DIR__ . "/../../../logs/dd.log");
        AddMessage2Log($data);
    }
}
