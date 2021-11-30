<?php

// ID инфоблока календарь занятий
define('IB_CALENDAR_ID', 12);

// ID инфоблока преподавателей
define('IB_TEACHERS_ID', 13);

// ID инфоблока курсов
define('IB_COURSES_ID', 14);

// IS_DEV - площадка для разработки или тестирования
// HTTP_PROTOCOL и HTTP_HOST используются в классе SeoTools для редиректов
if (preg_match('~^(www\.|WWW\.)?italgas\.ru$~', $_SERVER['SERVER_NAME'])) {
    define('IS_DEV', false);
    define("HTTP_PROTOCOL", 'https');
    define("HTTP_HOST", 'italgas.ru');
} elseif (preg_match('~^(www\.|WWW\.)?release\.italgas\.ru$~', $_SERVER['SERVER_NAME'])) {
    define('IS_DEV', true);
    define("HTTP_PROTOCOL", 'https');
    define("HTTP_HOST", 'release.italgas.ru');
} else {
    define('IS_DEV', true);
    define("HTTP_PROTOCOL", 'http');
    define("HTTP_HOST", $_SERVER['SERVER_NAME']);
}