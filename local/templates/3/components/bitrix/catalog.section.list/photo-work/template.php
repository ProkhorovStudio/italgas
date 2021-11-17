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
$this->setFrameMode(true);?>


<div class="work-photos">
    <?foreach ($arResult["SECTIONS"] as $section):?>
        <div class="work-photos-item">
            <a href="<?=$section["SECTION_PAGE_URL"]?>">
                <div class="work-photos-img"><img src="<?=$section["PICTURE"]["SRC"]?>" alt=""></div>
            </a>
        </div>
    <?endforeach;?>
</div>

