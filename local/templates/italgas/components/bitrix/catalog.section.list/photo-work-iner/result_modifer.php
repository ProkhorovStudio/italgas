<?php
echo 'hello aas';
if (isset($arResult['SECTION'])) {
    $arFilter = array('IBLOCK_ID' => $arParams['IBLOCK_ID'], 'ID' => $arResult['SECTION']['ID']);
    $rsSections = CIBlockSection::GetList(
        Array(),
        $arFilter,
        Array('ID','UF_*')
    );
    $arResult['SECTION']['PROPERTIES'] = Array();
    while ($arSection = $rsSections->Fetch())
        $arResult['SECTION']['PROPERTIES'][] = $arSection;
}