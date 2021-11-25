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
if (count($courses)) {
    $rsElement = CIBlockElement::GetList([], ['=ID' => array_keys($courses)], false, false, ['ID', 'DETAIL_PAGE_URL']);
    while ($course = $rsElement->GetNext()) {
        $arResult["ELEMENTS"][$courses[$course['ID']]]['PROPERTY_COURS_DETAIL_PAGE_URL'] = $course['DETAIL_PAGE_URL'];
    }
}
