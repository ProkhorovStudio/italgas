<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();



$rsParentSection = CIBlockSection::GetByID($arResult['IBLOCK_SECTION_ID']);

if($arRes = $rsParentSection->Fetch())
{
    $sectName = $arRes['NAME'];

}

$arResult['PARENT_SECT_NAME'] = $sectName;

/*$dbResSect = CIBlockSection::GetList(
    Array("SORT"=>"ASC"),
    Array("IBLOCK_ID"=>$arParams['IBLOCK_ID'])
);
$arSections = [];
while($sectRes = $dbResSect->GetNext())
{
    $arSections[$sectRes['ID']] = $sectRes['NAME'];

}

    $arResult['PARENT_SECT_NAME'] = $arSections[$item['IBLOCK_SECTION_ID']];*/
