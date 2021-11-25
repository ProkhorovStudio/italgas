<?php

use Bitrix\Main\Page\Asset;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

if (IS_DEV) {
    Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/vue.global.js", true);
} else {
    Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/vue.global.prod.js", true);
}
