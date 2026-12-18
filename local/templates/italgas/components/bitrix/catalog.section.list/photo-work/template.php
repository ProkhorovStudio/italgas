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

<div class="g-row g-row_wrap g-row_s-narrow">
    <?foreach ($arResult["SECTIONS"] as $section):?>
        <div class="g-col g-col_25 g-col_t-33 g-col_m-50">
            <a class="photo" data-aos="fade-up" data-aos-easing="ease-out" href="<?=$section["SECTION_PAGE_URL"]?>">
                <span class="photo__wrapper">
                    <img src="<?=$section["PICTURE"]["SRC"]?>" alt="photo">
                </span>
            </a>
        </div>
    <?endforeach;?>
</div>

