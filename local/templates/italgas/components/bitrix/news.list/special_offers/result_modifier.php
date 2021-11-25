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
/*foreach ($arResult['ITEMS'] as $key=>$item) {
    $arResult['ITEMS'][$key]['PARENT_SECT_NAME'] = $arSections[$item['IBLOCK_SECTION_ID']];
    if (is_array($item["PREVIEW_PICTURE"])) {
        $width = 410;
        $height = 440;
        $img = CFile::ResizeImageGet($item["PREVIEW_PICTURE"], array("width" => $width, "height" => $height), BX_RESIZE_IMAGE_PROPORTIONAL);
        $arResult["ITEMS"][$key]["PREVIEW_PICTURE"]["SRC"] = $img["src"];
        $arResult["ITEMS"][$key]["PREVIEW_PICTURE"]["WIDTH"] = $width;
        $arResult["ITEMS"][$key]["PREVIEW_PICTURE"]["HEIGHT"] = $height;
    }
}*/
