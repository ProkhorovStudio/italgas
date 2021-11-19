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
<div id="calendar">
    <div class="mb-l calendar-top">
        <div class="g-row g-row_m-wrap g-row_between">
            <div class="g-col g-col_full g-col_m-50">
                <div class="form__wrapper js-input-wrapper calendar__select_month mb-m">
                    <div class="form-select form-select_large form-select_simple">
                        <select name="month" class="js-select js-calendar-month">
                            <option value="2"><?=$arResult["CALENDAR_MONTH_PAGEN"]["prev"]["name"];?></option>
                            <option value="3" selected><?=$arResult["CALENDAR_CUR_MONTH"]?></option>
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
                                        data-link="event_info" data-courses="blue"
                                        v-on:click="getEventInfo(<?= $day['events'][118]['element']['ID'] ?>)">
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
                                        data-link="event_info" data-courses="red"
                                        v-on:click="getEventInfo(<?= $day['events'][119]['element']['ID'] ?>)">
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
                                        data-link="event_info" data-courses="orange"
                                        v-on:click="getEventInfo(<?= $day['events'][120]['element']['ID'] ?>)">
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
                                        data-link="event_info" data-courses="green"
                                        v-on:click="getEventInfo(<?= $day['events'][121]['element']['ID'] ?>)">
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
    <div class="popup js-popup" data-popup="event_info">
        <div class="popup__wrapper">
            <div class="popup__scroll">
                <div class="popup-bg js-popup-bg"></div>
                <div class="popup__content popup__content_small">
                    <div class="popup-close js-close-popup">
                        <svg>
                            <use xlink:href="#icon-close"></use>
                        </svg>
                    </div>
                    <div class = "js-popup-data--ajax">
                        <event-info v-if="eventActive > 0" :event="events[eventActive]"></event-info>
                    </div>
                </div>  
            </div>
        </div>
    </div>
</div>

<script>
    calendarElements = <?= json_encode($arResult["ELEMENTS"])?>;

    const Calendar = {
        data() {
            return {
                events: [],
                eventActive: 0,
            }
        },
        mounted() {
            this.events = calendarElements;
        },
        methods: {
            getEventInfo(id) {
                this.eventActive = id;
            }
        },
    }

    const obCalendar = Vue.createApp(Calendar);

    obCalendar.component('event-info', {
        props: ['event'],
        template: `
            <div class="event">
                <div class="event__image">
                    <img :src="event.PROPERTY_TEACHER_PREVIEW_PICTURE.src" alt="author">
                </div>
                <div class="event__content">
                    <div class="event__author">{{ event.PROPERTY_TEACHER_PREVIEW_TEXT }}</div>
                    <div class="event__info">Ведущий курса</div>
                    <div class="event__title">{{ event.PROPERTY_COURS_NAME }}</div>
                    <div class="event__text">{{ event.PROPERTY_COURS_PREVIEW_TEXT }}</div>
                    <a :href="event.PROPERTY_COURS_DETAIL_PAGE_URL" class="button button_primary">Подробнее</a>
                </div>
            </div>`
    });

    obCalendar.mount('#calendar');
</script>