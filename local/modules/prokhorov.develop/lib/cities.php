<?php

namespace Prokhorov\Develop;
use Bitrix\Main\Loader;


class Cities{

    protected const IBLOCK_CITIES = 27;
    protected const IBLOCK_REGIONS = 26;

    public function getList(int $regionId, $iblockId){

        if($this->checkModules()){
            if($regionId){
                $arSelect = Array("NAME", "CODE", "PROPERTY_ATT_REGION_ID","ID");
                $arFilter = Array("IBLOCK_ID"=>$iblockId, "ACTIVE"=>"Y","PROPERTY_ATT_REGION_ID" => $regionId);
                $res = \CIBlockElement::GetList(Array('SORT' => 'ASC'), $arFilter, false, false, $arSelect);

                while($arResr = $res->fetch()){

                        $cityList[] = [
                            "NAME" => $arResr['NAME'],
                            "CODE" => $arResr['PROPERTY_ATT_REGION_ID_VALUE'],
                            "ID"   => $arResr['ID']
                        ];

                }
                if($cityList){
                    return $cityList;
                }
            }
        }

    }

    public function isExist($id):bool
    {
        $arSelect = Array("NAME", "CODE", "PROPERTY_ATT_IDS","ID");
        $arFilter = Array("IBLOCK_ID"=>self::IBLOCK_CITIES, "ACTIVE"=>"Y","PROPERTY_ATT_IDS" => $id);
        $res = \CIBlockElement::GetList(Array('SORT' => 'ASC'), $arFilter, false, false, $arSelect);

        if($arResr = $res->fetch()){
            return true;
        }

        return false;

    }


    public function add($data){
        if($this->checkModules()){
            foreach ($data as $city){
                if(!$this->isExist($city['ID'])){
                    $element = new \CIBlockElement;
                    $props = [];

                    $props['ATT_IDS'] = $city['ID'];

                    $regionId = $this->getRegionsId($city['REGION_ID']);



                    if(!$regionId){
                        return false;
                    }

                    $props['ATT_REGION_ID'] = $regionId;

                    $arLoadCityArray = [
                        "IBLOCK_ID"      => self::IBLOCK_CITIES,
                        "PROPERTY_VALUES"=> $props,
                        "NAME"           => $city['NAME'],
                    ];

                    $cityID = $element->Add($arLoadCityArray);
                }
            }
        }

    }

    protected function getRegionsId($id){
        $arSelect = Array("NAME", "CODE", "PROPERTY_ATT_IDS","ID");
        $arFilter = Array("IBLOCK_ID"=>self::IBLOCK_REGIONS, "ACTIVE"=>"Y","PROPERTY_ATT_IDS" => $id);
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