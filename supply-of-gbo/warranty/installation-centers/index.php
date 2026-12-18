<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Установочным центрам");
$APPLICATION->AddViewContent('header-dynamic-button', 'Задать вопрос');
$APPLICATION->AddViewContent('header-button-script', "<script data-b24-form='click/61/mvjhiv' data-skip-moving='true'>
        (function(w,d,u){
                var s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0);
                var h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h);
        })(window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_61_mvjhiv.js');
</script>");
$APPLICATION->IncludeComponent(
    "neti:inc.header",
    ".default",
    array(
        "COMPONENT_TEMPLATE" => ".default",
        "TEMPLATE_FOR_INC" => "/includes/include_area/installation_centers.php"
    ),
    false
);
?><div class="pt-xx universal">
	<div class="content">
		<div class="mb-l">
			 <?$APPLICATION->IncludeComponent(
	"bitrix:menu",
	"top_standart",
	Array(
		"ALLOW_MULTI_SELECT" => "N",
		"CHILD_MENU_TYPE" => "",
		"COMPONENT_TEMPLATE" => "top_standart",
		"DELAY" => "N",
		"MAX_LEVEL" => "1",
		"MENU_CACHE_GET_VARS" => "",
		"MENU_CACHE_TIME" => "3600",
		"MENU_CACHE_TYPE" => "N",
		"MENU_CACHE_USE_GROUPS" => "Y",
		"ROOT_MENU_TYPE" => "top_standart",
		"USE_EXT" => "N"
	)
);?>
		</div>
		<div class="mb-l">
			<div class="block-text-image-left-small">
				<div class="block-text-image-left-small__title">
					<div class="block-text-image-left-small__title_block">
					</div>
				</div>
				<div class="block-text-image-left-small__text">
					<p>
 <b>Гарантийные обязательства сервисного центра перед клиентами</b>
					</p>
 <br>
					<p>
						 Гарантия на ГБО OMVL и SAVER устанавливается в соответствии с договором поставки и дилерским соглашением.
					</p>
					<p>
						 В случае отсутствия договорных отношений гарантия на отсутствие заводского брака составляет 1 год с даты продажи оборудования.
					</p>
					<p>
						<br>
					</p>
					<h3>Гарантия не распространяется на расходные материалы. Основанием для отказа в гарантии являются: </h3>
					<ol>
						<li>признаки использования топлива, несоответствующего действующим стандартам качества; </li>
						<li>отсутствие гарантийного талона с отметками о прохождении ТО в соответствии с установленным регламентом; </li>
						<li>наличие следов внешнего воздействия на оборудование; </li>
						<li>использование неоригинальных запчастей.</li>
					</ol>
					<p>
						 Для регистрации рекламации направьте заполненный дефектовочный акт на <a href="mailto:warranty@italgas.ru">warranty@italgas.ru</a> или заполните форму ниже.
					</p>
					<div class="g-col">
						<p>
 <a href="https://b24-5r52nz.bitrix24.site/crm_form_n2cip/" class="button button_secondary">Заполните акт рекламации</a>
						</p>
					</div>
					<p>
					</p>
					<p>
						 &nbsp;
					</p>
					<p>
						 Технический специалист при необходимости свяжется с вами для предоставления дополнительной информации и/или передачи бракованных компонентов на экспертизу.
					</p>
					<p>
						 Срок рассмотрения рекламаций составляет 5 рабочих дней с момента получения необходимых данных и/или оборудования технической службой.
					</p>
					<p>
					</p>
				</div>
			</div>
		</div>
	</div>
</div>
 <br><? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>