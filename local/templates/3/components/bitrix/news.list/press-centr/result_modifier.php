<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();


$dbResSect = CIBlockSection::GetList(
    Array("SORT"=>"ASC"),
    Array("IBLOCK_ID"=>$arParams['IBLOCK_ID'])
);
$arSections = [];
while($sectRes = $dbResSect->GetNext())
{
    $arSections[$sectRes['ID']] = $sectRes['NAME'];

}
foreach ($arResult['ITEMS'] as $key=>$item) {
$arResult['ITEMS'][$key]['PARENT_SECT_NAME'] = $arSections[$item['IBLOCK_SECTION_ID']];
}

