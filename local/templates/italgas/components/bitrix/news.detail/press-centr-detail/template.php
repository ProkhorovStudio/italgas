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

$templateData["page_desc"] = $arResult['PROPERTIES']['DESC_TITLE']['VALUE'];
?>

<div class="pt-x universal">
    <div class="content">
        <div class="news__info">
            <div class="news__date">
                <?
                $datePub = new DateTime($arResult["PROPERTIES"]["DATE"]["VALUE"], "d.m.Y");
                echo CIBlockFormatProperties::DateFormat("d F Y", $datePub->getTimestamp())
                ?>
            </div>

            <div class="news__theme"><a href="<?= $arResult['SECTION_URL']?>"><?=$arResult['PARENT_SECT_NAME']?></a></div>
        </div>
        <div class="mb-l">
            <h2>
                <?=$arResult["NAME"]?>
            </h2>
            <p>
                <?=$arResult["PREVIEW_TEXT"]?>
            </p>
            <?if (!empty($arResult["DETAIL_PICTURE"]["SRC"])):?>
                <figure data-aos="fade-up" data-aos-easing="ease-in">
                    <img src="<?=$arResult["DETAIL_PICTURE"]["SRC"]?>" alt="universal">
                </figure>
            <?endif;?>
        <?=$arResult['DETAIL_TEXT']; ?>
        </div>
        <?if(!empty($arResult["PROPERTIES"]["VIDEO_LINK"]['VALUE'])):?>
        <div class="mb-l">
            <h3>
                <?=$arResult['PROPERTIES']['TITLE_VIDEO']['VALUE']; ?>
            </h3>
            <figure data-aos="fade-up" data-aos-easing="ease-in">
                <div class="video">
                    <iframe width="560" height="315" src="<?=$arResult["PROPERTIES"]["VIDEO_LINK"]['VALUE']?>"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                </div>
                <figcaption><?=$arResult['PROPERTIES']['UNDER_VIDEO']['VALUE']; ?></figcaption>
            </figure>
        </div>
        <?endif;?>



<?/*
<div class="press-center-detail">

    <div class="press-center-detail_header-block">
<?//if(is_array($arResult["DETAIL_PICTURE"])):?><!--<img src="--><?//=$arResult["DETAIL_PICTURE"]["SRC"]?><!--" alt="">--><?//endif?>
        <div class="press-center-detail_date">
            <?
            $datePub = new DateTime($arResult["PROPERTIES"]["DATE"]["VALUE"], "d.m.Y");
            echo CIBlockFormatProperties::DateFormat("d F Y", $datePub->getTimestamp())
            ?>
        </div>
        <div class="press-center-detail_title"><h1><?=$arResult["NAME"]?></h1></div>
        <div class="press-center-detail_preview"><?=$arResult["PREVIEW_TEXT"]?></div>
    </div>

    <div class="press-center-detail-image">
        <a href="<?=$arResult["DETAIL_PICTURE"]["SRC"]?>" data-fancybox="gallery" data-caption="<?=$arResult["DETAIL_PICTURE"]['DESCRIPTION']?>">
            <img src="<?=$arResult["DETAIL_PICTURE"]["SRC"]?>" alt="" />
        </a>
    </div>

    <?if(!empty($arResult["PROPERTIES"]["IMAGES"]["VALUE"])):?>
        <div class="block-gallery">
            <?
            $arImages = [];
            foreach ($arResult["PROPERTIES"]["IMAGES"]["VALUE"] as $key => $image){
                $arImages[$key]['SRC'] = CFile::GetPath($image);
                $arImages[$key]['DESC'] = $arResult["PROPERTIES"]["IMAGES"]["DESCRIPTION"][$key];
            }
            ?>
            <?if(!empty($arResult["PROPERTIES"]["IMAGES"]["VALUE"])):?>
                <div class="swiper-container-detail gallery-top" style="width:100%;height: 400px;margin-left:auto;margin-right:auto;">
                    <div class="swiper-wrapper">
                        <?foreach ($arResult["PROPERTIES"]["IMAGES"]["VALUE"] as $image):?>
                            <div class="swiper-slide" style="background-image:url(<?=CFile::GetPath($image)?>);	background-size: cover;background-position: center;"></div>
                        <?endforeach;?>
                    </div>
                </div>
                <div class="swiper-container-detail gallery-thumbs" style="width:100%;height: 100px;margin-top: 10px">
                    <div class="swiper-wrapper">
                        <?foreach ($arResult["PROPERTIES"]["IMAGES"]["VALUE"] as $image):?>
                            <div class="swiper-slide" style="background-image:url(<?=CFile::GetPath($image)?>)"></div>
                        <?endforeach;?>
                    </div>
                </div>
                <script>
                    var galleryThumbs = new Swiper('.gallery-thumbs', {
                        spaceBetween: 10,
                        slidesPerView: 4,
                        freeMode: true,
                        watchSlidesVisibility: true,
                        watchSlidesProgress: true,
                    });
                    var galleryTop = new Swiper('.gallery-top', {
                        spaceBetween: 10,
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
                        thumbs: {
                            swiper: galleryThumbs
                        }
                    });
                </script>
            <?endif;?>
           <?foreach ($arImages as $photo):?>
                <a href="<?=$photo['SRC']?>" data-fancybox="gallery" data-caption="<?=$photo['DESC']?>">
                    <img src="<?=$photo['SRC']?>" alt="" />
                </a>
            <?endforeach;?>
        </div>
    <?endif;?>

    <div class="press-center-detail_detail-text">
        <?echo $arResult["DETAIL_TEXT"];?>
    </div>
</div>
*/?>
