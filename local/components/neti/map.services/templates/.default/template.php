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

use Bitrix\Main\Localization\Loc;
CJSCore::Init(array("ajax"));
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet"/>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
<? ob_start(); ?>
<div class="placemark__wrapper">
        <button class="placemark__balloon-close js-map-balloon-close">
            <svg>
                <use xlink:href="#icon-close"></use>
            </svg>
        </button>
    <div class="placemark__content">
        <div class="img_wrap [if properties.image]fullimage[endif]">
            <img src="$[properties.image]" class="placemarker_image">
        </div>
        <div class="cnt_wrap">
            <div class="placemark__title_new">$[properties.name]</div>
            [if properties.type_text]
                <div class="types">
                    $[properties.type_text]
                </div>
            [endif]
            [if properties.address]
            <div class="placemark__row adress_row">
                 <div class="placemark__item">
                    <span class="placemark__text">$[properties.address]</span></div>
            </div>
            [endif]
            [if properties.phone]
            <div class="placemark__row phone_row">
                <div class="placemark__item"><a class="placemark__text phone_link" href="tel:$[properties.phone_link]">$[properties.phone]</a></div>
            </div>
            [endif]

            <?/*[if properties.site]
            <div class="placemark__row">
                <a class="button button--medium" href="$[properties.site_link]">
                    <?= Loc::GetMessage("SITE_LINK_PAGE") ?>
                </a>
            </div>
            [endif]
            */?>
            [if properties.site_page]
            <div class="placemark__row">
                <a class="link_site_page" href="$[properties.site_page]">
                    <?= Loc::GetMessage("SITE_LINK_PAGE") ?>
                </a>
            </div>
            [endif]
        </div>
    </div>


</div>
<? $balloonContentLayout = trim(ob_get_clean());?>

<div class="form map-sorting mb-m">
    <div class="g-row g-row_middle g-row_l-wrap">
        <div class="g-col g-col_l-33 g-col_t-100">
            <div class="text-nowrap h1 map-sorting__title">Дилерская сеть</div>
        </div>
        <div class="g-col g-col_full map-sorting__select g-col_l-66 g-col_t-100">
            <div class="form__wrapper js-input-wrapper">
                <label class="form__label js-input-label"> <!--Выберите город--> </label>
                <div class="form-select">
                    <select name="searchtext" class=" js-regions" data-placeholder="Выберите город">


                        <option value="0">Все города</option>
                        <? foreach ($arResult["REGIONS_SELECT"] as $keyType => $region): ?>
                            <option value="<?= $keyType ?>"
                                    data-office-type="<?=join(',', $region['OFFICE_TYPE']);?>">
                                    <?=$region['NAME']?>
                             </option>
                        <? endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        <? foreach ($arResult['TYPE_POINT_LIST'] as $keyType => $type): ?>
            <div class="g-col g-col_l-33 g-col_s-100">
                <div class="form__wrapper">
                    <label class="form-checkbox filter-block__button-pre-filtr-block__element">
                        <input class = "js-office-type" name="type-point-<?= $keyType ?>" id="type-point-<?= $keyType ?>" type="checkbox"
                               data-value="<?= $keyType ?>" <?= in_array($keyType, $arParams["OFFICE_TYPE"]) ? 'checked' : ''; ?>>

                        <span class="form-checkbox__wrapper">
                        <span class="form-checkbox__icon">
                            <svg>
                                <use xlink:href="#icon-check"></use>
                            </svg>
                        </span>
                        <span class="form-checkbox__text"><?= $type ?></span>
                    </span>
                    </label>
                </div>
            </div>
        <? endforeach; ?>
        <!--<div class="g-col g-col_l-33 g-col_s-100">
            <div class="form__wrapper">
                <label class="form-checkbox">
                    <input name="lorry" type="checkbox">
                    <span class="form-checkbox__wrapper">
                        <span class="form-checkbox__icon">
                            <svg>
                                <use xlink:href="#icon-check"></use>
                            </svg>
                        </span>
                        <span class="form-checkbox__text">Грузовой автомобиль</span>
                    </span>
                </label>
            </div>
        </div>

        <div class="g-col g-col_l-33 g-col_s-100">
            <div class="form__wrapper">
                <label class="form-checkbox">
                    <input name="car" type="checkbox">
                    <span class="form-checkbox__wrapper">
                        <span class="form-checkbox__icon">
                            <svg>
                                <use xlink:href="#icon-check"></use>
                            </svg>
                        </span>
                        <span class="form-checkbox__text">Легковой автомобиль</span>
                    </span>
                </label>
            </div>
        </div>

        <div class="g-col g-col_l-33 g-col_s-100">
            <div class="form__wrapper">
                <label class="form-checkbox">
                    <input name="sales" type="checkbox">
                    <span class="form-checkbox__wrapper">
                        <span class="form-checkbox__icon">
                            <svg>
                                <use xlink:href="#icon-check"></use>
                            </svg>
                        </span>
                        <span class="form-checkbox__text">Продажа оборудования</span>
                    </span>
                </label>
            </div>
        </div>-->
    </div>
</div>

<script type="text/javascript">
    gMapInit.init(<?=CUtil::PhpToJSObject([
        'arParams' => $arParams,
        'pins' => $arResult['PINS'],
        'center' => $arResult['MAP_COORDINATES_CENTER'],
        'zoom' => 5,
        'needUpdateCenter' => $GLOBALS[$arParams['FILTER_NAME'] . '_SET_MAP_CENTER'] == 'Y' ? true : false,
        'mapSelector' => '#location-map',
        'clusterIcons' => $templateFolder . '/img/cluster.svg',
        'iconImageHref' => $templateFolder . '/img/italgas_map.svg',
        'balloonContentLayout' => $balloonContentLayout,
    ])?>);
</script>
<div id="location-map" class="map"></div>

<? /*
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

<? ob_start(); ?>
<div class="placemark__wrapper">
    <div class="placemark__header">
        <button class="placemark__balloon-close js-map-balloon-close"></button>
    </div>
    <h3 class="placemark__title">$[properties.name]</h3>
    <div class="placemark__content">
        [if properties.address]
        <div class="placemark__row">
            <svg width="18" height="18">
                <use xlink:href="<?= SITE_TEMPLATE_PATH ?>/icons/sprite.svg#place"></use>
            </svg>
            <div class="placemark__item">
                <span class="placemark__text">$[properties.address]</span></div>
        </div>
        [endif]
        [if properties.phone]
        <div class="placemark__row">
            <svg width="18" height="18">
                <use xlink:href="<?= SITE_TEMPLATE_PATH ?>/icons/sprite.svg#phone"></use>
            </svg>
            <div class="placemark__item"><span class="placemark__text">$[properties.phone]</span></div>
        </div>
        [endif]
        [if properties.phone_for_messaging_format_link]
        [if properties.telegram_for_messaging]
        <div class="placemark__row">
            <div class="messaging_wrapper" >
                <div class="messaging_icon_wrapper" >
                    <a href="viber://chat?number=$[properties.phone_for_messaging_format_link]">
                        <img width="18" src="<?= SITE_TEMPLATE_PATH ?>/images/icon-viber.png" height="18">
                    </a>
                    <a href="tg://resolve?domain=$[properties.telegram_for_messaging]">
                        <img width="18" src="<?= SITE_TEMPLATE_PATH ?>/images/icon-telegram.png" height="18">
                    </a>
                    <a href="https://wa.me/$[properties.phone_for_messaging_format_link]">
                        <img width="18" src="<?= SITE_TEMPLATE_PATH ?>/images/icon-whatsapp.png" height="18">
                    </a>

                </div>
                <div class="messaging_text_wrapper">
                    <div class="messaging_number" >
                        <span >$[properties.phone_for_messaging]</span>
                    </div>
                    <div class="messaging_text" >
                        <span >(только сообщения)</span>
                    </div>

                </div>
            </div>
        </div>
        [endif]
        [endif]
        [if properties.telegram]
        <div class="placemark__row">
            <img width="18" src="<?= SITE_TEMPLATE_PATH ?>/images/icon-telegram.png" height="18">
            <div class="placemark__item">
				<span class="placemark__text">
					<a class="addresses__tel" href="$[properties.telegram]">$[properties.telegram_name]</a>
				</span>
            </div>
        </div>
        [endif]
        [if properties.mode]
        <div class="placemark__row">
            <svg width="18" height="18">
                <use xlink:href="<?= SITE_TEMPLATE_PATH ?>/icons/sprite.svg#time"></use>
            </svg>
            <div class="placemark__item"><span class="placemark__text">$[properties.mode]</span></div>
        </div>
        [endif]
    </div>
    [if properties.detail_page]
    <div class="placemark__row">
        <a class="button button--medium" href="$[properties.detail_page]">
            <?= Loc::GetMessage("ON_SERVICE_PAGE") ?>
        </a>
    </div>
    [endif]
</div>
<? $balloonContentLayout = trim(ob_get_clean()); ?>

<div class="tabs-contact-point">
    <div class="filter-block">


        <div class="filter-block__button">
            <?foreach ($arResult['TYPE_POINT_LIST'] as $keyType=>$type):?>



                    <div class="filter-block__button-pre-filtr-block__element">
                        <input type="checkbox" name="type-point-<?=$keyType?>" id="type-point-<?=$keyType?>" data-value="<?=$keyType?>" <?=in_array($keyType, $arParams["OFFICE_TYPE"])?'checked':'';?>>
                        <label for="type-point-<?=$keyType?>"><?=$type?></label>
                    </div>
            <?endforeach;?>
        </div>

        <div class="filter-block__button-pre-filtr-region">
            <select class="js-regions" name="searchtext">
                <option value="0">Выберите город</option>
                <?foreach ($arResult["REGIONS"] as $keyType=>$type):?>
                    <option value="<?=$keyType?>"><?=$type?></option>
                <?endforeach;?>
            </select>
        </div>
    </div>
    <div class="tabs-contact-point__buttons">
        <div class="tabs-contact-point__button-map active">Карта</div>
        <div class="tabs-contact-point__button-list">Списком</div>
    </div>

    <div class="tabs-contact-point__map active">
        <div id="location-map" style="width: 100%; height: 604px;position: relative;"></div>
    </div>
    <div class="tabs-contact-point__list">
        <div class="filter-contacts-list">
            <?foreach ($arResult['ITEMS'] as $item):?>
                <div class="filter-contacts-list-item">
                    <div class="filter-contacts-list-item-title"><?=$item['NAME'];?></div>
                    <div class="filter-contacts-list-item-img">
                        <div class="filter-contacts-list-item-img-wrapper">
                            <img src="<?=CFile::GetPath($item['PROPERTIES']['PICTURES']['VALUE'])?>" alt="">
                        </div>
                    </div>
                    <div class="filter-contacts-list-item-info">
                        <div class="filter-contacts-list-item-info-address"><?=$item['PROPERTIES']['ADDRESS']['VALUE']?></div>
                        <div class="filter-contacts-list-item-info-phone">
                            <?foreach ($item['PROPERTIES']['PHONE']['VALUE'] as $phone):?>
                                <div class="tabs-contact-point__list-phone"><a href="tel:<?=$phone?>"><?=$phone?></a></div>
                            <?endforeach;?>
                        </div>
                    </div>
                    <div class="filter-contacts-list-item-icon"></div>
                </div>
            <?endforeach;?>
        </div>
    </div>
</div>

<script data-skip-moving=true src="https://api-maps.yandex.ru/2.1/?apikey=84691fab-0e6d-4a82-aeb8-8b731d60669d&lang=ru_RU" type="text/javascript"></script>

<script type="text/javascript">
  gMapInit.init(<?=CUtil::PhpToJSObject([
      'arParams'             => $arParams,
      'pins'                 => $arResult['PINS'],
      'center'               => $arResult['MAP_COORDINATES_CENTER'],
      'zoom'                 => 9,
      'needUpdateCenter'     => $GLOBALS[$arParams['FILTER_NAME'] . '_SET_MAP_CENTER'] == 'Y' ? true : false,
      'mapSelector'          => '#location-map',
      'clusterIcons'         => $templateFolder . '/img/cluster.svg',
      'iconImageHref'        => $templateFolder . '/img/icon-pin-1.svg',
      'balloonContentLayout' => $balloonContentLayout,
  ])?>);
</script>*/ ?>


<?
/* Бэкап всплывашки
 [if properties.phone_for_messaging_format_link]
            [if properties.telegram_for_messaging]
            <div class="placemark__row">
                <div class="messaging_wrapper" >
                    <div class="messaging_icon_wrapper" >
                        <a href="viber://chat?number=$[properties.phone_for_messaging_format_link]">
                            <img width="18" src="<?= SITE_TEMPLATE_PATH ?>/images/icon-viber.png" height="18">
                        </a>
                        <a href="tg://resolve?domain=$[properties.telegram_for_messaging]">
                            <img width="18" src="<?= SITE_TEMPLATE_PATH ?>/images/icon-telegram.png" height="18">
                        </a>
                        <a href="https://wa.me/$[properties.phone_for_messaging_format_link]">
                            <img width="18" src="<?= SITE_TEMPLATE_PATH ?>/images/icon-whatsapp.png" height="18">
                        </a>

                    </div>
                    <div class="messaging_text_wrapper">
                        <div class="messaging_number" >
                            <span >$[properties.phone_for_messaging]</span>
                        </div>
                        <div class="messaging_text" >
                            <span >(только сообщения)</span>
                        </div>

                    </div>
                </div>
            </div>
            [endif]
            [endif]
            [if properties.telegram]
            <div class="placemark__row">
                <img width="18" src="<?= SITE_TEMPLATE_PATH ?>/images/icon-telegram.png" height="18">
                <div class="placemark__item">
                    <span class="placemark__text">
                        <a class="addresses__tel" href="$[properties.telegram]">$[properties.telegram_name]</a>
                    </span>
                </div>
            </div>
            [endif]
            [if properties.mode]
            <div class="placemark__row">
                <svg width="18" height="18">
                    <use xlink:href="<?= SITE_TEMPLATE_PATH ?>/img/sprite.svg#time"></use>
                </svg>
                <div class="placemark__item"><span class="placemark__text">$[properties.mode]</span></div>
            </div>
            [endif]*/
