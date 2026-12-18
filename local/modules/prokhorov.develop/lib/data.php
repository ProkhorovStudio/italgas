<?php

namespace Prokhorov\Develop;
use Bitrix\Main\Loader;
use Prokhorov\Develop\Regions;
use Prokhorov\Develop\Cities;
use Prokhorov\Develop\Sto;


class Data{

    protected const IBLOCK_REGIONS = 26;
    protected const IBLOCK_CITIES = 27;
    protected const IBLOCK_STO = 28;

    public function addRegions($data){
        $objRegons = new Regions();
        $resultAdd = $objRegons->add($data);
    }

    public function addCities($data){
        $objCity = new Cities();
        $resultAdd = $objCity->add($data);
    }

    public function addSto($data){
        $objSto = new Sto();
        $resultAdd = $objSto->add($data);
    }



}