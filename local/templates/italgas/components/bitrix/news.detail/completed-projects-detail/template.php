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

?>
<pre>
    <?//var_dump($arResult); ?>
</pre>
<div class="pt-xx">
    <div class="content">
        <div class="mb-m h2">
            <?=$arResult["NAME"]?>
        </div>
        <?if (isset($arResult['PROPERTIES']['FEATURES'])):?>
        <div class="mb-xxl">
            <div class="g-row g-row_wrap">
                <?foreach ($arResult['PROPERTIES']['FEATURES']['VALUE'] as $feature):?>
                <div class="g-col g-col_50 g-col_m-100">
                    <div class="border-block__wrapper">
                        <div class="border-block">
                            <div class="h6">
                                <?=$feature;?>
                            </div>
                        </div>
                    </div>
                </div><!-- /g-col -->
                <?endforeach;?>
            </div>
        </div>
        <?endif;?>
        <div class="pb-xxl border-bottom">
            <div class="g-row g-row_wrap">
                <?if(!empty($arResult["PROPERTIES"]["IMAGES"]["VALUE"])):?>
                <div class="g-col g-col_50 g-col_m-100">
                    <div class="project-view">
                        <div class="project-slider js-project-slider slider">
                            <?
                            $arImages = [];
                            foreach ($arResult["PROPERTIES"]["IMAGES"]["VALUE"] as $key => $image){
                                $arImages[$key]['SRC'] = CFile::ResizeImageGet(
                                    $image,
                                    array('width'=>640, 'height'=>410),
                                    BX_RESIZE_IMAGE_EXACT,
                                    true
                                )['src'];
                                $arImages[$key]['DESC'] = $arResult["PROPERTIES"]["IMAGES"]["DESCRIPTION"][$key];
                                $arImages[$key]['RESIZE_SRC'] = CFile::ResizeImageGet(
                                        $image,
                                        array('width'=>200, 'height'=>140),
                                        BX_RESIZE_IMAGE_EXACT,
                                        true
                                )['src'];
                            }
                            ?>
                            <?foreach ($arImages as $image):?>
                            <div class="slider__item">
                                <img src="<?=$image['SRC']?>" alt="project">
                            </div>
                            <?endforeach;?>
                        </div>

                        <div class="project-preview g-row g-row_wrap g-row_narrow">
                            <? $i = 0;
                            foreach ($arImages as $image):?>

                            <div class="g-col g-col_20">
                                <div class="project-preview__image js-project-preview" data-slide="<?=$i;?>">
                                    <img src="<?=$image['RESIZE_SRC']?>" alt="project">
                                </div>
                            </div><!-- /g-col -->
                            <?$i++;?>
                            <?endforeach;?>

                        </div>
                    </div>
                </div><!-- /g-col -->
                <?else:?>
                    <?if (!empty($arResult["DETAIL_PICTURE"])):?>
                        <figure data-aos="fade-up" data-aos-easing="ease-in">
                            <img src="<?=$arResult["DETAIL_PICTURE"]["SRC"]?>" alt="universal">
                        </figure>
                    <?endif;?>
                <?endif;?>
                <div class="g-col g-col_50 g-col_m-100">
                    <div class="project-info h6">
                        <?=$arResult['DETAIL_TEXT']; ?>
                        <!--<div class="mb-l">
                            <h3>Базовые показатели</h3>
                            <p>
                                Средний расход топлива в стандартном режиме нагрузки: 40 (куб.м./100 км.)
                            </p>
                            <p>
                                Базовый объем газа в штатных баллонах, общий / полезный: 236/188,8 (куб.м.) (баллоны 8 шт. х
                                118 л.)
                            </p>
                            <p>
                                Пробег автомобиля на полезном объеме газа (расчетные данные): 472 (км)
                            </p>
                        </div>
                        <div class="mb-l">
                            <h3>С дополнительной кассетой баллонов</h3>
                            <p>
                                Объем газа в дополнительной кассете баллонов: 150 (куб.м.) (баллоны 4 шт. х 150 л.)
                            </p>
                            <p>
                                Всего объем газа в штатных и доп. баллонах, общий/ полезный: 386/308,8 (куб.м.)
                            </p>
                            <p>
                                Расчетные данные пробега автомобиля с КЗК: 790 (км)
                            </p>
                        </div>
                        <h3>Основные компоненты КЗК ITALGAS</h3>
                        <ul>
                            <li>баллон КПГ-1 150 л., 360/1760 мм., Vitkovice;</li>
                            <li>вентиль автоматический баллонный OMB ORION (Италия);</li>
                            <li>вентиль магистральный EMER VALC608 (Италия);</li>
                            <li>вентиль заправочный OMB (Италия);</li>
                            <li>манометр метан CNGAUGE ECE R110;</li>
                            <li>фильтр высокого давления Valtek 99 (Италия);</li>
                            <li>тройник для газовой трубки EMER;</li>
                            <li>комплект удлинения электропроводки и пневматики</li>
                        </ul>-->
                    </div>

                </div><!-- /g-col -->
            </div>
        </div>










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
