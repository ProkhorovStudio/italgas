<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetPageProperty("show_map", "Y");
$APPLICATION->AddViewContent('header-dynamic-button', 'Начать сотрудничество');
$APPLICATION->AddViewContent('header-button-script', "<script data-b24-form='click/65/kz9ra6' data-skip-moving='true'>
        (function(w,d,u){
                var s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0);
                var h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h);
        })(window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_65_kz9ra6.js');
</script>");
$APPLICATION->SetTitle("Дилерская сеть Италгаз");
$APPLICATION->IncludeComponent(
    "neti:inc.header",
    ".default",
    array(
        "COMPONENT_TEMPLATE" => ".default",
        "TEMPLATE_FOR_INC" => "/includes/include_area/dealer_network.php"
    ),
    false
);
?><div class="content">
	<div class="pt-xx universal">
		<div class="mb-l">
			 По&nbsp;всем вопросам, связанным с&nbsp;поставкой ГБО в&nbsp;Москве, Белгороде, Екатеринбурге, Казани, Кемерово, Нижем Новгороде, Перми, Ростове-на-Дону, Санкт-Петербурге, Ставрополе, Тюмени, Уфе и Южно-Сахалинске&nbsp;обращайтесь в&nbsp;отдел по&nbsp;работе с&nbsp;клиентами вашего региона по&nbsp;указанным контактам филиалов на карте.
		</div>
		<div class="mb-l">
			 <?$APPLICATION->IncludeComponent(
	"neti:map.services",
	"",
	Array(
		"CACHE_TIME" => "3600000",
		"CACHE_TYPE" => "A",
		"IBLOCK_ID" => "2",
		"IBLOCK_TYPE" => "contacts",
		"OFFICE_TYPE" => array("3")
	)
);?>
		</div>
	</div>
</div>
 <br><? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>