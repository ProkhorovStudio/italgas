<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

use Bitrix\Main\Page\Asset;
use Bitrix\Main\Loader;
use \Bitrix\Main\Data\Cache;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\Context,
    Bitrix\Main\Localization\Loc;

class LearnCalendar extends \CBitrixComponent{

    public $learnType = [];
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

    protected function checkModules()
    {
        if (!Loader::includeModule('iblock')) {
            ShowError(Loc::getMessage('NETI_MESSAGE_LEARN_CALL_NO_INCLUDE_MODULES'));
            return false;
        }

        if(empty($this->arParams['IBLOCKS'])){
            ShowError(Loc::getMessage('NETI_MESSAGE_LEARN_CALL_NO_IBLOCKID'));
            return false;
        }

        return true;
    }



    public function executeComponent(){

        $this->getLearnType();

        $context = Context::getCurrent();
        $request = $context->getRequest();

        if(!empty($request->get("date"))){
            $obCurrentDateTime = new DateTime($request->get("date"), 'd.m.Y');
        }else{
            $obCurrentDateTime = new DateTime();
        }

        $elements = $this->createCalendar($obCurrentDateTime);
        $this->arResult["ELEMENTS"] = $elements;

        //Горизонтальный календарь
        $arMonth = $this->createCalendarMonth($obCurrentDateTime);
        $arMonth = $this->fillMonthDays($arMonth, $obCurrentDateTime);
        $calendar = $this->fillMonthElement($arMonth, $elements);
        $calendarWeekPagen = $this->createWeekPagination($calendar);
        $calendarMonthPagen = $this->createMonthPagination($obCurrentDateTime);
        $calendarCurMont= $this->getCurMonth($obCurrentDateTime);



        //Вертикальный календарь
        $verticalMonth = $this->createVerticalCal($obCurrentDateTime);
        $verticalMonth = $this->fillVerticalDays($verticalMonth, $obCurrentDateTime);



        $verticalElements = $this->fillVerticalElement($verticalMonth, $elements);

        $this->arResult["CALENDAR"] = $calendar;
        $this->arResult["CALENDAR_CUR_MONTH"] = $calendarCurMont;

        $this->arResult["CALENDAR_WEEK_PAGEN"] = $calendarWeekPagen;
        $this->arResult["CALENDAR_MONTH_PAGEN"] = $calendarMonthPagen;
        $this->arResult["CALENDAR_VERTICAL"] = $verticalElements;

        $this->includeComponentTemplate();

    }

    public function createCalendarMonth($obDate)
    {
        $startMonth = new DateTime($obDate->format("Y-m-01 00:00:00"), "Y-m-d H:i:s");
        $nowMonth = $startMonth;

        $arWeekDay = [
            1 => [],
            2 => [],
            3 => [],
            4 => [],
            5 => [],
            6 => [],
            0 => [],
        ];

        $arWeekNum = [
            $nowMonth->format('W') => $arWeekDay
        ];

        for($i = 1; $i <= 5; $i++){
            $arWeekNum[$nowMonth->add('1 week')->format('W')] = $arWeekDay;
        }

        return $arWeekNum;
    }

    public function getCurMonth($calendarCurMont)
    {
        $curMonth = $this->monthName[$calendarCurMont->format('m')];
        $curYear = $calendarCurMont->format('Y');
        return $curMonth . ' ' . $curYear;
    }

    public function createWeekPagination($calendar)
    {
        $pagen = [];

        foreach ($calendar as $week){

            $obStartWeek = new DateTime($week[1]["date"], "d.m.Y");
            $obEndWeek = new DateTime($week[0]["date"], "d.m.Y");

            $startWeek = CIBlockFormatProperties::DateFormat("d M", $obStartWeek->getTimestamp());
            $endWeek = CIBlockFormatProperties::DateFormat("d M", $obEndWeek->getTimestamp());

            $pagen[] = [
                "start" => $startWeek,
                "end" => $endWeek,
            ];
        }

        return $pagen;
    }


    public function createMonthPagination($obCurrentDateTime)
    {

        $periodStart = new DateTime($obCurrentDateTime->format("Y-m-01 00:00:00"), "Y-m-d H:i:s");
        $periodStart->add("- 1 months");

        $periodEnd = new DateTime($obCurrentDateTime->format("Y-m-01 00:00:00"), "Y-m-d H:i:s");
        $periodEnd->add("1 months");

        $prev = [
            'date' => $periodStart->format("d.m.Y"),
            'name' => CIBlockFormatProperties::DateFormat("f", $periodStart->getTimestamp())
        ];

        $next = [
            'date' => $periodEnd->format("d.m.Y"),
            'name' => CIBlockFormatProperties::DateFormat("f", $periodEnd->getTimestamp())
        ];

        return ['prev' => $prev, 'next' => $next];
    }


    public function fillMonthElement($arMonth, $elments)
    {
        foreach ($elments as $element){

            $days = $element['DAYS'];
            unset($element['DAYS']);
            foreach ($days as $day){
                if(is_array($arMonth[$day['weekNum']][$day['weekDay']])){
                    $arMonth[$day['weekNum']][$day['weekDay']]['events'][$element['PROPERTY_COURS_ID']] = [
                        'element' => $element,
                        'date' => $day
                    ];
                }
            }
        }

        return $arMonth;
    }



    public function fillMonthDays($arMonth, $obDate)
    {
        $period = $this->createPeriod($obDate);
        $days = $this->createDayPeriod($period);

        foreach ($days as $day){
            $nowDay = $objDateTime = new DateTime($day, "d.m.Y");
            $weekNum = $nowDay->format("W");
            $weekDay = $nowDay->format("w");
            if(is_array($arMonth[$weekNum][$weekDay])){
                $arMonth[$weekNum][$weekDay]['day'] = $nowDay->format("d");
                $arMonth[$weekNum][$weekDay]['date'] = $nowDay->format("d.m.Y");
            }
        }

        return $arMonth;
    }


    public function createVerticalCal($obDate){

        $startMonth = new DateTime($obDate->format("Y-m-01 00:00:00"), "Y-m-d H:i:s");
        $nowMonth = $startMonth;

        $arWeekDay = [
            1 => [],
            2 => [],
            3 => [],
            4 => [],
            5 => [],
            6 => [],
            0 => [],
        ];

        $arWeekNum  = [
            $nowMonth->format('W') => ['events' => []]
        ];

        for($i = 1; $i <= 5; $i++){
            $arWeekNum[$nowMonth->add('1 week')->format('W')] = ['events' => []];
        }

        foreach ($arWeekDay as $dayKey => $day){
            $arWeekDay[$dayKey] = $arWeekNum;
        }

        return $arWeekDay;
    }


    public function fillVerticalElement($arMonth, $elments)
    {
        foreach ($elments as $element){

            $days = $element['DAYS'];
            unset($element['DAYS']);

            foreach ($days as $day){
                if(is_array($arMonth[$day['weekDay']][$day['weekNum']])){
                    $arMonth[$day['weekDay']][$day['weekNum']]['events'][$element['PROPERTY_COURS_ID']] = [
                        'element' => $element,
                        'date' => $day
                    ];
                }
            }

        }

        return $arMonth;
    }

    public function fillVerticalDays($arMonth, $obDate)
    {
        $period = $this->createPeriod($obDate);
        $days = $this->createDayPeriod($period);

        foreach ($days as $day){

            $nowDay = $objDateTime = new DateTime($day, "d.m.Y");
            $weekNum = $nowDay->format("W");
            $weekDay = $nowDay->format("w");
            if(is_array($arMonth[$weekDay][$weekNum])){
                $arMonth[$weekDay][$weekNum]['day'] = $nowDay->format("d");
                $arMonth[$weekDay][$weekNum]['date'] = $nowDay->format("d.m.Y");
            }
        }

        return $arMonth;
    }


    public function createDayPeriod($period)
    {
        $dayStart = $period['start'];
        $dayEnd = $period['end'];

        $arDays = [
            $dayStart->format("z") => $dayStart->format("d.m.Y")
        ];

        if($dayStart->getTimestamp() < $dayEnd->getTimestamp()){

            while($dayStart->format("z") != $dayEnd->format("z")){
                $dayStart->add('1 day');
                $arDays[$dayStart->format("z")] = $dayStart->format("d.m.Y");
            }

        }

        return $arDays;
    }


    public function getLearnType(){
        $obLearnType = CIBlockPropertyEnum::GetList(array(), array('IBLOCK_ID' => $this->arParams["IBLOCKS_COURS"], "CODE" => 'COLOR'));
        $fields = [];
        while ($learnType = $obLearnType->GetNext()){
            $fields[$learnType["ID"]] = $learnType["XML_ID"];

        }
        $this->learnType = $fields;
    }


    public function createCalendar($obDate)
    {
        $period = $this->createPeriod($obDate);

        $elements = $this->getEvents($period);

        $elements = $this->createElementsDays($elements);

        return $elements;
    }


    public function createPeriod($obDate)
    {
        $periodStart = new DateTime($obDate->format("Y-m-01 00:00:00"), "Y-m-d H:i:s");
        $periodStart->add("- 1 months");

        $periodEnd = new DateTime($obDate->format("Y-m-01 00:00:00"), "Y-m-d H:i:s");
        $periodEnd->add("2 months");

        return ['start' => $periodStart, 'end' => $periodEnd];
    }


    public function getEvents($period)
    {
        $dateStart = $period['start']->format("Y-m-d");
        $dateEnd = $period['end']->format("Y-m-d");


        $arSelect = [
            "NAME",
            "ID",
            "PREVIEW_TEXT",
            "PROPERTY_COURS.PROPERTY_SHORT_NAME",
            "PROPERTY_COLOR",
            "PROPERTY_DATE",
            "PROPERTY_COURS.NAME",
            "PROPERTY_COURS.ID",
            "PROPERTY_COURS.PREVIEW_TEXT",
            "PROPERTY_COURS.PROPERTY_DAY_COUNT",
            "PROPERTY_COURS.PROPERTY_COLOR",
            "PROPERTY_TEACHER.PREVIEW_PICTURE",
            "PROPERTY_TEACHER.PREVIEW_TEXT",
        ];
        $filter = [
            'IBLOCK_ID' => $this->arParams["IBLOCKS"],
            "ACTIVE"=>"Y",
            "><PROPERTY_DATE" => [$dateStart, $dateEnd],
        ];

        $res = CIBlockElement::GetList(['PROPERTY_DATE' => 'ASC'], $filter, false, false, $arSelect);

        $elements = [];

        while($arResr = $res->fetch()){
            $elements[$arResr["ID"]] = $arResr;
            $elements[$arResr["ID"]]["BG_COLOR"] = $this->learnType[$arResr["PROPERTY_COURS_PROPERTY_COLOR_ENUM_ID"]];
        }

        return $elements;
    }


    public function createElementsDays($elements)
    {

        foreach ($elements as $elKey => $element){

            $elements[$elKey]['DAYS'] = $this->createElementDay($element);

        }

        return $elements;

    }


    public function createElementDay($element)
    {

        $dayCount = $element["PROPERTY_COURS_PROPERTY_DAY_COUNT_VALUE"];
        $dayNext =  new DateTime($element["PROPERTY_DATE_VALUE"], "d.m.Y H:i:s");

        $arDays = [
            [
                'weekNum' =>$dayNext->format("W"),
                'weekDay' =>$dayNext->format("w"),
                'day' => $dayNext->format("d"),
                'month' => $dayNext->format("m"),
                'time' => $dayNext->format("H:i"),
            ]
        ];

        if((int)$dayCount >= 1){
            for($i = 2; $i <= (int)$dayCount; $i++){
                $dayNext->add("1 day");
                $arDays[] = [
                    'weekNum' =>$dayNext->format("W"),
                    'weekDay' =>$dayNext->format("w"),
                    'day' => $dayNext->format("d"),
                    'month' => $dayNext->format("m"),
                    'time' => $dayNext->format("H:i"),
                ];
            }
        }

        return $arDays;
    }


    public function backup()
    {
/*        if($this->checkModules()){
            $cache = Cache::createInstance();
            global $USER;
            if($USER->IsAdmin() && $_GET['clear_cache'] === 'Y'){
                $cache->clean('serv_calc_main_cached');
            }
            if ($cache->initCache($this->arParams['CACHE_TIME'], "serv_calc_main_cached")) {
                $this->arResult = $cache->getVars();
            }
            elseif ($cache->startDataCache()) {

                $arSelect = Array("NAME", "CODE", "PROPERTY_PRICE", "PROPERTY_TYPE", "PROPERTY_COEFFICIENT");
                $arFilter = Array("IBLOCK_ID"=>$this->arParams['IBLOCKS'], "ACTIVE"=>"Y");
                $res = CIBlockElement::GetList(Array(), $arFilter, false, false, $arSelect);
                while($arResr = $res->fetch()){}
                $cache->endDataCache($this->arResult); // записываем в кеш
            }
            $this->includeComponentTemplate();
        }*/
    }

}
?>