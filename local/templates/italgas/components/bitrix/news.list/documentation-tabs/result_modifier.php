<?php
if (isset($arResult['ITEMS']) && !empty($arResult['ITEMS'])) {
    $arSections = array();
        $obSections = CIBlockSection::GetList(
                array('SORT' => 'ASC'),
                array('IBLOCK_ID' => $arParams['IBLOCK_ID']),
                false,
                array(),
                false,
        );
        while($res = $obSections->GetNext())
            $arSections[] = $res;
        
    $arResult['SECTIONS'] = $arSections;
}