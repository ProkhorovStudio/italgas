<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

use Bitrix\Main\Page\Asset;
use Bitrix\Main\Loader;
use \Bitrix\Main\Data\Cache;

class ServCalculator extends \CBitrixComponent{

    protected function checkModules()
    {
        if (!Loader::includeModule('iblock')) {
            ShowError(Loc::getMessage('NETI_MESSAGE_SERV_CALC_NO_INCLUDE_MODULES'));
            return false;
        }

        if(empty($this->arParams['IBLOCKS'])){
            ShowError(Loc::getMessage('NETI_MESSAGE_SERV_CALC_NO_IBLOCKID'));
            return false;
        }

        return true;
    }

    public function executeComponent(){

        if($this->checkModules()){

        $cache = Cache::createInstance();

        global $USER;

        if($USER->IsAdmin() && $_GET['clear_cache'] === 'Y'){
            $cache->clean('serv_calc_main_cached');
        }

        if ($cache->initCache($this->arParams['CACHE_TIME'], "serv_calc_main_cached")) {

            $this->arResult = $cache->getVars();

        }
        elseif ($cache->startDataCache()) {

            $arSelect = Array("NAME", "CODE", "PROPERTY_PRICE", "PROPERTY_TYPE", "PROPERTY_COEFFICIENT");
            $arFilter = Array("IBLOCK_ID"=>$this->arParams['IBLOCKS'], "ACTIVE"=>"Y");
            $res = CIBlockElement::GetList(Array('SORT' => 'ASC'), $arFilter, false, false, $arSelect);

            $firstElement = true;
            $secondElement = true;

            while($arResr = $res->fetch()){

                $item = [];



                if($arResr['PROPERTY_TYPE_ENUM_ID'] == 1){
                    $item['NAME'] = $arResr['NAME'];
                    $item['CODE'] = $arResr['CODE'];
                    $item['PRICE'] = $arResr['PROPERTY_PRICE_VALUE'];
                    $item['COEFFICIENT'] = $arResr['PROPERTY_COEFFICIENT_VALUE'];
                    $item['isActive'] = $firstElement?true:false;

                    $this->arResult['ITEMS']['LIQUID'][$arResr['CODE']] = $item;
                    $firstElement = false;
                }elseif($arResr['PROPERTY_TYPE_ENUM_ID'] == 2){
                    $item['NAME'] = $arResr['NAME'];
                    $item['CODE'] = $arResr['CODE'];
                    $item['PRICE'] = $arResr['PROPERTY_PRICE_VALUE'];
                    $item['COEFFICIENT'] = $arResr['PROPERTY_COEFFICIENT_VALUE'];
                    $item['isActive'] = $secondElement?true:false;

                    $this->arResult['ITEMS']['GAS'][$arResr['CODE']] = $item;
                    $secondElement = false;
                }




            }

            $cache->endDataCache($this->arResult); // записываем в кеш
        }
            $this->includeComponentTemplate();
        }

    }

}
?>