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

$WeekNames = [
    1 => 'ПН.',
    2 => 'ВТ.',
    3 => 'СР.',
    4 => 'ЧТ.',
    5 => 'ПТ.',
    6 => 'СБ.',
    0 => 'ВС.',
];

$learnTypeClass = [
    7 => 'week',
    14 => 'two_week',
    2 => 'two_day',
    1 => 'day'
];
?>
<pre>
    <? //var_dump($arResult); ?>
</pre>
<div class="mb-l calendar-top">
    <div class="g-row g-row_m-wrap g-row_between">
        <div class="g-col g-col_full g-col_m-50">
            <div class="form__wrapper js-input-wrapper calendar__select_month mb-m">
                <div class="form-select form-select_large form-select_simple">
                    <select name="month" class="js-select js-calendar-month">
                        <option value="2" selected><?=$arResult["CALENDAR_MONTH_PAGEN"]["prev"]["name"];?></option>
                        <option value="3"><?=$arResult["CALENDAR_CUR_MONTH"]?></option>
                        <option value="4"><?=$arResult["CALENDAR_MONTH_PAGEN"]["next"]["name"];?></option>
                    </select>
                    <div class="form-select__dropdown js-select-dropdown"></div>
                </div>
            </div>
        </div><!-- /g-col -->
        <div class="g-col g-col_m-50">
            <div class="form__wrapper js-input-wrapper calendar__select_courses mb-m">
                <div class="form-select form-select_simple">
                    <select name="courses" class="js-select js-calendar-courses">
                        <option value="all" selected>Все курсы</option>
                        <option value="red">Красные</option>
                        <option value="blue">Синие</option>
                        <option value="green">Зеленые</option>
                        <option value="orange">Оранжевые</option>
                    </select>
                    <div class="form-select__dropdown js-select-dropdown"></div>
                </div>
            </div>
        </div><!-- /g-col -->
        <div class="g-col g-col_m-100">
            <div class="calendar-rules mb-m">
                <div class="calendar-rules__item">
                    <div class="calendar-rules__button calendar-rules__button_prev <!--js-calendar-prev-->">
                        <span class="calendar-rules__icon">
                            <a href="<?=$APPLICATION->GetCurPageParam("date={$arResult["CALENDAR_MONTH_PAGEN"]["prev"]["date"]}", array("date"));?>" class="calendar-events-pagination-prev">
                                <svg>
                                    <use xlink:href="#icon-arrow"></use>
                                </svg>
                            </a>
                        </span>
                    </div>
                </div><!-- /calendar-rules__item -->
                <div class="calendar-rules__item">
                    <div class="calendar-rules__button calendar-rules__button_next <!--js-calendar-next-->">
                        <span class="calendar-rules__icon">
                            <a href="<?=$APPLICATION->GetCurPageParam("date={$arResult["CALENDAR_MONTH_PAGEN"]["next"]["date"]}", array("date"));?>" class="calendar-events-pagination-next">
                                <svg>
                                    <use xlink:href="#icon-arrow"></use>
                                </svg>
                            </a>
                        </span>
                    </div>
                </div><!-- /calendar-rules__item -->
            </div>
        </div><!-- /g-col -->
    </div>
</div>
<div class="calendar__slider js-calendar-slider">
    <div class="js-calendar-wrapper calendar__wrapper">
        <? foreach ($arResult["CALENDAR"] as $weekDaysKey => $weekDays): ?>

            <? foreach ($weekDays as $key => $day): ?>
                <div class="calendar__col js-calendar-start" data-month='2'>
                    <div class="calendar__day">
                        <?= $WeekNames[$key]; ?><br><?= $day['day'] ?>
                    </div>
                    <? $mass = explode(" ", $day['events'][118]['element']['PROPERTY_DATE_VALUE']); ?>
                    <? $mass1 = explode(" ", $day['events'][119]['element']['PROPERTY_DATE_VALUE']); ?>
                    <? $mass2 = explode(" ", $day['events'][120]['element']['PROPERTY_DATE_VALUE']); ?>
                    <? $mass3 = explode(" ", $day['events'][121]['element']['PROPERTY_DATE_VALUE']); ?>
                    <div class="calendar__part">
                        <?if($day['events'][118]):?>
                            <? if ($mass[0] == $day['date']): ?>
                                <div class="calendar__event calendar__event_week calendar__event_blue js-calendar-event js-popup-link"
                                     data-link="event1" data-courses="blue"
                                     onclick="getPopupCourse(118);">
                                    <?if (!empty($day['events'][118]['element']['PROPERTY_COURS_PROPERTY_SHORT_NAME_VALUE'])):?>
                                        <div class="calendar__name"><?= $day['events'][118]['element']['PROPERTY_COURS_PROPERTY_SHORT_NAME_VALUE'] ?></div>
                                        <div class="calendar__help"><?= $day['events'][118]['element']['PROPERTY_COURS_NAME'] ?></div>
                                    <?else:?>
                                        <div class="calendar__name"><?= $day['events'][118]['element']['PROPERTY_COURS_NAME'] ?></div>
                                    <?endif;?>
                                </div>
                            <?endif;?>
                        <?endif;?>
                    </div>
                    <div class="calendar__part">
                        <?if($day['events'][119]):?>
                            <? if ($mass1[0] == $day['date']): ?>
                                <div class="calendar__event calendar__event_week2 calendar__event_red js-calendar-event js-popup-link"
                                     data-link="event1" data-courses="red"
                                     onclick="getPopupCourse(119);">
                                    <?if (!empty($day['events'][119]['element']['PROPERTY_COURS_PROPERTY_SHORT_NAME_VALUE'])):?>
                                        <div class="calendar__name"><?= $day['events'][119]['element']['PROPERTY_COURS_PROPERTY_SHORT_NAME_VALUE'] ?></div>
                                        <div class="calendar__help"><?= $day['events'][119]['element']['PROPERTY_COURS_NAME'] ?></div>
                                    <?else:?>
                                        <div class="calendar__name"><?= $day['events'][119]['element']['PROPERTY_COURS_NAME'] ?></div>
                                    <?endif;?>
                                </div>
                            <?endif;?>
                        <?endif;?>
                    </div>
                    <div class="calendar__part">
                        <?if($day['events'][120]):?>
                            <? if ($mass2[0] == $day['date']): ?>
                                <div class="calendar__event calendar__event_day2 calendar__event_orange js-calendar-event js-popup-link"
                                     data-link="event1" data-courses="orange"
                                     onclick="getPopupCourse(120);">
                                    <?if (!empty($day['events'][120]['element']['PROPERTY_COURS_PROPERTY_SHORT_NAME_VALUE'])):?>
                                        <div class="calendar__name"><?= $day['events'][120]['element']['PROPERTY_COURS_PROPERTY_SHORT_NAME_VALUE'] ?></div>
                                        <div class="calendar__help"><?= $day['events'][120]['element']['PROPERTY_COURS_NAME'] ?></div>
                                    <?else:?>
                                        <div class="calendar__name"><?= $day['events'][120]['element']['PROPERTY_COURS_NAME'] ?></div>
                                    <?endif;?>
                                </div>
                            <?endif;?>
                        <?endif;?>
                    </div>
                    <div class="calendar__part">
                        <?if($day['events'][121]):?>
                            <? if ($mass3[0] == $day['date']): ?>
                                <div class="calendar__event calendar__event_day2 calendar__event_green js-calendar-event js-popup-link"
                                     data-link="event1" data-courses="green"
                                     onclick="getPopupCourse(121);">
                                    <?if (!empty($day['events'][121]['element']['PROPERTY_COURS_PROPERTY_SHORT_NAME_VALUE'])):?>
                                        <div class="calendar__name"><?= $day['events'][121]['element']['PROPERTY_COURS_PROPERTY_SHORT_NAME_VALUE'] ?></div>
                                        <div class="calendar__help"><?= $day['events'][121]['element']['PROPERTY_COURS_NAME'] ?></div>
                                    <?else:?>
                                        <div class="calendar__name"><?= $day['events'][121]['element']['PROPERTY_COURS_NAME'] ?></div>
                                    <?endif;?>
                                </div>
                            <?endif;?>
                        <?endif;?>
                    </div>
                </div><!-- /calendar__col -->
            <? endforeach; ?>
        <? endforeach; ?>
    </div>
</div>
<? /*
<div class="calendar-events-header-month mt-30">
    <h4><?=$arResult["CALENDAR_CUR_MONTH"]?></h4>
</div>
<div style="" class="calendar-events">


    <div style="" class="calendar-events_body">

        <?foreach ($arResult["CALENDAR_VERTICAL"] as $weekDaysKey=>$weekDays):?>

            <div class="calendar-events_week-day">

                <div class="calendar-events_day_header"><?=$WeekNames[$weekDaysKey];?></div>

                <?foreach ($weekDays as $day):?>

                    <div class="calendar-events_day">

                        <div class="calendar-events_event_day"><?=$day['day']?></div>

                        <?foreach ($day['events'] as $element):?>

                            <div class="calendar-events_event" style="background-color: <?=$element['element']["BG_COLOR"]?>;">
                                <a href="<?=$arParams["FOLDER"]?><?=$element['element']['PROPERTY_COURS_ID']?>/">
                                    <?=$element['date']['time']?>
                                    <?=$element['element']['PROPERTY_COURS_NAME']?>
                                </a>
                            </div>

                        <?endforeach;?>

                    </div>

                <?endforeach;?>

            </div>

        <?endforeach;?>
    </div>
</div>


<div class="calendar-events-mobile swiper-container">

    <div class="calendar-events-mobile_body swiper-wrapper">

        <?foreach ($arResult["CALENDAR"] as $keyRow=>$row):?>

            <?
                $days[$keyRow] = [];
            ?>

            <div class="calendar-events-mobile_week-day swiper-slide">

                <?foreach ($row as $keyColumn=>$column):?>
                    <div class="calendar-events-mobile_day">

                        <?$days[$keyRow][] = $column['day'];?>

                        <div class="calendar-events-mobile_head_event">
                            <?=$WeekNames[$keyColumn]?>
                        </div>

                        <div class="calendar-events-mobile_eements_event">
                            <div class="calendar-events_event_day"><?=$column['day']?></div>

                            <?foreach ($column['events'] as $event):?>

                                <div class="calendar-events-mobile_event" style="background-color: <?=$event['element']["BG_COLOR"]?>;">
                                    <a href="<?=$arParams["FOLDER"]?><?=$event['element']['PROPERTY_COURS_ID']?>/">
                                        <?=$event['date']['time']?>
                                        <?=$event['element']['PROPERTY_COURS_NAME']?>
                                    </a>
                                </div>

                            <?endforeach;?>
                        </div>

                    </div>
                <?endforeach;?>

            </div>
        <?endforeach;?>

    </div>
    <div class="swiper-scrollbar"></div>
    <div class="swiper-pagination"></div>

</div>

<div class="calendar-events-pagination h4">
    <a href="<?=$APPLICATION->GetCurPageParam("date={$arResult["CALENDAR_MONTH_PAGEN"]["prev"]["date"]}", array("date"));?>" class="calendar-events-pagination-prev"> < <?=$arResult["CALENDAR_MONTH_PAGEN"]["prev"]["name"];?></a>
    <a href="<?=$APPLICATION->GetCurPageParam("date={$arResult["CALENDAR_MONTH_PAGEN"]["next"]["date"]}", array("date"));?>" class="calendar-events-pagination-next"><?=$arResult["CALENDAR_MONTH_PAGEN"]["next"]["name"];?> > </a>
</div>

<script>

    var pagen = <?=CUtil::PhpToJSObject($arResult["CALENDAR_WEEK_PAGEN"], false, true)?>;
    var swiper = new Swiper('.swiper-container', {
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
            renderBullet: function (index, className) {
                return '<span class="' + className + '">' + (pagen[index].start) + ' - ' + (pagen[index].end) + '</span>';
            },
        },
        scrollbar: {
            el: '.swiper-scrollbar',
            hide: false,
        },
    });
</script>*/ ?>
