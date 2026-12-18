<?php

namespace Prokhorov\Develop;
use Bitrix\Main\Loader;


class Sto{

    protected const IBLOCK_ID = 28;

    protected const IBLOCK_CITIES = 27;

    public function getList(int $stoId){

        if($this->checkModules()){
            if($stoId){
                $arSelect = Array("NAME", "CODE", "PROPERTY_ATT_CITY_ID","ID");
                $arFilter = Array("IBLOCK_ID"=>self::IBLOCK_ID, "ACTIVE"=>"Y","PROPERTY_ATT_CITY_ID" => $stoId);
                $res = \CIBlockElement::GetList(Array('SORT' => 'ASC'), $arFilter, false, false, $arSelect);

                while($arResr = $res->fetch()){

                        $stoList[] = [
                            "NAME" => $arResr['NAME'],
                            "ID"   => $arResr['ID']
                        ];

                }
                if($stoList){
                    return $stoList;
                }
            }
        }

    }

    public function isExist($id):bool
    {
        $arSelect = Array("NAME", "CODE", "PROPERTY_ATT_IDS","ID");
        $arFilter = Array("IBLOCK_ID"=>self::IBLOCK_ID, "ACTIVE"=>"Y","PROPERTY_ATT_IDS" => $id);
        $res = \CIBlockElement::GetList(Array('SORT' => 'ASC'), $arFilter, false, false, $arSelect);

       if($arResr = $res->fetch()){
           return true;
       }

       return false;
    }

    public function add($data){
        if($this->checkModules()){
            foreach ($data as $sto){
                if(!$this->isExist($sto['ID'])){
                    $element = new \CIBlockElement;

                    $props = [];

                    $props['ATT_IDS'] = $sto['ID'];

                    $cityId = $this->getCityId($sto['CITY_ID']);


                    if(!$cityId){
                        return false;
                    }

                    $props['ATT_CITY_ID'] = $cityId;
                    $props['ATT_PHONE'] = $sto['PHONE'];


                    $arLoadStoArray = [
                        "IBLOCK_ID"      => self::IBLOCK_ID,
                        "PROPERTY_VALUES"=> $props,
                        "NAME"           => $sto['NAME'],
                    ];

                    $cityID = $element->Add($arLoadStoArray);
                }
            }
        }

    }



    protected function getCityId($id){
        $arSelect = Array("NAME", "CODE", "PROPERTY_ATT_IDS","ID");
        $arFilter = Array("IBLOCK_ID"=>self::IBLOCK_CITIES, "ACTIVE"=>"Y","PROPERTY_ATT_IDS" => $id);
        $res = \CIBlockElement::GetList(Array('SORT' => 'ASC'), $arFilter, false, false, $arSelect);

        if($arResr = $res->fetch()){
            return $arResr['ID'];
        }
    }

    protected function checkModules()
    {
        if (!Loader::includeModule('iblock')) {

            return false;
        }

        return true;
    }


}