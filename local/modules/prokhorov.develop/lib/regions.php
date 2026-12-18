<?php

namespace Prokhorov\Develop;
use Bitrix\Main\Loader;


class Regions{

    protected const IBLOCK_REGIONS = 26;

    public function isExist($id):bool
    {
        $arSelect = Array("NAME", "CODE", "PROPERTY_ATT_IDS","ID");
        $arFilter = Array("IBLOCK_ID"=>self::IBLOCK_REGIONS, "ACTIVE"=>"Y","PROPERTY_ATT_IDS" => $id);
        $res = \CIBlockElement::GetList(Array('SORT' => 'ASC'), $arFilter, false, false, $arSelect);

        if($arResr = $res->fetch()){
            return true;
        }

        return false;

    }




    public function add($data){
        if($this->checkModules()){
            foreach ($data as $region){
                if(!$this->isExist($region['ID'])){
                    $element = new \CIBlockElement;
                    $props = [];

                    $props['ATT_IDS'] = $region['ID'];
                    $arLoadRegionArray = [
                        "IBLOCK_ID"      => self::IBLOCK_REGIONS,
                        "PROPERTY_VALUES"=> $props,
                        "NAME"           => $region['NAME'],
                    ];


                    addMessage2Log($arLoadRegionArray);

                    $regionID = $element->Add($arLoadRegionArray);
                }
            }
        }

    }

    /*public function getList(int $regionId, $iblockId){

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

    }*/

    protected function checkModules()
    {
        if (!Loader::includeModule('iblock')) {

            return false;
        }

        return true;
    }


}