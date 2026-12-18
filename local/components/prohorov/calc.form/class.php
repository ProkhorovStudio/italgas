<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

use Bitrix\Main\Page\Asset;
use Bitrix\Main\Loader;
use \Bitrix\Main\Data\Cache;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Engine\ActionFilter;
use \Prokhorov\Develop\Cities;
use \Prokhorov\Develop\Sto;
Loader::includeModule('prokhorov.develop');

require_once 'sms/sms.ru.php';


class ServCalculator extends \CBitrixComponent implements  Controllerable{

    protected function checkModules()
    {
        if (!Loader::includeModule('iblock')) {

            return false;
        }

        return true;
    }

    public function executeComponent(){

       if($this->checkModules()){

        $cache = Cache::createInstance();

        global $USER;

        if($USER->IsAdmin() && $_GET['clear_cache'] === 'Y'){
            $cache->clean('forms_prokhorov');
        }

        if ($cache->initCache($this->arParams['CACHE_TIME'], "forms_prokhorov")) {

            $this->arResult = $cache->getVars();

        }
        elseif ($cache->startDataCache()) {

            $arSelect = Array("NAME", "CODE", "PROPERTY_ATT_IDS",'ID');
            $arFilter = Array("IBLOCK_ID"=>$this->arParams['IBLOCKS'], "ACTIVE"=>"Y");
            $res = CIBlockElement::GetList(Array('SORT' => 'ASC'), $arFilter, false, false, $arSelect);


            while($arResr = $res->fetch()){

                if($arResr['PROPERTY_ATT_IDS_VALUE']){
                    $regions[] = [
                        "NAME" => $arResr['NAME'],
                        "CODE" => $arResr['PROPERTY_IDS_VALUE'],
                        "ID" => $arResr['ID'],
                    ];

                }

                $this->arResult = $regions;


            }

            $cache->endDataCache($this->arResult); // записываем в кеш
        }
            $this->includeComponentTemplate();
        }

    }


    public function configureActions()
    {
        return [
            // Публичное действие без авторизации
            'getCity' => [
                'prefilters' => [
                    
                ],
            ],
            'getSto' => [
                'prefilters' => [

                ],
            ],
            'sendSms' => [
                'prefilters' => [

                ],
            ]

        ];
    }


    public function getCityAction(int $idRegion){

        if($this->checkModules()){
            if($idRegion){

                $objCity = new Cities();
                $listCity = $objCity->getList($idRegion,27);

                return $listCity;
            }
        }

    }

    public function getStoAction(int $idCity){
        if($this->checkModules()){
            if($idCity){
                $objSto = new Sto();
                $listSto = $objSto->getList($idCity);
                return $listSto;
            }
        }

    }

    public function sendSmsAction($dataSms){

        if(!$dataSms['phone']){
            return false;
        }

        $userPhone = $dataSms['phone'];
        $userName = $dataSms['name'];
        $userCar = $dataSms['car'];
        $userCarYear = $dataSms['year'];
        $stoId = $dataSms['dealer_id'];
        $regionId = $dataSms['region_id'];
        $cityId = $dataSms['city_id'];

        if(!$stoId){
            return false;
        }

        $stoPhone = self::getPhoneById($stoId);

        if(!$stoPhone){
            return false;
        }

        $addressSto = self::getNameStoById($stoId);
        $city = self::getNameCityById($cityId);
        $region = self::getNameRegionById($regionId);

        $dataLead = [
            'region' => $region,
            'city' => $city,
            'address' => $addressSto,
            'name' => $userName,
            'phone' => $userPhone,
            'model-car' => $userCar,
            'model-year' => $userCarYear
        ];


        $resultCreateLead = self::createLead($dataLead);


        $smsru = new SMSRU('3D9DCB98-8677-F7AF-46FA-D2CB6CF6BF81');

        $data = new stdClass();

        $data->to = $stoPhone;

        $data->text = "Заявка на установку ГБО с сайта italgas.ru,{$userName}, {$userCar}, {$userCarYear}, {$userPhone}";

        $sms = $smsru->send_one($data);

       return $sms;
    }


    public static function getPhoneById($idSto){
        Loader::includeModule('iblock');
        $arSelect = Array("NAME", "CODE", "PROPERTY_ATT_PHONE","ID","PROPERTY_ATT_IDS");
        $arFilter = Array("IBLOCK_ID"=>28, "ACTIVE"=>"Y","ID" => $idSto);
        $res = \CIBlockElement::GetList(Array('SORT' => 'ASC'), $arFilter, false, false, $arSelect);

        if($arResr = $res->fetch()){
            $phone = $arResr['PROPERTY_ATT_PHONE_VALUE'];
        }

        $phone = self::normalizePhone($phone) ;

        return $phone;
    }

    public static function getNameStoById($idSto){
        Loader::includeModule('iblock');
        $arSelect = Array("NAME", "CODE");
        $arFilter = Array("IBLOCK_ID"=>28, "ACTIVE"=>"Y","ID" => $idSto);
        $res = \CIBlockElement::GetList(Array('SORT' => 'ASC'), $arFilter, false, false, $arSelect);

        if($arResr = $res->fetch()){
            $nameSto = $arResr['NAME'];
        }
        return $nameSto;
    }

    public static function getNameRegionById($id){
        Loader::includeModule('iblock');
        $arSelect = Array("NAME", "CODE");
        $arFilter = Array("IBLOCK_ID"=>26, "ACTIVE"=>"Y","ID" => $id);
        $res = \CIBlockElement::GetList(Array('SORT' => 'ASC'), $arFilter, false, false, $arSelect);

        if($arResr = $res->fetch()){
            $nameSto = $arResr['NAME'];
        }
        return $nameSto;
    }

    public static function getNameCityById($id){
        Loader::includeModule('iblock');
        $arSelect = Array("NAME", "CODE");
        $arFilter = Array("IBLOCK_ID"=>27, "ACTIVE"=>"Y","ID" => $id);
        $res = \CIBlockElement::GetList(Array('SORT' => 'ASC'), $arFilter, false, false, $arSelect);

        if($arResr = $res->fetch()){
            $nameSto = $arResr['NAME'];
        }
        return $nameSto;
    }


    public static function normalizePhone($phone) {
        // Удаляем все нецифровые символы
        $digits = preg_replace('/[^\d]/', '', $phone);

        // Обрабатываем разные форматы номеров
        if (preg_match('/^7(\d{10})$/', $digits, $matches)) {
            // Номер начинается с 7 (код России)
            return '+7' . $matches[1];
        } elseif (preg_match('/^8(\d{10})$/', $digits, $matches)) {
            // Номер начинается с 8 (российский код)
            return '+7' . $matches[1];
        } elseif (preg_match('/^(\d{10})$/', $digits, $matches)) {
            // Номер из 10 цифр без кода страны
            return '+7' . $matches[1];
        }

        return null; // Некорректный формат номера
    }


    public static function createLead($userData){

        $queryUrl = 'https://bitrix.italgas.ru/rest/20/kb041vjs8ruumkbw/crm.lead.add.json';

        //Формируем комментарий
        $comment = "Регион: ".$userData['region']." <br>Форма: Заявка на установку ГБО  <br>";

        if ( !empty($userData['city']) && !empty($userData['address']) ) {
            $comment .= "Город: <b>"  .$userData['city'] . "</b><br>";
            $comment .= "Адрес ППТО: <b>"  .$userData['address'] . "</b><br>";
        }


        $fieldsLead = [
            'fields' => [
                'TITLE'             => 'Заявка с сайта italgas.ru',//Название заявки
                'NAME'              => $userData['name'],
                'SOURCE_ID'         => 34, //id источника - "Чистая Экономия с OMVL и SAVER"
                'UF_CRM_1444372630' => 44, //тип лида - "Установка ГБО"
                "PHONE"             => array(array(
                    "VALUE" => $userData['phone'],
                    "VALUE_TYPE" => "WORK"
                )), //телефон
                'COMMENTS'          => $comment,  //комментарий
                'ASSIGNED_BY_ID'  => 6656,

                /*'UTM_CAMPAIGN'      => $utm_campaign,
                'UTM_CONTENT'      => $utm_content,
                'UTM_MEDIUM'      => $utm_medium,
                'UTM_SOURCE'      => $utm_source,
                'UTM_TERM'      => $utm_term,*/
                'UF_CRM_1444200606' => $userData['model-car'],
                'UF_CRM_1444200622' => $userData['model-year'],
                'UF_CRM_1631264663103' => $userData['city']."\n".$userData['address'],
            ],
            // 'params' => array("REGISTER_SONET_EVENT" => "Y")
        ];

        $queryData = http_build_query($fieldsLead);
        // обращаемся к Битрикс24 при помощи функции curl_exec
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_POST => 1,
            CURLOPT_HEADER => 0,
            CURLOPT_RETURNTRANSFER => 1,
            CURLOPT_URL => $queryUrl,
            CURLOPT_POSTFIELDS => $queryData,
        ));
        $result = curl_exec($curl);
        curl_close($curl);
        $result = json_decode($result, 1);

        return $result;

    }


}
?>