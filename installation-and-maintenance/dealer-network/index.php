<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("show_map", "Y");
$APPLICATION->SetTitle("Дилерская сеть");
$APPLICATION->AddViewContent('header-dynamic-button', 'Стать партнером');
$APPLICATION->AddViewContent('header-button-script', "<script data-b24-form='click/65/kz9ra6' data-skip-moving='true'>
        (function(w,d,u){
                var s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0);
                var h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h);
        })(window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_65_kz9ra6.js');
</script>");
$APPLICATION->IncludeComponent(
    "neti:inc.header",
    ".default",
    array(
        "COMPONENT_TEMPLATE" => ".default",
        "TEMPLATE_FOR_INC" => "/includes/include_area/iam_dealer_network.php"
    ),
    false
);
?><div class="pt-xx universal">
	<div class="content">
		<div class="mb-l">
			 Выберите сертифицированный центр установки газобаллонного оборудования в вашем городе. Стоимость услуг на установку и обслуживание ГБО рассчитывается индивидуально.&nbsp;По всем вопросам можете обращаться к нашим партнерам, контактные данные всех партнеров можете посмотреть на карте.&nbsp;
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
		"OFFICE_TYPE" => array("4")
	)
);?>
		</div>
	</div>
</div>
 <br><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>