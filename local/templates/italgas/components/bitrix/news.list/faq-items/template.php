<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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
<?foreach ($arResult['SECTIONS'] as $section):
    $arSectionItems = array_filter(
        $arResult['ITEMS'],
        function ($item) use ($section) {
            return $item['IBLOCK_SECTION_ID'] == $section['ID'];
        });
?>
    <h3 class="mb-m"><?=$section['NAME'];?></h3>
    <?foreach ($arSectionItems as $sectionItem):?>
    <div class="dropdown js-dropdown" data-aos="fade-in" data-aos-easing="ease-out">
        <div class="dropdown__top js-dropdown-button">
            <div class="g-row g-row_middle">
                <div class="g-col g-col_full">
                    <div class="h4">
                        <?=$sectionItem['NAME'];?>
                    </div>
                    <div class="h6 text-grey">
                        <?=$sectionItem['PREVIEW_TEXT'];?>
                    </div>
                </div>
                <div class="g-col">
                    <div class="dropdown__icon">
                    </div>
                </div>
            </div>
        </div>

        <div class="dropdown__block js-dropdown-block">
            <?=$sectionItem['DETAIL_TEXT'];?>
        </div>
    </div>
    <?endforeach;?>
<?endforeach;?>

