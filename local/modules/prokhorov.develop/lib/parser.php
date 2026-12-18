<?php

namespace Prokhorov\Develop;
use Bitrix\Main\Loader;
use Bitrix\Main\Web\HttpClient;

use Prokhorov\Develop\Data;


class Parser{

    protected const URL_LINK = 'https://omvlgbo.ru/api/v1/dealers?page=1&per_page=10000&expand=city,region';

    protected const TOKEN = 'FXH70Zvvqvi9pV8zg2EB3tgRWPp0t0bH';


    public function getRegions(){

        $resultArr = [];

        $result = $this->getData();

        foreach ($result as $item){

            $name = $item['region']['name'];
            $id = $item['region']['id'];

            $resultArr[$id] = [
                'NAME' => $name,
                'ID' => $id,
            ];
        }

        return $resultArr;

    }

    public function getCities(){

        $resultArr = [];

        $result = $this->getData();


        foreach ($result as $item){

            $name = $item['city']['name'];
            $id = $item['city']['id'];
            $idRegion = $item['region']['id'];

            $resultArr[$id] = [
                'NAME' => $name,
                'ID' => $id,
                'REGION_ID' =>$idRegion
            ];
        }

        return $resultArr;

    }

    public function getSto(){

        $resultArr = [];

        $result = $this->getData();

        foreach ($result as $item){
            $name = $item['address'];
            $id = $item['id'];
            $idRegion = $item['region']['id'];
            $idCity = $item['city']['id'];
            $phone = $item['phone_sms'];

            $resultArr[$id] = [
                'NAME' => $name,
                'ID' => $id,
                'REGION_ID' => $idRegion,
                'CITY_ID' => $idCity,
                'PHONE' => $phone
            ];
        }

        return $resultArr;

    }

    protected function getData(){

        if ($this->httpClient === null) {
            $this->httpClient = new HttpClient();
            $this->httpClient->setHeader('Authorization', 'Bearer ' . self::TOKEN);
        }

        $response = $this->httpClient->get(self::URL_LINK);
        $data = json_decode($response, true) ?: [];

        return $data;
    }

}