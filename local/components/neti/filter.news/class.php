<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

use Bitrix\Main\Context;
use \Bitrix\Main\Data\Cache;
use Bitrix\Main\Loader;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Iblock;

class FilterNews extends \CBitrixComponent implements Controllerable
{

    public $monthList = [];
    public $yearList = [];


    public function onPrepareComponentParams(array $arParams)
    {
        return $arParams;
    }


    protected function checkModules()
    {
        if (!Loader::includeModule('iblock')) {
            ShowError(Loc::getMessage('UPLAB_PROD_MESSAGE_FORM_UNIVERS_NO_INCLUDE_MODULES'));
            return false;
        }

        if(empty($this->arParams['IBLOCK_ID'])){
            ShowError(Loc::getMessage('UPLAB_PROD_MESSAGE_FORM_UNIVERS_NO_IBLOCKID'));
            return false;
        }

        return true;
    }


    public function executeComponent(){

        $this->checkModules();

        $this->arResult["SECTION"] = $this->getRootSectionProduct();
        $this->arResult["MONTH"] = $this->getMonth();
        $this->arResult["YEAR"] = $this->getYear();
        $this->arResult["MONTH_LIST"] = $this->getListMonth();
        $this->arResult["YEAR_LIST"] = $this->getListYear();

        $this->includeComponentTemplate();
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


    /**
     * Принимаем данные с формы фильтра
     * Возвращаем готовый к испоьзованию массив для фильтрации
     * @param $post
     * @return array
     */
    public function sendFormAction($post)
    {
        $this->checkModules();
        $filterList = $this->prepareFilter($post["field"]);
        return  $filterList;
    }


    /**
     * Подотовка значений фильта
     * Вернет обычный массив который можно подставить в $_GLOBALS["FILTER_NAME"]
     * @param array $fields
     * @param bool $section
     * @return array
     */
    public function prepareFilter($fields = [])
    {
        $filters = [];
        if(!empty($fields)){
            foreach ($fields as $key => $filter){
                if($filter !== 'false'){
                    $filters[$key] = $filter;
                } else {
                    $filters[$key] = '';
                }
            }
        }
        return $filters;
    }


    /**
     * Получам доступные типы техники у инфоблока Кейсы и отзывы
     * @return mixed
     */
    public function getRootSectionProduct()
    {
        $rsSect = CIBlockSection::GetList(['SORT'=>'ASC'],['IBLOCK_ID' => $this->arParams["IBLOCK_ID"],'DEPTH_LEVEL' => 1]);
        $asSection = [];
        while ($arSect = $rsSect->GetNext())
        {
            $asSection[] = $arSect;
        }

        return $asSection;
    }


    public function getYear()
    {
        $result = [];
        $obDirections = CIBlockElement::GetList([], [
            'IBLOCK_ID' => $this->arParams["IBLOCK_ID"],
            "ACTIVE"=>"Y",
        ], ["PROPERTY_YEAR"], ["nTopCount" => 100]);

        while($obDirection = $obDirections->Fetch()) {
            if(!empty($obDirection["PROPERTY_YEAR_VALUE"])){
                $result[$obDirection["PROPERTY_YEAR_ENUM_ID"]]["VALUE"] = $obDirection["PROPERTY_YEAR_ENUM_ID"];
                $result[$obDirection["PROPERTY_YEAR_ENUM_ID"]]["NAME"] = $obDirection["PROPERTY_YEAR_VALUE"];
            }
        }

        $newResult = [];
        foreach ($this->getListYear() as $year){
            if(!empty($result[$year["ID"]]) ){
                $newResult[$year["XML_ID"]] = $result[$year["ID"]];
                $this->arResult['LAST_YEAR'] = $result[$year["ID"]];
            }
        }

        return $newResult;
    }


    public function getMonth()
    {
        $result = [];
        $obDirections = CIBlockElement::GetList([], [
            'IBLOCK_ID' => $this->arParams["IBLOCK_ID"],
            "ACTIVE"=>"Y",
        ], ["PROPERTY_MONTH"], ["nTopCount" => 100]);
        while($obDirection = $obDirections->Fetch()) {
            if(!empty($obDirection["PROPERTY_MONTH_VALUE"])){
                $result[$obDirection["PROPERTY_MONTH_ENUM_ID"]]["VALUE"] = $obDirection["PROPERTY_MONTH_ENUM_ID"];
                $result[$obDirection["PROPERTY_MONTH_ENUM_ID"]]["NAME"] = $obDirection["PROPERTY_MONTH_VALUE"];
            }
        }

        $newResult = [];
        foreach ($this->getListMonth() as $month){
            if(!empty($result[$month["ID"]]) ){
                $newResult[$month["XML_ID"]] = $result[$month["ID"]];
                $this->arResult['LAST_MONTH'] = $result[$month["ID"]];
            }
        }

        return $newResult;
    }


    public function getListMonth()
    {
        if(empty($this->monthList)){
        $userField = CIBlockPropertyEnum::GetList(array(), array("IBLOCK_ID" => $this->arParams["IBLOCK_ID"], "CODE" => 'MONTH'));
        $fields = [];
        while ($UserFieldAr = $userField->GetNext()){
            $fields[$UserFieldAr["XML_ID"]]["XML_ID"] = $UserFieldAr["XML_ID"];
            $fields[$UserFieldAr["XML_ID"]]["ID"] = $UserFieldAr["ID"];
            $fields[$UserFieldAr["XML_ID"]]["VALUE"] = $UserFieldAr["VALUE"];
        }
            $this->monthList = $fields;
            return $fields;
        }else{
            return $this->monthList;
        }
    }


    public function getListYear()
    {
        if(empty($this->yearList)){
            $userField = CIBlockPropertyEnum::GetList(array(), array("IBLOCK_ID" => $this->arParams["IBLOCK_ID"], "CODE" => 'YEAR'));
            $fields = [];
            while ($UserFieldAr = $userField->GetNext()){
                $fields[$UserFieldAr["XML_ID"]]["XML_ID"] = $UserFieldAr["XML_ID"];
                $fields[$UserFieldAr["XML_ID"]]["ID"] = $UserFieldAr["ID"];
                $fields[$UserFieldAr["XML_ID"]]["VALUE"] = $UserFieldAr["VALUE"];
            }
            $this->yearList = $fields;
            return $fields;
        }else{
            return $this->yearList;
        }
    }


    public function createPagination()
    {



    }


}
