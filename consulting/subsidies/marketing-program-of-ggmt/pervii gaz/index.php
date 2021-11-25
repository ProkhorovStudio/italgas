<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Первый раз — первый газ NEW!");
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
		<h2 class="mb-m">Ощутите экономию уже сейчас!</h2>
		<div class="h6 mb-m">
			<p>
				 Примите участие в&nbsp;новой программе, установите газобаллонное оборудование и получите скидку 20% на КПГ сроком на 3 года!<br>
			</p>
			<p>
				 EcoGas — наиболее экономичное, экологичное и безопасное моторное топливо.
			</p>
			<p>
			</p>
			<p>
				 &nbsp;
			</p>
			<p>
			</p>
			<h3>Всего 3 шага до экономии: </h3>
			<p>
			</p>
			<p>
				 &nbsp;
			</p>
			<p>
			</p>
			<div class="step">
				<div class="step__points">
					<div class="step__item">
						<div class="step__number step__number_large">
							 1
						</div>
						<div class="step__text">
							<div class="h3 step__title">
								 Шаг 1
							</div>
							<p>
								 Установите ГБО в одном из партнерских пунктов по переоборудованию. После подтверждения технической возможности перевода автомобиля на КПГ — обратитесь в удобный для Вас партнерский пункта по переоборудованию и техническому обслуживанию для установки ГБО.
							</p>
						</div>
					</div>
					 <!-- /step__item -->
					<div class="step__item">
						<div class="step__number step__number_large">
							 2
						</div>
						<div class="step__text">
							<div class="h3 step__title">
								 Шаг 2
							</div>
							<p>
								 После переоборудования автомобиля подготовьте пакет документов и направьте в адрес регионального представительства <a href="https://gazprom-agnks.ru/contacts">(подробности)</a>
							</p>
						</div>
					</div>
					 <!-- /step__item -->
					<div class="step__item">
						<div class="step__number step__number_large">
							 3
						</div>
						<div class="step__text">
							<div class="h3 step__title">
								 Шаг 3
							</div>
							<p>
								 Заключите договор и заправляйтесь EcoGas со скидкой 20% - 3 года!
							</p>
						</div>
					</div>
					 <!-- /step__item -->
				</div>
				<div class="step__final step__final_desktop">
				</div>
			</div>
			 <!-- /step -->
			<div class="step__button">
				<div class="step__final step__final_mobile">
				</div>
				<p>
				</p>
			</div>
		</div>
	</div>
</div>
<div class="ptb-xx">
	<div class="content">
		<p>
		</p>
		<p>
			 Внимание! Участником акции может стать юридическое лицо или ИП, которое имеет транспортное средство на правах собственности или на правах аренды (в том числе на условиях лизинга).
		</p>
 <br>
		<p>
		</p>
		<p>
			 &nbsp;
		</p>
		<p>
 <i><span style="font-size: 9pt;">* Данное предложение не является публичной офертой.</span></i><br>
 <i><span style="font-size: 9pt;">
			** Выбор участника Программы производится исходя из коммерческой эффективности конкретного участника Программы для Организатора.</span></i><br>
 <i><span style="font-size: 9pt;">
			*** Организатор вправе отказать в участии в Программе без объяснения причин.</span></i><br>
		</p>
	</div>
</div>
 <br><? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>