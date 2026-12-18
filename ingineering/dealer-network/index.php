<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("show_map", "Y");
$APPLICATION->AddViewContent('header-dynamic-button', 'Стать партнером');
$APPLICATION->AddViewContent('header-button-script', "<script data-b24-form='click/79/yk4xog' data-skip-moving='true'> (function(w,d,u){ var
s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0); var
h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h); })
(window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_79_yk4xog.js'); </script>");
$APPLICATION->SetTitle("Дилерская сеть");
$APPLICATION->IncludeComponent(
    "neti:inc.header",
    ".default",
    array(
        "COMPONENT_TEMPLATE" => ".default",
        "TEMPLATE_FOR_INC" => "/includes/include_area/ing_dealer_network.php"
    ),
    false
);
?><div class="pt-xx universal">
	<div class="content">
		<div class="mb-l">
			 ООО «Автогаз Инжиниринг» осуществляет установку и&nbsp;сервисное обслуживание транспорта через авторизованные дилерские центры по&nbsp;всей стране. В&nbsp;2021 году дилерская есть ITALGAS увеличилась до&nbsp;16&nbsp;дилерских центров в&nbsp;Центральном, Южном, Приволжском и&nbsp;Уральском округах России.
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
		"OFFICE_TYPE" => array("5")
	)
);?>
		</div>
	</div>
</div><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>