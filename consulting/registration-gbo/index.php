<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Регистрация ГБО");
$APPLICATION->AddViewContent('header-dynamic-button', 'Отправить заявку');
$APPLICATION->AddViewContent('header-button-script', "<script data-b24-form='click/73/5iknrr' data-skip-moving='true'> (function(w,d,u){ var
s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0); var
h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h); })
(window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_73_5iknrr.js'); </script>");
$APPLICATION->IncludeComponent(
    "neti:inc.header",
    ".default",
    array(
        "COMPONENT_TEMPLATE" => ".default",
        "TEMPLATE_FOR_INC" => "/includes/include_area/registration_gbo.php"
    ),
    false
);
?><div class="pt-xx pb-xx pb-m0">
	<div class="content">
		<div class="mb-xxl h6">
			<p>
			</p>
			<h2>Регистрация ГБО в 2021</h2>
			<p>
			</p>
			<p>
				 Cпрос на переоборудование автомобилей для работы на газомоторном топливе в 2020 году вырос на 20%. Однако примерно треть автомобилистов откладывают установку из-за необходимости регистрировать ГБО. Жизненный опыт наших сограждан подсказывает, что лишний раз не стоит ввязываться во всевозможные регистрационно-оформительские процедуры. Это не только дополнительные расходы, но и эмоциональные издержки. Да, цифровая трансформация госуслуг меняет ситуацию в лучшую сторону, однако что делать с ГБО, равно как и с другим автотюнингом, абсолютное большинство автовладельцев не знает, доверяя решение этого вопроса установщику… или отказываясь от «внесения изменений в конструкцию транспортного средства» до лучших времен.
			</p>
			<p>
				 Давайте разбираться, так ли все сложно на самом деле.
			</p>
		</div>
		<h2 class="mb-l">5 этапов легализации переоборудования ТС</h2>
		<div class="step">
			<div class="step__points">
				<div class="step__item">
					<div class="step__number step__number_large">
						 1
					</div>
					<div class="step__text">
						<div class="h3 step__title">
							 Получение ПТЭ
						</div>
						<p>
							 Получение предварительной технической экспертизы (ПТЭ) в ИЛ
						</p>
						<div class="step__link">
 <a href="#" class="link-underline link-underline_light js-popup-link" data-link="step1">Показать все</a>
						</div>
					</div>
				</div>
				 <!-- /step__item -->
				<div class="step__item">
					<div class="step__number step__number_large">
						 2
					</div>
					<div class="step__text">
						<div class="h3 step__title">
							 Разрешение от ГИБДД
						</div>
						<p>
							 Получение разрешения от ГИБДД
						</p>
						<div class="step__link">
 <a href="#" class="link-underline link-underline_light js-popup-link" data-link="step2">Показать все</a>
						</div>
					</div>
				</div>
				 <!-- /step__item -->
				<div class="step__item">
					<div class="step__number step__number_large">
						 3
					</div>
					<div class="step__text">
						<div class="h3 step__title">
							 Одобрение протокола безопасности
						</div>
						<p>
							 Перечень документов для получения одобрения Протокола безопасности конструкции транспортного средства (ПБ):
						</p>
						<div class="step__link">
 <a href="#" class="link-underline link-underline_light js-popup-link" data-link="step3">Показать все</a>
						</div>
					</div>
				</div>
				 <!-- /step__item -->
				<div class="step__item">
					<div class="step__number step__number_large">
						 4
					</div>
					<div class="step__text">
						<div class="h3 step__title">
							 Получения ССКТС
						</div>
						<p>
							 Перечень документов в ГИБДД для получения ССКТС (свидетельство о безопасности конструкции транспортного средства после внесенных изменений):
						</p>
						<div class="step__link">
 <a href="#" class="link-underline link-underline_light js-popup-link" data-link="step4">Показать все</a>
						</div>
					</div>
				</div>
				 <!-- /step__item -->
				<div class="step__item">
					<div class="step__number step__number_large">
						 5
					</div>
					<div class="step__text">
						<div class="h3 step__title">
							 Внесение изменений в ПТС и СТС
						</div>
						<p>
							 Подача документов на внесение изменений в ПТС и СТС в ГИБДД
						</p>
						<div class="step__link">
 <a href="#" class="link-underline link-underline_light js-popup-link" data-link="step5">Показать все</a>
						</div>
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
			 <script data-b24-form='click/73/5iknrr' data-skip-moving='true'> (function(w,d,u){ var
                        s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0); var
                        h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h); })
                    (window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_73_5iknrr.js'); </script> <a href="#" class="button button_primary">Регистрация ГБО</a>
		</div>
	</div>
</div>
 <br><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>