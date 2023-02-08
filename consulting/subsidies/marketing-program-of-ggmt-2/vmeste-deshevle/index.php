<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("АКЦИЯ «ВМЕСТЕ ДЕШЕВЛЕ, СКИДКА НА ГАЗ ПРИ ПОКУПКЕ КОФЕ»");
$APPLICATION->AddViewContent('header-dynamic-button', 'Оставить заявку');
$APPLICATION->AddViewContent('header-button-script', "<script data-b24-form='click/64/itkue2' data-skip-moving='true'> (function(w,d,u){ var
s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0); var
h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h); })
(window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_64_itkue2.js'); </script>");
$APPLICATION->IncludeComponent(
    "neti:inc.header",
    ".default",
    array(
        "COMPONENT_TEMPLATE" => ".default",
        "TEMPLATE_FOR_INC" => "/includes/include_area/eco_city.php"
    ),
    false
);
?><div class="ptb-xx">
	<div class="content">
		<h3>Примите участие в Акции и получите скидку в 2 рубля на каждый м3 КПГ в чеке при заправке на АГНКС сети «Газпром» и одновременной покупке кофе в дорогу.&nbsp;</h3>
 <br>
		<div class="h6 mb-m">
			<p>
				 Участником Акции может стать физическое лицо, производящее оплату за товар наличными денежными средствами или банковской картой.<br>
			</p>
			<p>
				 Сроки проведения Акции: по 30.06.2023.&nbsp;
			</p>
			<p>
				 Сегодня Акция действует на 81 АГНКС «Газпром газомоторное топливо»
			</p>
			<p>
				 Посмотреть список АГНКС на которых действуют акция можно на сайте:&nbsp;<a href="https://gazprom-agnks.ru/offers/akciya-vmeste-deshevle-skidka-na-gaz-pri-pokupke-kofe">gazprom-agnks.ru</a>
			</p>
		</div>
	</div>
</div>
 <br><? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>