<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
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
?>



<? foreach ($arResult["ITEMS"] as $arItem): ?>
    <?
    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
    ?>
    <div class="g-col g-col_25 g-col_l-auto">
        <a href="<?=$arItem['DETAIL_PAGE_URL']; ?>" class="course-card">
            <span class="course-card__name"><? echo $arItem["NAME"] ?></span>
            
            <span class="course-card__date"><?=$arItem["PROPERTIES"]['ATT_DATES']['VALUE']?></span>

            <span class="course-card__icon">
                <svg>
                    <use xlink:href="#icon-doc"></use>
                </svg>
            </span>
        </a>
    </div>
<? endforeach; ?>
