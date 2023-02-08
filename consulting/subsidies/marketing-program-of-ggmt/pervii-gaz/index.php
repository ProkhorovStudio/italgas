<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Первый раз — первый газ!");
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
        "TEMPLATE_FOR_INC" => "/includes/include_area/eco_gas.php"
    ),
    false
);
?><div class="ptb-xx">
	<div class="content">
		<h2 class="mb-m">Ощутите экономию уже сейчас<br>
 </h2>
		<div class="h6 mb-m">
			<p>
 <i><span style="color: #00b870;">Eco</span><span style="color: #316ec8;">Gas</span>&nbsp;— наиболее экономичное, экологичное и безопасное моторное топливо.</i><br>
			</p>
			<p>
 <b>Всего&nbsp;3 шага&nbsp;до экономии</b><br>
			</p>
			<ol>
				<li>Свяжитесь с&nbsp;региональным представительством&nbsp;ООО «Газпром газомоторное топливо»&nbsp;</li>
				<li>
				Установите ГБО в партнерском сервисном центре</li>
				<li>
				Заключите договор поставки природного газа EcoGas с арендой ГБО</li>
			</ol>
			<p>
				 Срок действия акции (период заключения договора) до 31.12.2023. Период акции может быть изменен по решению ООО "Газпром газомоторное топливо".<br>
			</p>
			<p>
 <span style="color: #00bef2;">Внимание! Участником акции может стать юридическое лицо или ИП,&nbsp;которое&nbsp;имеет транспортное средство на&nbsp;правах собственности&nbsp;или на правах аренды (в том числе на условиях лизинга).</span><br>
			</p>
			<p>
				 Пользуйтесь преимуществами аренды или выкупите оборудование.<br>
			</p>
			<p>
				 Вы можете продолжать аренду оборудования или выкупить его по остаточной стоимости (при истечении нормативного срока эксплуатации либо досрочном расторжении договора).
			</p>
			<p>
 <span style="color: #00bef2;"><a href="https://gazprom-agnks.ru/contacts/" target="_blank">КОНТАКТЫ РЕГИОНАЛЬНЫХ ПРЕДСТАВИТЕЛЬСТВ</a>&nbsp;</span><a href="https://gazprom-agnks.ru/contacts/" target="_blank">ООО "ГАЗПРОМ ГАЗОМОТОРНОЕ ТОПЛИВО"</a><br>
			</p>
			<p>
 <i><span style="color: #c2c2c2; font-size: 9pt;">* Данное предложение не является публичной офертой.</span></i><br>
 <i><span style="color: #c2c2c2; font-size: 9pt;">
				** Выбор участника Программы производится исходя из коммерческой эффективности конкретного участника Программы для Организатора.</span></i><br>
 <i><span style="color: #c2c2c2; font-size: 9pt;">
				*** Организатор вправе отказать в участии в Программе без объяснения причин.</span></i><br>
			</p>
			<p>
				 Файлы акции можно посмотреть на сайте:&nbsp;<a href="https://gazprom-agnks.ru/offers/pervyy-raz-pervyy-gaz">gazprom-agnks.ru.</a>
			</p>
		</div>
	</div>
</div>
 <br><? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>