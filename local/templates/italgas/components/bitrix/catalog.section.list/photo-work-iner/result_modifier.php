<?php
if (isset($arResult['SECTION'])) {
    $arFilter = array('IBLOCK_ID' => $arParams['IBLOCK_ID'], 'ID' => $arResult['SECTION']['ID']);
    $rsSections = CIBlockSection::GetList(
        Array(),
        $arFilter,
        false,
        Array('UF_*')
    );
    $arResult['SECTION']['PROPERTIES'] = Array();
    $arResult['SECTION']['PROPERTIES'] = $rsSections->GetNext();
}