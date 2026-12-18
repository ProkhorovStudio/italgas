<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

use \Bitrix\Main\Data\Cache;
use Bitrix\Main\Loader;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Engine\ActionFilter;

class MapServices extends \CBitrixComponent implements Controllerable
{
    
    protected function checkModules()
    {
        if (!Loader::includeModule('iblock')) {
            ShowError(Loc::getMessage('NETI_MESSAGE_ATLANT_FORM_COMPONENT_NO_INCLUDE_MODULES'));
            return false;
        }
        return true;
    }

    public function executeComponent()
    {

        $this->checkModules();


        $cache = Cache::createInstance();

        if(isset($_GET['clear_cache']) && $_GET['clear_cache'] == 'Y'){
            $cache->clean('map_main_cached');
        }

        if ($cache->initCache(3600, 'map_main_cached')) {

            $this->arResult = $cache->getVars();

        }
        elseif ($cache->startDataCache()) {


            $arSelect = Array("*", "UF_*", "PROPERTY_REGIONS.NAME");
            $arFilter = Array("IBLOCK_ID"=>$this->arParams['IBLOCK_ID'], "ACTIVE"=>"Y");

            if(!empty($this->arParams["OFFICE_TYPE"])){
                //$arFilter["PROPERTY_TYPE"] = $this->arParams["OFFICE_TYPE"];
            }

            //$res = CIBlockElement::GetList(Array(), $arFilter, false, false, $arSelect);
            $res = CIBlockElement::GetList(
                Array("PROPERTY_REGIONS.SORT"=>"ASC",
                    "PROPERTY_REGIONS.NAME"=>"asc",
                    "PROPERTY_REGIONS.LEFT_MARGIN"=>"asc"),
                $arFilter, false, false, $arSelect);
            $regions = [];
            $regionSelect = array();
            $i = 0;
            while($ob = $res->GetNextElement())
            {

                $fields = $ob->GetFields();
                $pops = $ob->GetProperties();

                $this->arResult['ITEMS'][$i] = $fields;
                $this->arResult['ITEMS'][$i]['PROPERTIES'] = $pops;

                if(!empty($fields["PROPERTY_REGIONS_NAME"])) {
                    $regions[$pops["REGIONS"]["VALUE"]] = $fields["PROPERTY_REGIONS_NAME"];
                    if ( isset($regionSelect[ $pops["REGIONS"]["VALUE"] ]) )
                        array_push(
                            $regionSelect[ $pops["REGIONS"]["VALUE"] ]['OFFICE_TYPE'],
                            $pops['TYPE']['VALUE_ENUM_ID']
                        );
                        else $regionSelect[ $pops["REGIONS"]["VALUE"] ] = array(
                            'NAME' => $fields["PROPERTY_REGIONS_NAME"],
                            'OFFICE_TYPE' =>(is_array($pops['TYPE']['VALUE_ENUM_ID']) ? $pops['TYPE']['VALUE_ENUM_ID'] : array( $pops['TYPE']['VALUE_ENUM_ID'] )),
                        );
                }

                ++$i;
            }
            foreach ($regionSelect as $key => &$value) {
                $newOffice = array();
                foreach ($value['OFFICE_TYPE'] as $key1 => $office) {
                    if (!is_array($office)) {
                        $newOffice[] = $office;
                    } else {
                        foreach ($office as $key2 => $val) {
                            $newOffice[] = $val;
                        }
                    }
                }
                $newOffice = array_unique($newOffice);
                $value['OFFICE_TYPE'] = $newOffice;
            }

            $this->arResult['TYPE_POINT_LIST'] = $this->getTypeListPoint();
            $this->arResult['REGIONS'] = $regions;
            $this->arResult['REGIONS_SELECT'] = array_map(function ($item) {
                $item['OFFICE_TYPE'] = array_unique($item['OFFICE_TYPE']);
                return $item;
            }, $regionSelect);

            $cache->endDataCache($this->arResult); // записываем в кеш

        }

        $this->includeComponentTemplate();
    }


    function getTypeListPoint(){
        $property_enums = CIBlockPropertyEnum::GetList(["SORT"=>"ASC"], ["IBLOCK_ID"=>$this->arParams['IBLOCK_ID'], "CODE"=>"TYPE"]);
        $values = [];
        while($enum_fields = $property_enums->GetNext())
        {
            $values[$enum_fields["ID"]] = $enum_fields["VALUE"];
        }
        return $values;
    }


    public function configureActions()
    {
        return [
            'sendForm' => [
                '-prefilters' => [
                    ActionFilter\Authentication::class
                ],
            ],
        ];
    }


    public function sendFormAction($post)
    {
        $this->arParams = $post['arParams'];

        if(!empty($post['region'])  || !empty($post['typePoint'])){

            return $this->getSearchElement(['REGION'=> $post['region'], 'TYPE_VAL' => $post['typePoint']]);

        }else{

            $post['BAG'] = 'Y';

        }

    }


    public function getSearchElement($values)
    {
        $this->checkModules();


        $arSelect = ["*", "UF_*"];
        $arFilter = ["IBLOCK_ID"=>$this->arParams['IBLOCK_ID'], "ACTIVE"=>"Y"];

        if(!empty($values['REGION'])){
            $arFilter['PROPERTY_REGIONS'] = $values['REGION'];
        }

        if(!empty($values['TYPE_VAL'])){
            foreach ($values['TYPE_VAL'] as $typeVal){
                if($typeVal !== 'undefined' && $typeVal > 0){
                    $arFilter['PROPERTY_TYPE'][] = $typeVal;
                }
            }
        }

        $res = CIBlockElement::GetList(Array(), $arFilter, false, false, $arSelect);

        $i = 0;
        while($ob = $res->GetNextElement())
        {
            $this->arResult['ITEMS'][$i] = $ob->GetFields();
            $this->arResult['ITEMS'][$i]['PROPERTIES'] = $ob->GetProperties();
            ++$i;
        }

        return $this->prepairItems($this->arResult['ITEMS']);
    }

    public function prepairItems($items)
    {
        $imgType = array(
            3 => CFile::GetPath(COption::GetOptionString( "askaron.settings", "UF_FILE_3")),
            4 => CFile::GetPath(COption::GetOptionString( "askaron.settings", "UF_FILE_4")),
            5 => CFile::GetPath(COption::GetOptionString( "askaron.settings", "UF_FILE_5")),
        );
        $data = [];
        foreach ($items as $key => &$value) {
            if (empty($value['PROPERTIES']['YA_MAP']['VALUE']))
                continue;
            if ($value['PROPERTIES']['YA_MAP']['VALUE']) {
                list ($lat, $lng) = explode(',', $value['PROPERTIES']['YA_MAP']['VALUE']);
            }

            if (!empty($value["DISPLAY_PROPERTIES"]["PHONE_FOR_MESSAGING"]["VALUE"])) {
                $value["DISPLAY_PROPERTIES"]["PHONE_FOR_MESSAGING"]['FORMAT_LINK'] = preg_replace('/[^0-9]/', '', $value["DISPLAY_PROPERTIES"]["PHONE_FOR_MESSAGING"]["VALUE"]);
            }
            if (!empty($value["PROPERTIES"]["PHONE_FOR_MESSAGING"]["VALUE"])) {
                $value["PROPERTIES"]["PHONE_FOR_MESSAGING"]['FORMAT_LINK'] = preg_replace('/[^0-9]/', '', $value["PROPERTIES"]["PHONE_FOR_MESSAGING"]["VALUE"]);
            }

            $pin = array(
                $lat,
                $lng,
                'props' => array(
                    'id' => $value['ID'],
                    'name' => $value['NAME'],
                    'address' => $value['PROPERTIES']['ADDRESS']['VALUE'],
                    'img' => CFile::GetPath($value['PROPERTIES']['PICTURES']['VALUE']),
                    'phone' => $value['PROPERTIES']['PHONE']['VALUE'],
                    'mode' => $value['PROPERTIES']['MODE']['~VALUE']['TEXT'] ?? $value['PROPERTIES']['MODE']['~DEFAULT_VALUE']['TEXT'],
                    'telegram' => $value['PROPERTIES']['TELEGRAM']['VALUE'],
                    'telegram_name' => $value['PROPERTIES']['TELEGRAM_NAME']['VALUE'],
                    'phone_for_messaging' => $value["DISPLAY_PROPERTIES"]["PHONE_FOR_MESSAGING"]["VALUE"],
                    'phone_for_messaging_format_link' => $value["DISPLAY_PROPERTIES"]["PHONE_FOR_MESSAGING"]["FORMAT_LINK"],
                    'telegram_for_messaging' => $value["DISPLAY_PROPERTIES"]["TELEGRAM_FOR_MESSAGING"]["VALUE"]
                )
            );

            if ($value["PROPERTIES"]["LOGO_TYPE"]["VALUE"]){
                $pin['props']['logo'] = 'Y';
            }

            $types = array();
            $res = CIBlockElement::GetProperty($value['IBLOCK_ID'], $value['ID'], "sort", "asc", array("CODE" => "TYPE"));
            while ($ob = $res->Fetch()) {
                if (!$ob['VALUE']) continue;
                $types[$ob['VALUE']] = $ob;
            }
            if ($types){
                if ($types[4]) {
                    $pin['props']['image'] = $imgType[4];
                } else {
                    foreach ($types as $key1 => $type) {
                        $pin['props']['image'] = $imgType[$key1];
                        break;
                    }
                }
                $typeText = array();
                foreach ($types as $key1 => $type) {
                    $typeText[] = $type['VALUE_ENUM'];
                }
                $pin['props']['type_text'] = implode('<br>', $typeText);

            }

            if ($pin['props']['phone']){
                $pin['props']['phone_link'] = preg_replace('/[ \-]/m','',str_replace('+7','8',$pin['props']['phone']));
            }

            if ($value['PROPERTIES']['NOT_SHOW_DETAIL_LINK']['VALUE'] !== 'Y'){
                $pin['props']['detail_page'] = $value['DETAIL_PAGE_URL'];
            }

            if (!empty($value['PROPERTIES']['SITE']['VALUE'])){
                $pin['props']['site_page'] = $value['PROPERTIES']['SITE']['VALUE'];
            }
            $data['pins'][] = $pin;

        }
        return $data;
    }
}
?>