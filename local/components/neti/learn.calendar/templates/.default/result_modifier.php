<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$courses = [];
foreach ($arResult["ELEMENTS"] as &$element) {
    if ($element['PROPERTY_TEACHER_PREVIEW_PICTURE']) {
        $element['PROPERTY_TEACHER_PREVIEW_PICTURE'] = CFile::ResizeImageGet($element['PROPERTY_TEACHER_PREVIEW_PICTURE'], ['width'=>150, 'height'=>150], BX_RESIZE_IMAGE_PROPORTIONAL, true);
    }
    if ($element['PROPERTY_COURS_ID']) {
        $courses[$element['PROPERTY_COURS_ID']] = $element['ID'];
    }
}

$colors = [
    'Желтый' => 'blue',
    'Красный' => 'red',
    'Оранжевый' => 'orange',
    'Зеленый' => 'green',    
];
$arResult['courses'] = [];
$rsElement = CIBlockElement::GetList([], ['=ACTIVE' => 'Y', 'IBLOCK_ID' => IB_COURSES_ID], false, false, ['ID', 'DETAIL_PAGE_URL', 'PROPERTY_COLOR', 'PROPERTY_DAY_COUNT']);
while ($course = $rsElement->GetNext()) {
    if ($course['PROPERTY_DAY_COUNT_VALUE']) {
        if ($course['PROPERTY_DAY_COUNT_VALUE'] % 7) {
            $course['durations'] = 'day' . ($course['PROPERTY_DAY_COUNT_VALUE'] == 1 ? '' : $course['PROPERTY_DAY_COUNT_VALUE']);
        } else {
            $course['durations'] = 'week' . ($course['PROPERTY_DAY_COUNT_VALUE'] / 7 == 1 ? '' : $course['PROPERTY_DAY_COUNT_VALUE'] / 7);
        }
    }
    if ($course['PROPERTY_COLOR_VALUE']) {
        $course['color'] = $colors['Желтый'];
        if (isset($colors[$course['PROPERTY_COLOR_VALUE']])) {
            $course['color'] = $colors[$course['PROPERTY_COLOR_VALUE']];
        }
    }
    $arResult['courses'][$course['ID']] = $course;
    if (isset($courses[$course['ID']])) {
        $arResult["ELEMENTS"][$courses[$course['ID']]]['PROPERTY_COURS_DETAIL_PAGE_URL'] = $course['DETAIL_PAGE_URL'];
    }
}
