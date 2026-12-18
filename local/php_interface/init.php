<?php

// includes area
$files = [
    'constants.php', // константы
    'functions.php', // функции
    // 'events.php', // события
    // 'seo.php', // ниструменты SEO
];
$incDir = __DIR__ . '/include/';
foreach ($files as $file) {
    if (file_exists($incDir . $file)) require_once($incDir . $file);
}

//Регистрация JS плагинов
require_once $_SERVER['DOCUMENT_ROOT'] .'/local/php_interface/extension/regext.php';

class NetiHelper {
    /**
     * Формирует древовидное меню из $arResult компонента меню
     *
     * @param $input
     * @param int $start
     * @param int $level
     * @return array
     */
    public static function getChilds($input, &$start = 0, $level = 0){
        $childs = array();

        if(!$level){
            $lastDepthLevel = 1;
            if(is_array($input)){
                foreach($input as $i => $arItem){
                    if($arItem["DEPTH_LEVEL"] > $lastDepthLevel){
                        if($i > 0){
                            $input[$i - 1]["IS_PARENT"] = 1;
                        }
                    }
                    $lastDepthLevel = $arItem["DEPTH_LEVEL"];
                }
            }
        }

        for($i = $start, $count = count($input); $i < $count; ++$i){
            $item = $input[$i];
            if($level > $item['DEPTH_LEVEL'] - 1){
                break;
            }
            elseif(!empty($item['IS_PARENT'])){
                ++$i;
                $item['CHILD'] = self::getChilds($input, $i, $level + 1);
                --$i;
            }
            $childs[] = $item;
        }

        $start = $i;

        return $childs;
    }
}


AddEventHandler('main', 'OnEpilog', '_Check404Error', 1);
function _Check404Error(){
    if(defined('ERROR_404') && ERROR_404=='Y' || CHTTP::GetLastStatus() == "404 Not Found"){
        GLOBAL $APPLICATION;
        $APPLICATION->RestartBuffer();
        require $_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/header.php';
        require $_SERVER['DOCUMENT_ROOT'].'/404.php';
        require $_SERVER['DOCUMENT_ROOT'].SITE_TEMPLATE_PATH.'/footer.php';
    }
}