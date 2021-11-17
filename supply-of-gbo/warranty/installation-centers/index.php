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
						 Сервисный центр (далее СТО), размещенный на&nbsp;сайте ITALGAS, обязуется выполнять следующие условия предоставления гарантии для всех клиентов устанавливающих OMVL&nbsp;и/или Saver:
					</p>
					<ol>
						<li>Устанавливать клиентам только оригинальные комплекты OMVL&nbsp;и/или Saver.</li>
						<li>Заполнять и&nbsp;выдавать клиентам гарантийные талоны OMVL&nbsp;и/или Saver, вложенные в&nbsp;комплект.</li>
						<li>Помогать клиентам регистрировать гарантийные талоны на&nbsp;<a href="https://omvlgbo.ru/warranty/registration/" title="Зарегистрировать гарантийный талон на ГБО OMVL и SAVER">сайте</a>. </li>
						<li>В&nbsp;случае получения претензий к&nbsp;качеству выполненных работ, присылать фотографии установленного оборудования и&nbsp;конфигурацию настроек ЭБУ. </li>
					</ol>
					<p>
						 При невыполнении любого из&nbsp;пунктов ГК ITALGAS оставляет за&nbsp;собой право удалить ваш СТО с&nbsp;сайта. Прочие гарантийные условия: период гарантии (срок и&nbsp;километраж), межсервисный интервал и&nbsp;стоимость обслуживания системы в&nbsp;гарантийный период определяются вашей СТО самостоятельно.
					</p>
					<p>
 <b>Гарантийное обслуживание</b>
					</p>
					<p>
						 В&nbsp;случае неисправности мы&nbsp;выясним причину, отремонтируем или заменим оборудование по&nbsp;гарантии. Для регистрации рекламации направьте заполненный <a href="/upload/iblock/d9a/h1pmzbqd9y1cmzlhjk256a5hcgy6t99u.xls" title="Скачать дефектовочный акт OMVL и SAVER"> дефектовочный акт</a> на&nbsp;<a href="mailto:warranty@italgas.ru">warranty@italgas.ru</a>.
					</p>
					<p>
						 В&nbsp;течение 24&nbsp;часов специалист службы качества свяжется с&nbsp;вами для координации дальнейших действий. Если потребуется, мы&nbsp;попросим вас передать в&nbsp;службу качества бракованные компоненты для экспресс-экспертизы.
					</p>
					<p>
					</p>
				</div>
			</div>
		</div>
	</div>
</div>
 <br><? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>