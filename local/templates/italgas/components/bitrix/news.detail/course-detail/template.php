<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
use Bitrix\Main\Type\DateTime;
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);

//$APPLICATION->AddViewContent('page_desc', $arResult['PROPERTIES']['PAGE_DESC']['VALUE']);
$this->SetViewTarget("page_desc");
echo($arResult['PROPERTIES']['PAGE_DESC']['VALUE']);
$this->EndViewTarget();

//$APPLICATION->AddViewContent('header-dynamic-button', 'Записаться на обучение');
$this->SetViewTarget("header-dynamic-button");
echo("Записаться на обучение");
$this->EndViewTarget();

//$APPLICATION->AddViewContent('header-button-script', $arResult['PROPERTIES']['FORM_SCRIPT']['VALUE']['TEXT']);


//$APPLICATION->AddViewContent('header-button-script', html_entity_decode($arResult['PROPERTIES']['FORM_SCRIPT']['VALUE']['TEXT']));
$this->SetViewTarget("header-button-script");
echo(html_entity_decode($arResult['PROPERTIES']['FORM_SCRIPT']['VALUE']['TEXT']));
$this->EndViewTarget();
?>

<div class="pt-xx">
    <div class="content">
        <div class="mb-l">
            <h2><?=$arResult["NAME"]?></h2>
        </div>
        <div class="mb-l">
            <?=$arResult["DETAIL_TEXT"]?>
        </div>
        <div class="mb-l">
            <? /*if(!empty($arResult["DETAIL_TEXT"])) {
                echo $arResult["DETAIL_TEXT"];
            }*/?>
        </div>
    </div>
</div>




