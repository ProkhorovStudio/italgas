<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("ГМТ и ГБО");?>
<? $APPLICATION->IncludeComponent(
    "neti:inc.header",
    ".default",
    array(
        "COMPONENT_TEMPLATE" => ".default",
        "TEMPLATE_FOR_INC" => "/includes/include_area/gmt_i_gbo.php"
    ),
    false
); ?>
    <div class="tabs js-tabs">

        <div class="pt-xx">
            <div class="content">
                <div class="mb-xxl">
                    <div class="g-row g-row_s-narrow">
                        <div class="g-col g-col_33 g-col_s-full">
                            <div class="link-button is-active js-tabs-link" data-href='1'>Пропан</div>
                        </div>
                        <div class="g-col g-col_33 g-col_s-full">
                            <div class="link-button js-tabs-link" data-href='2'>Метан</div>
                        </div>
                        <div class="g-col g-col_33 g-col_s-full">
                            <div class="link-button js-tabs-link" data-href='3'>ГБО</div>
                        </div>
                    </div>
                </div>
            </div><!-- /content -->
        </div>
        <?$APPLICATION->IncludeComponent("bitrix:main.include","",Array(
                "AREA_FILE_SHOW" => "file",
                "AREA_FILE_SUFFIX" => "inc",
                "AREA_FILE_RECURSIVE" => "Y",
                "PATH" => '/includes/gmt_gbo/propan.php',
                "EDIT_TEMPLATE" => ""
            )
        );?>
        <?$APPLICATION->IncludeComponent("bitrix:main.include","",Array(
                "AREA_FILE_SHOW" => "file",
                "AREA_FILE_SUFFIX" => "inc",
                "AREA_FILE_RECURSIVE" => "Y",
                "PATH" => '/includes/gmt_gbo/meatn.php',
                "EDIT_TEMPLATE" => ""
            )
        );?>
        <?$APPLICATION->IncludeComponent("bitrix:main.include","",Array(
                "AREA_FILE_SHOW" => "file",
                "AREA_FILE_SUFFIX" => "inc",
                "AREA_FILE_RECURSIVE" => "Y",
                "PATH" => '/includes/gmt_gbo/gbo.php',
                "EDIT_TEMPLATE" => ""
            )
        );?>




    </div>
    <!--<br>
<h2>ГБО</h2>
<br>

<h4>Газодизель</h4><br>
<p>Установка на&nbsp;дизельный двигатель газобаллонного оборудования. В&nbsp;битопливном режиме процент замещения топлива составляет до&nbsp;45%. При этом вредные выбросы снижаются до&nbsp;90%. Экономическая эффективность&nbsp;&mdash; экономия до&nbsp;3&nbsp;руб.с 1&nbsp;км.</p><br>

<h4>ГБО 4&nbsp;поколение</h4><br>
<p>Отличие ГБО 4&nbsp;поколения от&nbsp;всех предыдущих заметно гораздо сильнее. Основное отличие&nbsp;&mdash; оборудование в&nbsp;точности повторяет бензиновый инжектор. Все цилиндры имеют свои газовые форсунки. За&nbsp;счет этого снижается давление на&nbsp;редукторе и&nbsp;с&nbsp;помощью контроллера обеспечивается впрыск газовой смеси.</p><br>
<h5>Преимущества</h5>
<ul>
<li>Поступление газа в&nbsp;цилиндры еще в&nbsp;жидкой фазе, а&nbsp;значит работа происходит быстрее.
<li>Мощность двигателя не&nbsp;теряется, оставаясь на&nbsp;том&nbsp;же уровне, что и&nbsp;при использовании бензина.
<li>Экономичный расход газа
<li>Использование ГБО возможно даже при очень низкой температуре окружающей среды.
</ul> <br>
<p>Самое популярное ГБО среди водителей. ГБО 4&nbsp;поколения это отличное соотношение стоимости установки и&nbsp;дальнейшего обслуживания системы. А&nbsp;так&nbsp;же высокая надежность конструкции и&nbsp;безопасность эксплуатации. И&nbsp;это очень важное отличие от&nbsp;предыдущих и&nbsp;последующих поколений автомобильного газового оборудования.</p> <br>

<h4>ГБО 5&nbsp;поколение</h4><br>
<p>5&nbsp;поколение является не&nbsp;модернизаций&nbsp;4, а&nbsp;самостоятельной газотопливной системой. Газ используется сразу в&nbsp;жидком виде, соответственно на&nbsp;изменение его состояния ресурсы не&nbsp;тратятся. Постоянное давление в&nbsp;системе нагнетается топливным насосом, расположенным в&nbsp;баллоне.</p><br>

<p>Из&nbsp;плюсов данного ГБО отмечается высокая мощность двигателя, сниженный расход топлива и&nbsp;возможность пуска сразу на&nbsp;газовой смеси. Бензин для этого не&nbsp;требуется. Минусы&nbsp;&mdash; высокая стоимость установки и&nbsp;обслуживания.</p> <br>

<h4>6&nbsp;поколение</h4><br>
<p>Этот тип ГБО был разработан в&nbsp;Европе и&nbsp;в&nbsp;России не&nbsp;используется. Газотопливная система устанавливается непосредственно в&nbsp;штатную систему подачи топлива, отсутствуют газовые инжекторы&nbsp;&mdash; газ подается через &laquo;родные&raquo; бензиновые форсунки. Так&nbsp;же в&nbsp;системе не&nbsp;предусмотрен редуктор, топливо подается в&nbsp;систему впрыска из&nbsp;топливного насоса. Главный недостаток данного ГБО&nbsp;&mdash; высокая цена.</p> <br><br>-->
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>