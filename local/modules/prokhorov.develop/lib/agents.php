<?php

namespace Prokhorov\Develop;

use Prokhorov\Develop\Parser;
use Prokhorov\Develop\Data;

class Agents{
    public static function syncRegions(){
        $objParser =  new Parser();
        $listRegions =  $objParser->getRegions();

        if($listRegions){
            $objData = new Data();
            $regionsAdd = $objData->addRegions($listRegions);
        }

        return "\\".__METHOD__."();";
    }

    public static function syncCities(){
        $objParser =  new Parser();
        $listCities =  $objParser->getCities();

        if($listCities){
            $objData = new Data();
            $cityAdd = $objData->addCities($listCities);
        }

        return "\\".__METHOD__."();";
    }

    public static function syncSto(){
        $objParser =  new Parser();
        $listSto =  $objParser->getSto();

        if($listSto){
            $objData = new Data();
            $stoAdd = $objData->addSto($listSto);
        }

        return "\\".__METHOD__."();";
    }

}