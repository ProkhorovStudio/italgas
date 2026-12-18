<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Регистрация ГБО");
$APPLICATION->AddViewContent('header-dynamic-button', 'Задать вопрос');
$APPLICATION->AddViewContent('header-button-script', "<script>
    document.addEventListener('DOMContentLoaded', function() {
        var buttons = document.querySelectorAll('.page-top__button a, .page-top__button button');
        buttons.forEach(function(btn) {
            if(btn.textContent.trim() === 'Задать вопрос') {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    location.href = 'https://max.ru/id5047179754_bot';
                });
            }
        });
    });
</script>");
$APPLICATION->IncludeComponent(
    "neti:inc.header",
    ".default",
    array(
        "COMPONENT_TEMPLATE" => ".default",
        "TEMPLATE_FOR_INC" => "/includes/include_area/registration_gbo.php"
    ),
    false
);
?><div class="ptb-xx">
	<div class="content">
		<p>
		</p>
		<h1>Установка ГБО и регистрация в ГИБДД в 2026-м году: пошаговая инструкция</h1>
		<h2><br>
 </h2>
		<h2>Выбор установочного центра</h2>
		<p>
 <br>
		</p>
		<p>
			 Критерии выбора сервиса:
		</p>
		<ul>
			<li>крупная компания с официальной гарантией на работы и оборудование, работающая напрямую с поставщиками;</li>
			<li>удобное расположение (для установки, экспертиз и последующих ТО);</li>
			<li>наличие помощи в регистрации в ГИБДД, рассрочки, участия в программе субсидирования, бонусов и акций;</li>
			<li>положительные отзывы клиентов.</li>
		</ul>
		<blockquote>
 <br>
			 &nbsp; &nbsp; &nbsp;Список авторизованных сервисов OMVL и SAVER: <a href="https://omvlgbo.ru/services/">https://omvlgbo.ru/services/</a>
		</blockquote>
		<h2><br>
 </h2>
		<h2>Шаг 1. Предварительная техническая экспертиза (ПТЭ)</h2>
		<p>
 <br>
		</p>
		<p>
			 Получите заключение в аккредитованной испытательной лаборатории (АИЛ) напрямую или через установочный центр.
		</p>
		<p>
 <strong>Необходимые документы:</strong>
		</p>
		<ul>
			<li>паспорт собственника ТС;</li>
			<li>СНИЛС;</li>
			<li>ПТС;</li>
			<li>СТС.</li>
		</ul>
		<p>
 <strong>Необходимые фото автомобиля:</strong>
		</p>
		<ul>
			<li>спереди и сзади (с читаемым гос. номером);</li>
			<li>справа и слева;</li>
			<li>идентификационная табличка;</li>
			<li>VIN-номер;</li>
			<li>открытый капот;</li>
			<li>места установки баллона/баллонов.</li>
		</ul>
		<h2><br>
 </h2>
		<h2>Шаг 2. Разрешение на установку ГБО в ГИБДД</h2>
		<p>
 <br>
		</p>
		<p>
			 Подайте заявление в МРЭО (лично или по электронной почте — уточнить можно на <a href="https://гибдд.рф/divisions">https://гибдд.рф/divisions</a>.
		</p>
		<p>
 <strong>Госпошлина:</strong> 3 000 ₽<br>
 <strong>Срок рассмотрения:</strong> 1–2 дня.
		</p>
		<p>
 <strong>Необходимые документы:</strong>
		</p>
		<ul>
			<li>паспорт и СНИЛС;</li>
			<li>СТС (оригинал);</li>
			<li>ПТС (оригинал);</li>
			<li>предварительное заключение технической экспертизы (распечатанное, с ЭЦП лаборатории);</li>
			<li>платёжное поручение об оплате госпошлины.</li>
		</ul>
		<p>
 <br>
		</p>
		<p>
 <strong>Результат:</strong> заявление с отметкой ГИБДД.
		</p>
		<h2><br>
 </h2>
		<h2>Установка ГБО</h2>
		<p>
 <br>
		</p>
		<p>
			 Длительность работ: от 4 часов до 2 дней.
		</p>
		<p>
 <strong>После установки проверьте наличие документов:</strong>
		</p>
		<ul>
			<li>заявление-декларация;</li>
			<li>свидетельство ф. 207;</li>
			<li>паспорта на баллоны с отметкой об установке;</li>
			<li>сертификат соответствия на оборудование;</li>
			<li>сертификат соответствия на услуги сервисного центра;</li>
			<li>сертификат соответствия на баллон (при наличии отдельного).</li>
		</ul>
		<h2><br>
 </h2>
		<h2>Шаг 3. Повторное обращение в лабораторию и техосмотр</h2>
		<p>
 <br>
		</p>
		<p>
			 Получите документы:
		</p>
		<ul>
			<li>протокол проверки безопасности конструкции ТС с внесёнными изменениями;</li>
			<li>диагностическую карту (техосмотр) — с увеличенной массой ТС и отметкой о новом виде топлива.</li>
		</ul>
		<h2><br>
 </h2>
		<h2>Шаг 4. Свидетельство о соответствии конструкции ТС требованиям безопасности</h2>
		<p>
 <br>
		</p>
		<p>
			 Обратитесь в то же подразделение технического надзора ГИБДД, подайте документы и предоставьте автомобиль на осмотр.
		</p>
		<p>
 <strong>Госпошлина:</strong> 4 500 ₽<br>
 <strong>Срок рассмотрения:</strong> 1–2 дня.
		</p>
		<p>
 <strong>Необходимые документы:</strong>
		</p>
		<ul>
			<li>паспорт (оригинал + копии первого разворота и страницы с регистрацией);</li>
			<li>предварительное заключение технической экспертизы (с ЭЦП);</li>
			<li>протокол проверки безопасности конструкции (с ЭЦП);</li>
			<li>платёжное поручение об оплате госпошлины;</li>
			<li>паспорта на баллоны с отметкой об установке (копия + оригинал);</li>
			<li>фото маркировки газовых баллонов с читаемыми номерами;</li>
			<li>копия сертификата соответствия на баллоны (при наличии отдельного);</li>
			<li>копия сертификата соответствия установочного центра;</li>
			<li>копия сертификата соответствия на ГБО;</li>
			<li>оригинал формы 207 ЕАЭС и декларация;</li>
			<li>диагностическая карта;</li>
			<li>ПТС и СТС (копия + оригинал).</li>
		</ul>
		<h2><br>
 </h2>
		<h2>Шаг 5. Внесение изменений в ПТС и СТС</h2>
		<p>
 <br>
		</p>
		<p>
			 Обратитесь в ГИБДД и предоставьте автомобиль на осмотр. Документы выдаются в день обращения.
		</p>
		<p>
 <strong>Госпошлина:</strong> 850 ₽ (бумажный ПТС) или 500 ₽ (электронный ПТС).
		</p>
		<p>
 <strong>Необходимые документы:</strong>
		</p>
		<ul>
			<li>паспорт (оригинал + копии);</li>
			<li>свидетельство о соответствии конструкции ТС (копия + оригинал);</li>
			<li>паспорта на баллоны с отметкой об установке;</li>
			<li>оригинал формы 207 ЕАЭС;</li>
			<li>ПТС и СТС (копия + оригинал);</li>
			<li>ОСАГО (оригинал или копия электронного полиса);</li>
			<li>платёжное поручение об оплате госпошлины.</li>
		</ul>
		<p>
 <br>
		</p>
		<h2 class="mb-l" style="text-align: center;">5 шагов легализации переоборудования ТС</h2>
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
							 Получение ПБ
						</div>
						<p>
							 Перечень документов для получения Протокола безопасности конструкции транспортного средства (ПБ):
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
	
	</div>
</div>
 <br><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>