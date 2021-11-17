<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->SetViewTarget("page_desc");?>

<?$APPLICATION->IncludeComponent("bitrix:main.include","",Array(
        "AREA_FILE_SHOW" => "file",
        "AREA_FILE_SUFFIX" => "inc",
        "AREA_FILE_RECURSIVE" => "Y",
        "PATH" => $arParams["TEMPLATE_FOR_INC"],
        "EDIT_TEMPLATE" => ""
    )
);?>

<?$this->EndViewTarget();?>