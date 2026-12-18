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
if (isset($arResult['SECTION']['PROPERTIES']['UF_PAGE_DESC']))
    $APPLICATION->AddViewContent('page_desc', $arResult['SECTION']['PROPERTIES']['UF_PAGE_DESC']);
?>

<div class="work-photos">
    <?foreach ($arResult["SECTIONS"] as $section):
        $section["RESIZED_PICTURE"] = CFile::ResizeImageGet(
                $section["PICTURE"],
                array('width'=>180, 'height'=>100),
                BX_RESIZE_IMAGE_EXACT
        );
        ?>
        <div class="work-photos-item">
            <a href="<?=$section["SECTION_PAGE_URL"]?>">
                <div class="work-photos-img"><img src="<?=$section["RESIZED_PICTURE"]["src"]?>" alt=""></div>
                <div class="work-photos-name h4"><?=$section['NAME']?></div>
            </a>
        </div>
    <?endforeach;?>
</div>

