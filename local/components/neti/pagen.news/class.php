<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

use Bitrix\Main\Context;
use \Bitrix\Main\Data\Cache;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Iblock;
use Bitrix\Main\Type\DateTime;

use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Engine\ActionFilter\Authentication;
use Bitrix\Main\Error;
use Bitrix\Main\ErrorCollection;

class PagenNews extends \CBitrixComponent implements Controllerable
{

    public $maxDate = '';
    public $minDate = '';
    public $prevDate = [];
    public $nextDate = [];
    public $currentDate = [];
    public $yearList = [];
    public $prevButton = [];
    public $nextButton = [];
    public $monthName = [
        '01' => 'Январь',
        '02' => 'Февраль',
        '03' => 'Март',
        '04' => 'Апрель',
        '05' => 'Май',
        '06' => 'Июнь',
        '07' => 'Июль',
        '08' => 'Август',
        '09' => 'Сентябрь',
        '10' => 'Октябрь',
        '11' => 'Ноябрь',
        '12' => 'Декабрь',
    ];


    public function configureActions()
    {
        return [
            'sendForm' => [
                '-prefilters' => [
                    Authentication::class, // Убираем требование авторизации
                ],
            ],
        ];
    }




    public function onPrepareComponentParams($arParams)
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

        $this->createPagen();

        $this->arResult['PREV'] = array_reverse($this->prevDate);
        $this->arResult['NEXT'] = $this->nextDate;
        $this->arResult['NOW'] = $this->currentDate;
        $this->arResult['YEAR'] = $this->yearList;
        $this->arResult['PREV_BUTTON'] = $this->prevButton;
        $this->arResult['NEXT_BUTTON'] = $this->nextButton;
        $this->arResult['FILTER_NAV'] = $this->getCurFilter();

        $this->includeComponentTemplate();
    }

    public function getCurFilter()
    {
        $dateStart = new DateTime($this->currentDate["START"], "d.m.Y");
        $dateStart = $dateStart->format("Y-m-d");
        $dateEnd = new DateTime($this->currentDate["END"], "d.m.Y");
        $dateEnd = $dateEnd->format("Y-m-d");
        return ["><PROPERTY_DATE" => [$dateStart, $dateEnd]];
    }

    public function createPagen()
    {
        $maxDate = $this->getMaxDate();
        $minDate = $this->getMinDate();

        $currentDate = $this->getCurrentDate($maxDate);

        if( $this->validCurrentDate($currentDate, $maxDate, $minDate)){

            $this->currentDate = $this->createMonthPeriod($currentDate);
            $this->findPrevDate($currentDate, 5, $minDate);
            $this->findNextDate($currentDate, 5, $maxDate);
            $this->getYearList();

            $this->createButtonPrev();
            $this->createButtonNext();

        }

    }


    public function findPrevDate($date, $count, $minDate)
    {
        if(count($this->prevDate) <= $count){

            if($this->validMinPeriod($date, $minDate)){

                $obDateTime = new DateTime($date, "d.m.Y");
                $obDateTime->add(" - 1 months");
                $prevDate = $obDateTime->format("d.m.Y");
                $monthPeriod = $this->createMonthPeriod($prevDate);

                if($this->hasElementByPeriod($monthPeriod)){

                    $this->prevDate[] = $monthPeriod;
                    $this->findPrevDate($prevDate, $count, $minDate);

                }else{

                    $this->findPrevDate($prevDate, $count, $minDate);

                }
            }
        }
    }


    public function findNextDate($date, $count, $maxDate)
    {
        if(count($this->nextDate) <= $count){

            if($this->validMaxPeriod($date, $maxDate)){

                $obDateTime = new DateTime($date, "d.m.Y");
                $obDateTime->add("1 months");
                $nextDate = $obDateTime->format("d.m.Y");
                $monthPeriod = $this->createMonthPeriod($nextDate);

                if($this->hasElementByPeriod($monthPeriod)){

                    $this->nextDate[] = $monthPeriod;
                    $this->findNextDate($nextDate, $count, $maxDate);

                }else{

                    $this->findNextDate($nextDate, $count, $maxDate);

                }
            }
        }
    }


    public function createMonthPeriod($date)
    {
        $obDateTime = new DateTime($date, "d.m.Y");
        $periodStart = $obDateTime->format("01.m.Y");
        $obDateTime = new DateTime($periodStart, "d.m.Y");

        $obDateTime->add("1 months - 1 days");
        $periodEnd = $obDateTime->format("d.m.Y");

        return ['START' => $periodStart, 'END' => $periodEnd, 'FORMAT_DATE' => $this->monthName[$obDateTime->format("m")]];
    }


    /**
     * Проверка текущей даты, меньше или больше минимальной
     *
     * @param $date
     * @param $minDate
     * @return bool
     */
    public function validMinPeriod($date, $minDate)
    {
        $obDateTime = new DateTime($date, "d.m.Y");
        $curDate = $obDateTime->format("01.m.Y");
        $obDateTime = new DateTime($curDate, "d.m.Y");
        $curDate = $obDateTime->getTimestamp();

        $obDateTime = new DateTime($minDate, "d.m.Y");
        $minDate = $obDateTime->format("01.m.Y");
        $obDateTime = new DateTime($minDate, "d.m.Y");
        $minDate = $obDateTime->getTimestamp();

        return $curDate >= $minDate;
    }


    public function validMaxPeriod($date, $maxDate)
    {
        $obDateTime = new DateTime($date, "d.m.Y");
        $curDate = $obDateTime->format("01.m.Y");
        $obDateTime = new DateTime($curDate, "d.m.Y");
        $curDate = $obDateTime->getTimestamp();

        $obDateTime = new DateTime($maxDate, "d.m.Y");
        $maxDate = $obDateTime->format("01.m.Y");
        $obDateTime = new DateTime($maxDate, "d.m.Y");
        $maxDate = $obDateTime->getTimestamp();

        return $curDate <= $maxDate;
    }


    public function validCurrentDate($currentDate, $maxDate, $minDate){

        $obCurrentDateTime = new DateTime($currentDate, "d.m.Y");
        $obCurrentDateTime = $obCurrentDateTime->format("01.m.Y");
        $obCurrentDateTime = new DateTime($obCurrentDateTime, "d.m.Y");
        $currentTimeStmp = $obCurrentDateTime->getTimestamp();

        $obMaxDateTime = new DateTime($maxDate, "d.m.Y");
        $obMaxDateTime = $obMaxDateTime->format("01.m.Y");
        $obMaxDateTime = new DateTime($obMaxDateTime, "d.m.Y");
        $maxTimeStmp = $obMaxDateTime->getTimestamp();

        $obMinDateTime = new DateTime($minDate, "d.m.Y");
        $obMinDateTime = $obMinDateTime->format("01.m.Y");
        $obMinDateTime = new DateTime($obMinDateTime, "d.m.Y");
        $minTimeStmp = $obMinDateTime->getTimestamp();

        if($currentTimeStmp <= $maxTimeStmp && $currentTimeStmp >= $minTimeStmp){
            return true;
        }else{
            return false;
        }
    }


    public function hasElementByPeriod($period)
    {

        $dateStart = new DateTime($period["START"], "d.m.Y");
        $dateStart = $dateStart->format("Y-m-d");

        $dateEnd = new DateTime($period["END"], "d.m.Y");
        $dateEnd = $dateEnd->format("Y-m-d");

        $filter = [
            'IBLOCK_ID' => $this->arParams["IBLOCK_ID"],
            "ACTIVE"=>"Y",
            "><PROPERTY_DATE" => [$dateStart, $dateEnd]
        ];

        if(!empty($this->arParams["FILTER"])){
            foreach ($this->arParams["FILTER"] as $keyName => $field){
                $filter[$keyName] = $field;
            }
        }

        $obElements = CIBlockElement::GetList([], $filter, false, ["nTopCount" => 1]);

        if($obElements->Fetch()){

            return true;
        }else{
            return false;
        }

    }


    public function dateTimeStmp($date){
        $obCurrentDateTime = new DateTime($date, "d.m.Y");
        return $obCurrentDateTime->getTimestamp();
    }


    public function getCurrentDate($maxDate)
    {
        $queryDate = $this->arParams["DATE_PERIOD"];

        if(empty($queryDate)){
            return $maxDate;
        }else{
            return $queryDate;
        }
    }


    public function getMinDate()
    {

        if(empty($this->minDate)){

            $filter = [
                'IBLOCK_ID' => $this->arParams["IBLOCK_ID"],
                "ACTIVE"=>"Y",
            ];

            if(!empty($this->arParams["FILTER"])){
                foreach ($this->arParams["FILTER"] as $keyName => $field){
                    $filter[$keyName] = $field;
                }
            }

            $obElements = CIBlockElement::GetList(["PROPERTY_DATE" => 'ASC'], $filter, false, ["nTopCount" => 1]);

            if($arElement = $obElements->Fetch()){

                $this->minDate = $arElement["PROPERTY_DATE_VALUE"];
                return $arElement["PROPERTY_DATE_VALUE"];

            }else{

                return false;

            }

        }else{

            return $this->minDate;

        }

    }


    public function getMaxDate()
    {

        if(empty($this->maxDate)){

            $filter = [
                'IBLOCK_ID' => $this->arParams["IBLOCK_ID"],
                "ACTIVE"=>"Y",
            ];

            if(!empty($this->arParams["FILTER"])){
                foreach ($this->arParams["FILTER"] as $keyName => $field){
                    $filter[$keyName] = $field;
                }
            }

            $obElements = CIBlockElement::GetList(["PROPERTY_DATE" => 'DESC'], $filter, false, ["nTopCount" => 1]);

            if($arElement = $obElements->Fetch()){

                $this->maxDate = $arElement["PROPERTY_DATE_VALUE"];
                return $arElement["PROPERTY_DATE_VALUE"];

            }else{

                return false;

            }

        }else{

            return $this->maxDate;

        }

    }

    public function getYearList()
    {

        $obDateTime = new DateTime($this->maxDate, "d.m.Y");
        $yearEnd = $obDateTime->format("Y");

        $obDateTime = new DateTime($this->minDate, "d.m.Y");
        $yearStart = $obDateTime->format("Y");

        $obDateTime = new DateTime($this->currentDate["START"], "d.m.Y");
        $yearCur = $obDateTime->format("Y");

        $obDateTime = new DateTime($this->currentDate["START"], "d.m.Y");
        $monthCur = $obDateTime->format("m");

        $obDateTime = new DateTime($this->maxDate, "d.m.Y");
        $monthMin = $obDateTime->format("m");

        $obDateTime = new DateTime($this->minDate, "d.m.Y");
        $monthMax = $obDateTime->format("m");


        if($monthCur < $monthMin){
            $monthCur = $monthMin;
        }

        if($monthCur > $monthMax){
            $monthCur = $monthMax;
        }

        if(!empty($yearStart) && $yearEnd){

            $yearList = [];

            while($yearStart <= $yearEnd){

                $yearList[$yearStart]["NAME"] = "$yearStart";
                $yearList[$yearStart]["ACTIVE"] = $yearStart == $yearCur;
                $yearList[$yearStart]["VALUE"] = "01.$monthCur.$yearStart";

                $yearStart++;
            }

            $this->yearList = $yearList;
        }

    }

    public function createButtonPrev()
    {
        $this->prevButton = $this->prevDate[0];
    }

    public function createButtonNext()
    {
        $this->nextButton = $this->nextDate[0];
    }

}
