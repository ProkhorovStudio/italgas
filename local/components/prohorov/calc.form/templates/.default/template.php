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

CUtil::InitJSCore(['ajax']);
?>

<div class="row lead-form-page">
    <div class="content">
        <div class="box form-box">
            <div class="box-body">
                <h1>Заявка на установку ГБО</h1>
                <p class="description">Заполните свои контактные данные и краткую информацию об автомобиле.
                    Заявка будет передана в сервисный центр, который вы выберете.</p>
                <div id="lead-form" class="selectBox-skip">
                    <form id="w0" action="/italgas-form/" method="post">

                        <div class="lead-form-input">
                            <div class="form-group">
                                <div class="form-group field-leadform-name required">
                                    <label class="control-label" for="leadform-name"></label>
                                    <input type="text" id="leadform-name" class="form-control" name="name" maxlength="60" placeholder="Имя" aria-required="true" required>

                                    <p class="help-block help-block-error"></p>
                                </div>                        </div>

                            <div class="form-group">
                                <div class="form-group field-leadform-phone required">
                                    <label class="control-label" for="leadform-phone"></label>
                                    <input type="text" id="leadform-phone" class="form-control" name="phone" placeholder="Телефон" aria-required="true" data-plugin-inputmask="inputmask_9559ce97" inputmode="text" required>

                                    <p class="help-block help-block-error"></p>
                                </div>                        </div>

                            <div class="form-group">
                                <div class="form-group field-leadform-car required">
                                    <label class="control-label" for="leadform-car"></label>
                                    <input type="text" id="leadform-car" class="form-control" name="car" maxlength="30" placeholder="Марка и модель автомобиля" aria-required="true" required>

                                    <p class="help-block help-block-error"></p>
                                </div>                        </div>

                            <div class="form-group">
                                <div class="form-group field-leadform-year required">
                                    <label class="control-label" for="leadform-year"></label>
                                    <input type="number" id="leadform-year" class="form-control" name="year" placeholder="Год выпуска" aria-required="true" required>

                                    <p class="help-block help-block-error"></p>
                                </div>                        </div>
                        </div>

                        <div class="form-group">
                            <div class="form-group field-leadform-region_id">
                                <label class="control-label" for="leadform-region_id"></label>
                                <select id="leadform-region_id" class="form-control selectBox" name="region_id" required>
                                    <option value="">Выбрать регион</option>
                                    <?foreach($arResult as $region):?>

                                    <option value="<?=$region['ID']?>"><?=$region['NAME']?></option>
                                    <?endforeach;?>
                                </select>


                                <p class="help-block help-block-error"></p>
                            </div>                    </div>

                        <div class="form-group">
                            <div class="form-group field-leadform-city_id">
                                <label class="control-label" for="leadform-city_id"></label>
                                <select id="leadform-city_id" class="form-control selectBox" name="city_id" required>
                                    <option value="">Выбрать город</option>
                                </select>

                                <p class="help-block help-block-error"></p>
                            </div>                    </div>

                        <div class="form-group">
                            <div class="form-group field-leadform-dealer_id required">
                                <label class="control-label" for="leadform-dealer_id"></label>
                                <select id="leadform-dealer_id" class="form-control selectBox" name="dealer_id" required>
                                    <option value="">Выбрать СТО</option>
                                </select>

                                <p class="help-block help-block-error"></p>
                            </div>                    </div>


                        <div class="politika-messages">
                            <label for="politika">
                                <input type="checkbox" id="politika" required>
                                Я подтверждаю, что ознакомился с <a target="_blank" href="/politika-pd/">Политикой в отношении обработки персональных данных (ПДн)</a>  и даю свое <a href="/soglasie-na-obrabotku-pd/" target="_blank">согласие на обработку ПДн</a> , включая сбор, хранение и использование в целях, указанных в Политике.
                            </label>

                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-success">Отправить заявку</button>                    </div>

                    </form>                </div>

            </div>
        </div>
    </div>
</div>

<div class="cookie-modal">
    <div class="title"></div>
    <div class="text">
        <p>
            Я, субъект персональных данных (далее – «Субъект»), в соответствии со ст. 9 Федерального закона от 27.07.2006 № 152-ФЗ «О персональных данных» даю конкретное, предметное, информированное, сознательное и однозначное согласие на обработку своих персональных данных Оператору персональных данных ООО «АвтоГБО», ОГРН 1165047050662 (далее – «Оператор»), в соответствии с <a href="https://italgas.ru/politika-pd/">Политикой обработки персональных данных</a>, в следующих целях:
        </p>
        <p>
            1) Продвижение товаров, работ, услуг на рынке:
        </p>
        <ul>
            <li>
                <p>
                    имя, фамилия, отчество;
                </p>
            </li>
            <li>
                <p>
                    номер мобильного телефона;
                </p>
            </li>
            <li>
                <p>
                    адрес электронной почты;
                </p>
            </li>
            <li>
                <p>
                    никнейм социальной сети.
                </p>
            </li>
        </ul>
        <p>
            Для достижения цели обработки, указанной в настоящем пункте, Оператор обрабатывает указанные персональные данные в отношении следующих категорий лиц: потенциальные клиенты, посетители и незарегистрированные пользователи сайта, зарегистрированные пользователи сайта, получатели рассылок.
        </p>
        <p>
            2) Подготовка, заключение и исполнение гражданско-правового договора
        </p>
        <ul>
            <li>
                <p>
                    имя, фамилия, отчество;
                </p>
            </li>
            <li>
                <p>
                    паспортные данные;
                </p>
            </li>
            <li>
                <p>
                    адрес регистрации по месту жительства;
                </p>
            </li>
            <li>
                <p>
                    адрес фактического проживания;
                </p>
            </li>
            <li>
                <p>
                    номер мобильного телефона;
                </p>
            </li>
            <li>
                <p>
                    адрес электронной почты.
                </p>
            </li>
        </ul>
        <p>
            Для достижения цели обработки, указанной в настоящем пункте, Оператор обрабатывает указанные персональные данные в отношении следующих категорий лиц: клиенты и контрагенты.
        </p>
        <p>
            3) Ведение кадрового и бухгалтерского учета
        </p>
        <ul>
            <li>
                <p>
                    имя, фамилия, отчество;
                </p>
            </li>
            <li>
                <p>
                    пол;
                </p>
            </li>
            <li>
                <p>
                    дата и место рождения;
                </p>
            </li>
            <li>
                <p>
                    паспортные данные;
                </p>
            </li>
            <li>
                <p>
                    адрес регистрации по месту жительства;
                </p>
            </li>
            <li>
                <p>
                    номер мобильного телефона;
                </p>
            </li>
            <li>
                <p>
                    адрес электронной почты;
                </p>
            </li>
            <li>
                <p>
                    снилс;
                </p>
            </li>
            <li>
                <p>
                    инн;
                </p>
            </li>
            <li>
                <p>
                    сведения об образовании, квалификации;
                </p>
            </li>
            <li>
                <p>
                    номер лицевого счета;
                </p>
            </li>
            <li>
                <p>
                    семейное положение, наличие детей, родственные связи;
                </p>
            </li>
            <li>
                <p>
                    сведения о трудовой деятельности, в том числе наличие поощрений, награждений и (или) дисциплинарных взысканий;
                </p>
            </li>
            <li>
                <p>
                    данные о регистрации брака;
                </p>
            </li>
            <li>
                <p>
                    сведения о воинском учете;
                </p>
            </li>
            <li>
                <p>
                    сведения о доходе с предыдущего места работы;
                </p>
            </li>
            <li>
                <p>
                    сведения о состоянии здоровья.
                </p>
            </li>
        </ul>
        <p>
            Для достижения цели обработки, указанной в настоящем пункте, Оператор обрабатывает указанные персональные данные в отношении следующих категорий лиц: работники, лица, работающие по трудовым договорам.
        </p>
        <p>
            4) Обеспечение соблюдения трудового законодательства РФ
        </p>
        <ul>
            <li>
                <p>
                    имя, фамилия, отчество;
                </p>
            </li>
            <li>
                <p>
                    пол;
                </p>
            </li>
            <li>
                <p>
                    дата и место рождения;
                </p>
            </li>
            <li>
                <p>
                    паспортные данные;
                </p>
            </li>
            <li>
                <p>
                    адрес регистрации по месту жительства;
                </p>
            </li>
            <li>
                <p>
                    адрес фактического проживания;
                </p>
            </li>
            <li>
                <p>
                    номер мобильного телефона;
                </p>
            </li>
            <li>
                <p>
                    адрес электронной почты;
                </p>
            </li>
            <li>
                <p>
                    снилс;
                </p>
            </li>
            <li>
                <p>
                    инн;
                </p>
            </li>
            <li>
                <p>
                    сведения об образовании, квалификации;
                </p>
            </li>
            <li>
                <p>
                    номер лицевого счета;
                </p>
            </li>
            <li>
                <p>
                    семейное положение, наличие детей, родственные связи;
                </p>
            </li>
            <li>
                <p>
                    сведения о трудовой деятельности, в том числе наличие поощрений, награждений и (или) дисциплинарных взысканий;
                </p>
            </li>
            <li>
                <p>
                    данные о регистрации брака;
                </p>
            </li>
            <li>
                <p>
                    сведения о воинском учете;
                </p>
            </li>
            <li>
                <p>
                    сведения о доходе с предыдущего места работы;
                </p>
            </li>
            <li>
                <p>
                    сведения о состоянии здоровья.
                </p>
            </li>
        </ul>
        <p>
            Для достижения цели обработки, указанной в настоящем пункте, Оператор обрабатывает указанные персональные данные в отношении следующих категорий лиц: работники, лица, работающие по трудовым договорам.
        </p>
        <p>
            5) Обеспечение соблюдения налогового законодательства РФ
        </p>
        <ul>
            <li>
                <p>
                    имя, фамилия, отчество;
                </p>
            </li>
            <li>
                <p>
                    пол;
                </p>
            </li>
            <li>
                <p>
                    дата и место рождения;
                </p>
            </li>
            <li>
                <p>
                    паспортные данные;
                </p>
            </li>
            <li>
                <p>
                    адрес регистрации по месту жительства;
                </p>
            </li>
            <li>
                <p>
                    адрес фактического проживания;
                </p>
            </li>
            <li>
                <p>
                    номер мобильного телефона;
                </p>
            </li>
            <li>
                <p>
                    адрес электронной почты;
                </p>
            </li>
            <li>
                <p>
                    снилс;
                </p>
            </li>
            <li>
                <p>
                    инн;
                </p>
            </li>
            <li>
                <p>
                    сведения об образовании, квалификации;
                </p>
            </li>
            <li>
                <p>
                    номер лицевого счета;
                </p>
            </li>
            <li>
                <p>
                    семейное положение, наличие детей, родственные связи;
                </p>
            </li>
            <li>
                <p>
                    сведения о трудовой деятельности, в том числе наличие поощрений, награждений и (или) дисциплинарных взысканий;
                </p>
            </li>
            <li>
                <p>
                    данные о регистрации брака;
                </p>
            </li>
            <li>
                <p>
                    сведения о воинском учете;
                </p>
            </li>
            <li>
                <p>
                    сведения о доходе с предыдущего места работы;
                </p>
            </li>
            <li>
                <p>
                    сведения о состоянии здоровья.
                </p>
            </li>
        </ul>
        <p>
            Для достижения цели обработки, указанной в настоящем пункте, Оператор обрабатывает указанные персональные данные в отношении следующих категорий лиц: работники, лица, работающие по трудовым договорам.
        </p>
        <p>
            6) Обеспечение соблюдения пенсионного законодательства РФ
        </p>
        <ul>
            <li>
                <p>
                    имя, фамилия, отчество;
                </p>
            </li>
            <li>
                <p>
                    пол;
                </p>
            </li>
            <li>
                <p>
                    дата и место рождения;
                </p>
            </li>
            <li>
                <p>
                    паспортные данные;
                </p>
            </li>
            <li>
                <p>
                    адрес регистрации по месту жительства;
                </p>
            </li>
            <li>
                <p>
                    адрес фактического проживания;
                </p>
            </li>
            <li>
                <p>
                    номер мобильного телефона;
                </p>
            </li>
            <li>
                <p>
                    адрес электронной почты;
                </p>
            </li>
            <li>
                <p>
                    снилс;
                </p>
            </li>
            <li>
                <p>
                    инн;
                </p>
            </li>
            <li>
                <p>
                    сведения об образовании, квалификации;
                </p>
            </li>
            <li>
                <p>
                    номер лицевого счета;
                </p>
            </li>
            <li>
                <p>
                    семейное положение, наличие детей, родственные связи;
                </p>
            </li>
            <li>
                <p>
                    сведения о трудовой деятельности, в том числе наличие поощрений, награждений и (или) дисциплинарных взысканий;
                </p>
            </li>
            <li>
                <p>
                    данные о регистрации брака;
                </p>
            </li>
            <li>
                <p>
                    сведения о воинском учете;
                </p>
            </li>
            <li>
                <p>
                    сведения о доходе с предыдущего места работы;
                </p>
            </li>
            <li>
                <p>
                    сведения о состоянии здоровья.
                </p>
            </li>
        </ul>
        <p>
            Для достижения цели обработки, указанной в настоящем пункте, Оператор обрабатывает указанные персональные данные в отношении следующих категорий лиц: работники, лица, работающие по трудовым договорам.
        </p>
        <p>
            Разрешаю Оператору производить автоматизированную, а также осуществляемую без использования средств автоматизации обработку моих персональных данных, а именно: сбор, запись, систематизацию, накопление, хранение, уточнение (обновление, изменение), извлечение, использование, передачу (предоставление, доступ), обезличивание, блокирование, удаление, уничтожение.
        </p>
        <p>
            Согласие на обработку персональных данных действует до момента отзыва Субъектом согласия на обработку персональных данных. Субъект вправе отозвать настоящее согласие на обработку своих персональных данных, письменно уведомив об этом Оператора по адресу электронной почты, указанной на Сайте в разделе «Контакты» или по следующим адресам:
        </p>
        <p>
            <a href="mailto:office@italgasgroup.com" title="mailto:office@italgasgroup.com">office@italgasgroup.com</a>
        </p>
        <p>
            Оператор обрабатывает персональные данные в соответствии с Политикой в отношении обработки персональных данных, размещенной по адресу:&nbsp;<a href="https://italgas.ru/politika-pd/">https://italgas.ru/politika-pd/</a>
        </p>
        <p>
            <b>Юридическая информация</b>
        </p>
        <p>
            ООО «АвтоГБО»
        </p>
        <p>
            ИНН 5047179754 ОГРН 1165047050662
        </p>
        <p>
            юр.адрес: 141707, Московская область, г. Долгопрудный, Лихачевский проезд, д.33, стр.1
        </p>
    </div>
    <div class="button-line">
        <div class="accept">Принимаю</div>
        <div class="close">Не принимаю</div>
    </div>
</div>

<div class="wrp-form"></div>
<div class="thanks-modal-form">
    <span class="close"></span>
    Спасибо за заявку, мы свяжемся<br> с вами в течение 5 минут
</div>





