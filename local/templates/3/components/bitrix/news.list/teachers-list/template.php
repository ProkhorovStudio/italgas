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

<div class="teachers-list">
    <div class="teachers-list-header h4">Наши преподаватели</div>
    <div class="teachers-list-items swiper-container-teacher">
        <div class="swiper-wrapper">
            <?foreach($arResult["ITEMS"] as $arItem):?>
            <?
            $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
            $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
            ?>
                <div class="teachers-list-item swiper-slide">
                    <div class="teachers-list-image">
                        <?if($arParams["DISPLAY_PICTURE"]!="N" && is_array($arItem["PREVIEW_PICTURE"])):?>
                            <img border="0" src="<?=$arItem["PREVIEW_PICTURE"]["SRC"]?>"/>
                        <?endif?>
                    </div>
                    <div class="teachers-list-title h5"><?echo $arItem["NAME"]?></div>
                    <div class="teachers-list-prev">
                        <?=$arItem["PREVIEW_TEXT"]?>
                    </div>
                </div>
            <?endforeach;?>
        </div>

    </div>
    <div class="swiper-scrollbar-teacher"></div>
</div>


<script>
    var swiperTeacher = new Swiper('.swiper-container-teacher', {
        scrollbar: {
            el: '.swiper-scrollbar-teacher',
            hide: false,
        },
        breakpoints: {
            550: {
                slidesPerView: 2,
                spaceBetween: 50,
            },
            1200: {
                slidesPerView: 3,
                spaceBetween: 50,
            },
        }
    });
</script>
