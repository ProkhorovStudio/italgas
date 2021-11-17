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
use Bitrix\Main\Page\Asset;

Asset::getInstance()->addString('<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, minimal-ui">');
Asset::getInstance()->addString('<link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700,900" rel="stylesheet">');
Asset::getInstance()->addJs($templateFolder . "/asset/ru.js");
Asset::getInstance()->addJs($templateFolder . "/asset/vue.min.js");
Asset::getInstance()->addCss($templateFolder . "/asset/materialdesignicons.min.css");
Asset::getInstance()->addCss($templateFolder . "/asset/vuetify.min.css");
Asset::getInstance()->addJs($templateFolder . "/asset/vuetify.min.js");

function vardumpB($ar) {
    if (CUser::GetLogin() == 'neti') {
        echo '<pre>';
        print_r($ar);
        echo '</pre>';
    }
}

//vardumpB($arResult);

?>

<?/*
<section class="ptb-x">
    <div class="content">
        <h2 class="mb-m text-center-d">Калькулятор</h2>
        <form action="" class="form calc" >
            <div class="g-row g-row_bottom g-row_l-wrap g-row_center g-row_narrow">
                <div class="g-col g-col_full g-col_l-100">
                    <div class="g-row g-row_narrow g-row_t-wrap">
                        <div class="g-col g-col_same calc_select-m g-col_t-50 g-col_s-100">
                            <div class="form__wrapper js-input-wrapper">
                                <label class="form__label js-input-label">Вид топлива</label>
                                <div class="form-select">
                                    <select name="type" class="js-select" data-placeholder="Вид топлива">
                                        <option value=""></option>
                                        <option value="АИ-92" selected>АИ-92, 44руб.</option>
                                        <option value="АИ-95">АИ-95, 48руб.</option>
                                        <option value="АИ-98">АИ-98, 58руб.</option>
                                        <option value="Дизель">Дизель, 43руб.</option>
                                    </select>
                                    <div class="form-select__dropdown js-select-dropdown"></div>
                                </div>
                            </div>
                        </div>

                        <div class="g-col g-col_same g-col_t-50 g-col_s-100">
                            <div class="form__wrapper js-input-wrapper">
                                <label class="form__label js-input-label">Расход, л/100км</label>
                                <input type="text" class="form__input js-input" name="consume" value="33">
                            </div>
                        </div>

                        <div class="g-col g-col_same g-col_t-50 g-col_s-100">
                            <div class="form__wrapper js-input-wrapper">
                                <label class="form__label js-input-label">Пробег, км</label>
                                <input type="text" class="form__input js-input" name="run" value="120 000">
                            </div>
                        </div>

                        <div class="g-col g-col_same calc_select-l g-col_t-50 g-col_s-100">
                            <div class="form__wrapper js-input-wrapper">
                                <label class="form__label js-input-label">Переборудовать</label>
                                <div class="form-select">
                                    <select name="retool" class="js-select" data-placeholder="Переборудовать">
                                        <option value=""></option>
                                        <option value="Пропан" selected>Пропан, 22.5 руб.</option>
                                        <option value="не Пропан">Не Пропан, 30 руб.</option>
                                    </select>
                                    <div class="form-select__dropdown js-select-dropdown"></div>
                                </div>
                            </div>
                        </div>
                    </div><!-- /g-row -->
                </div>
                <div class="g-col g-col_l-25 g-col_t-50 g-col_s-100">
                    <div class="calc-result">
                        <div class="calc-result__icon">
                            <img src="<?=SITE_TEMPLATE_PATH?>/css/img/calc.svg" alt="calc">
                        </div>
                        <div class="calc-result__content">
                            <div class="calc-result__text">
                                <span></span>
                                Экономия за год
                            </div>
                            <div class="calc-result__data">717 750 руб.</div>
                        </div>
                    </div>
                </div>
                <div class="g-col g-col_l-25 g-col_t-50 g-col_s-100">
                    <button type="button" class="button button_primary button_full">Начать экономить</button>
                </div>
            </div><!-- /g-row -->
        </form><!-- /calc -->
    </div><!-- /content -->
</section>

*/?>

    <section class="ptb-x">
        <div class="content">
        <div id="serv-calc-app" class="header__block-calculator calculator" data-app>
            <h2 class="mb-m text-center-d">Калькулятор</h2>
            <form action="" class="form calc" >
                <!--<div class="g-row g-row_bottom g-row_l-wrap g-row_center g-row_narrow">-->
                <div class="g-row g-row_l-wrap g-row_narrow">
                    <div class="g-col g-col_full g-col_l-100">
                        <div class="g-row g-row_narrow g-row_t-wrap">
                            <div class="g-col g-col_same calc_select-m g-col_t-50 g-col_s-100">
                                <div class="form__wrapper js-input-wrapper">
                                    <label class="form__label js-input-label is-up">Вид топлива</label>
                                    <div class="form-select">
                                        <v-select
                                                :items="obLiquidItems"
                                                v-model="selectLiquid"
                                                class="custdiv"
                                                item-text="name"
                                                item-value="val"
                                                return-object
                                                outlined
                                                append-icon="mdi-chevron-down"
                                        ></v-select>
                                    </div>
                                </div>
                            </div>

                            <div class="g-col g-col_same g-col_t-50 g-col_s-100">
                                <div class="form__wrapper js-input-wrapper">
                                    <label class="form__label js-input-label">Расход, л/100км</label>
                                    <input type="text" class="form__input js-input" name="consume" v-model="consumption">
                                </div>
                            </div>

                            <div class="g-col g-col_same g-col_t-50 g-col_s-100">
                                <div class="form__wrapper js-input-wrapper">
                                    <label class="form__label js-input-label">Пробег, км</label>
                                    <input type="text" class="form__input js-input" name="run" v-model="mileage">
                                </div>
                            </div>

                            <div class="g-col g-col_same g-col_t-50 g-col_s-100">
                                <div class="form__wrapper js-input-wrapper">
                                    <label class="form__label js-input-label is-up">Переборудовать</label>
                                    <div class="form-select">
                                        <v-select
                                                :items="obGasItems"
                                                v-model="selectGas"
                                                class="custdiv"
                                                item-text="name"
                                                item-value="val"
                                                return-object
                                                outlined
                                                append-icon="mdi-chevron-down"
                                        ></v-select>
                                    </div>
                                </div>
                            </div>
                        </div><!-- /g-row -->
                    </div>
                    <div class="g-col g-col_l-25 g-col_t-50 g-col_s-100 g-col_l-left-25">
                        <div class="calc-result">
                            <div class="calc-result__icon">
                                <img src="<?=SITE_TEMPLATE_PATH?>/css/img/calc.svg" alt="calc">
                            </div>
                            <div class="calc-result__content">
                                <div class="calc-result__text">
                                    <span></span>
                                    Экономия за год
                                </div>
                                <div class="calc-result__data">{{summ}} руб.</div>
                            </div>
                        </div>
                    </div>

                    <!--<div class="g-col g-col_l-25 g-col_t-50 g-col_s-100 custom">
                        <button type="button" class="button button_primary button_full">Начать экономить</button>
                    </div>-->
                </div><!-- /g-row -->
            </form><!-- /calc -->
        </div><!-- /content -->
        <div class="header__block-calculator-wrapper">
                <div class="header__block-calculator-button">
                    <div class="g-row g-row_narrow">
                        <div class="g-col g-col_l-50 g-col_t-100">
                            <script data-b24-form='click/58/8345wy' data-skip-moving='true'> (function(w,d,u){ var
                                    s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0); var
                                    h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h); })
                                (window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_58_8345wy.js'); </script>
                            <button type="button" class="button button_primary button_full">Начать экономить</button>
                        </div>
                    </div>
                </div>
        </div>
        </div>
    </section>



<script>

    let arItems = <?=CUtil::PhpToJSObject($arResult['ITEMS']);?>;
    arItems.LIQUIDV = Object.keys(arItems.LIQUID);
    arItems.LIQUIDV = arItems.LIQUIDV.map((element) => {
        return {
            name:arItems.LIQUID[element].NAME,
            val:arItems.LIQUID[element].CODE
        }}
    );

    arItems.GASV = Object.keys(arItems.GAS);
    arItems.GASV = arItems.GASV.map((element) => {
        return {
            name:arItems.GAS[element].NAME,
            val:arItems.GAS[element].CODE
        }}
    );


    new Vue({
        el: '#serv-calc-app',
        vuetify: new Vuetify({
            lang: {
                locales: { vuetifyRuLocale },
                current: 'vuetifyRuLocale'
            },
        }),
        data: () => ({
            selectLiquid: arItems.LIQUIDV[ Object.keys(arItems.LIQUIDV)[0] ],
            selectGas: arItems.GASV[ Object.keys(arItems.GASV)[0] ],
            //selectLiquid: {name:arItems.LIQUID.AI92.NAME, val:'AI92'},
            //selectGas: {name:arItems.GAS.PROP.NAME, val:'PROP'},
            liquidPrice: arItems.LIQUID.AI92.PRICE,//Стоймость жидкого топлива
            gasPrice: arItems.GAS.PROP.PRICE,//Стоймость газового топлива
            fuelCoef: arItems.GAS.PROP.COEFFICIENT,//Коэфициент расхода
            liquid: Object.keys(arItems.LIQUIDV)[0],
            gas: Object.keys(arItems.GASV)[0],
            //liquid: 'AI92',//Текущий выбранный тип жидкого топлива
            //gas: 'PROP',//Текущий выбранный тип газового топлива
            consumption: 33,//Текущий расход топлива
            mileage: 120000,//Текущий годовой пробег
            consumptionError: false,
            mileageError: false,
            summ: 0,//Сумма
            obLiquid:{//Данны по жидкому топливу
                'AI92':arItems.LIQUID.AI92,
                'AI95':arItems.LIQUID.AI95,
                'DT':arItems.LIQUID.DT
            },
            obGas: {//Данны по газовому топливу
                'PROP':arItems.GAS.PROP,
                'MET':arItems.GAS.MET,
                'METDT':arItems.GAS.METDT
            },
            obLiquidItems: arItems.LIQUIDV,
            /*obLiquidItems:[//Данны по жидкому топливу
               {name:arItems.LIQUID.AI92.NAME, val:'AI92'},
               {name:arItems.LIQUID.AI95.NAME, val:'AI95'},
               {name:arItems.LIQUID.DT.NAME, val:'DT'}
            ],*/
            obGasItems: arItems.GASV,
            /*obGasItems: [//Данны по газовому топливу
               {name:arItems.GAS.PROP.NAME, val:'PROP'},
               {name:arItems.GAS.MET.NAME, val:'MET'},
               {name:arItems.GAS.METDT.NAME, val:'METDT'}
            ],*/
            test:[
                'AI92', 'AI95', 'DT'
            ]
        }),
        watch: {//Обновляем сумму результата при изменении инпутов
            selectLiquid(value){

                if (value.val === 'DT'){
                    this.setLiquidPrice(this.obLiquid.DT.PRICE, this.obLiquid.DT.CODE);
                    this.obLiquid.DT.isActive = true;
                } else if (value.val === 'AI95'){
                    this.setLiquidPrice(this.obLiquid.AI95.PRICE, this.obLiquid.AI95.CODE);
                    this.obLiquid.AI95.isActive = true;
                } else if (value.val === 'AI92') {
                    this.setLiquidPrice(this.obLiquid.AI92.PRICE, this.obLiquid.AI92.CODE);
                    this.obLiquid.AI92.isActive = true;
                }

            },
            selectGas(value){

                if (value.val === 'METDT'){
                    this.setGasPrice(this.obGas.METDT.PRICE, this.obGas.METDT.COEFFICIENT, this.obGas.METDT.CODE);
                    this.obGas.METDT.isActive = true
                } else if (value.val === 'MET'){
                    this.setGasPrice(this.obGas.MET.PRICE, this.obGas.MET.COEFFICIENT, this.obGas.MET.CODE);
                    this.obGas.MET.isActive = true
                } else if (value.val === 'PROP') {
                    this.setGasPrice(this.obGas.PROP.PRICE, this.obGas.PROP.COEFFICIENT, this.obGas.PROP.CODE);
                    this.obGas.PROP.isActive = true
                }

            },
            consumption(){
                if(this.liquid === 'DT' && this.consumption < 33){//Если тип топлива ДТ то проверяем минималное значение
                    this.consumptionError = 'Минимальное значение ДТ "33"';
                }else {
                    this.consumptionError = false;
                }

                this.calculate();
            },
            mileage(){
                if(this.gas === 'METDT' && this.mileage < 120000){//Если тип топлива Метан+Дизель то проверяем минималное значение
                    this.mileageError = 'Минимальное значение Метан+Дизель "120000"';
                }else {
                    this.mileageError = false;
                }

                this.calculate();
            }
        },
        methods: {
            test(val){

                this.selected = val;
            },
            setLiquidPrice(value, code) {//Устанавливаем значения жидкого топлива
                this.liquidPrice = value;
                this.liquid = code;

                if(code === 'DT'){//Если выбрали ДТ то меняем и газ на метан+дизель

                    this.clearSelectLiquid();
                    this.clearSelectGas();
                    this.setParams('METDT', this.obGas.METDT.PRICE, true,this.obGas.METDT.COEFFICIENT);


                    if(this.consumption < 33){
                        this.consumption = 33;
                    }
                    if(this.mileage < 120000){
                        this.mileage = 120000;
                    }

                }else{//Если сменили тип топлива с ДТ на другой то устанавливаем газовое PROP (Поумолчанию - пропан)

                    if(this.obGas.METDT.isActive === true){
                        this.clearSelectGas();
                        this.setParams('PROP', this.obGas.PROP.PRICE, true,this.obGas.PROP.COEFFICIENT);
                    }
                    this.clearSelectLiquid();

                }

                this.calculate();
            },
            setGasPrice(value, coef, code) {//Устанавливаем значение газового топлива
                this.gasPrice = value;
                this.fuelCoef = coef;
                this.gas = code;

                if(code === 'METDT'){//Если выбран метан+дизель то устанавливаем жидкое топливо в ДТ

                    this.clearSelectLiquid();
                    this.clearSelectGas();
                    this.setParams('DT', this.obLiquid.DT.PRICE, true);
                    if(this.consumption < 33){
                        this.consumption = 33;
                    }
                    if(this.mileage < 120000){
                        this.mileage = 120000;
                    }

                }else{ //Если изменили тип газового топлива с метан+дизель то меняем и тип жидкого топлива на АИ-92(Поумолчанию)

                    if(this.obLiquid.DT.isActive === true){
                        this.clearSelectLiquid();
                        this.setParams('AI92', this.obLiquid.AI92.PRICE, true);
                    }
                    this.clearSelectGas();

                }

                this.calculate();
            },
            clearSelectLiquid(){//Сбрасываем все выбранные кнопки у жидкого топлива
                this.obLiquid.AI92.isActive = false;
                this.obLiquid.AI95.isActive = false;
                this.obLiquid.DT.isActive = false;
            },
            clearSelectGas(){//Сбрасываем все выбранные кнопки у газового топлива
                this.obGas.PROP.isActive = false;
                this.obGas.MET.isActive = false;
                this.obGas.METDT.isActive = false;
            },
            calculate(){//Рассчет экономии топлива

                if(this.gas === 'METDT'){//Если выбран тип топлива Метан+ДТ

                    //(Пробег / 100 * РасходТоплива) * СтоймостьТоплива
                    var liquidSumm = this.preCalc() * (parseFloat(this.liquidPrice));//Сумма ДТ

                    //(Пробег / 100 * РасходТоплива * (0.9 - КоэффициентРасхода)) * СтоймостьЖидкогоТоплива
                    var gasSummOne = (this.preCalc() * (1 - parseFloat(this.fuelCoef))) * parseFloat(this.liquidPrice);

                    //(Пробег / 100 * РасходТоплива * КоэффициентРасхода * 1.5) * СтоймостьГазовогоТоплива
                    var gasSummTwo = (this.preCalc() * parseFloat(this.fuelCoef) * 1.1) * parseFloat(this.gasPrice);

                    var gasSumm = gasSummOne + gasSummTwo;//Сумма Метан+ДТ

                }else{//Если выбран тип топлива не Метан+ДТ

                    //(Пробег / 100 * РасходТоплива) * СтоймостьТоплива
                    var liquidSumm =  this.preCalc() * parseFloat(this.liquidPrice);//Сумма жидкого топлива

                    //(Пробег / 100 * РасходТоплива * КоэффициентРасхода) * СтоймостьГазовогоТоплива
                    var gasSumm = (this.preCalc() * parseFloat(this.fuelCoef)) * parseFloat(this.gasPrice);//Сумма газового топлива
                }
                //Вычисляем разницу между жидким и газовым топливом
                this.summ = Math.floor(liquidSumm - gasSumm);
            },
            preCalc(){//(Пробег / 100 * РасходТоплива)
                return (parseFloat(this.mileage)/100 * parseFloat(this.consumption));
            },
            setParams(type,prise,active,fuelCoef=false){//Установить параметры топлива

                if(type === 'AI92' || type === 'AI95' || type === 'DT'){
                    this.liquidPrice = prise;
                    this.liquid = type;
                    //this.obLiquid[type].isActive = active;
                    this.selectLiquid = type;

                }else if(type === 'PROP' || type === 'MET' || type === 'METDT'){
                    this.gasPrice = prise;
                    this.gas = type;
                    this.fuelCoef = fuelCoef;
                    //this.obGas[type].isActive = active;
                    this.selectGas = type;
                }
            }
        },
        created: function () {
            this.calculate();
        }
    });
</script>
