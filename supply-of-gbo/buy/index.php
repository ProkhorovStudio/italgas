<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Купить ГБО оптом и в розницу");
$APPLICATION->AddViewContent('header-dynamic-button', 'Перейти в интернет-магазин');
$APPLICATION->AddViewContent('header-button-script', "<script>
    document.addEventListener('DOMContentLoaded', function() {
        var buttons = document.querySelectorAll('.page-top__button a, .page-top__button button');
        buttons.forEach(function(btn) {
            if(btn.textContent.trim() === 'Перейти в интернет-магазин') {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    location.href = 'https://avtogbo.com';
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
        "TEMPLATE_FOR_INC" => "/includes/include_area/buy.php"
    ),
    false
);
?><div class="content">
	<div class="block-text-image-left">
		<div class="block-text-image-left__text">
			<h4><a href="https://avtogbo.com/" title="Магазин ГБО №1">Avtogbo.com</a>&nbsp;— Магазин ГБО</h4>
 <br>
			<p>
				 Все необходимые товары по&nbsp;установке, настройке и&nbsp;отладке ГБО для вашего автомобиля есть в&nbsp;нашем интернет-магазине по&nbsp;привлекательным ценам. Мы&nbsp;осуществляем продажу ГБО оптом и&nbsp;в&nbsp;розницу: комплектов ГБО и&nbsp;комплектующих. Наш магазин будет вашим отличным помощником, консультантом и&nbsp;гидом в&nbsp;мире систем газобаллонного оборудования для автомобилей.
			</p>
 <br>
			<ul>
				<li>1500 наименований ГБО доступны для заказа 24/7</li>
				<li>Подробные описания, фото, инструкции, сертификаты</li>
				<li>Актуальные остатки, удобный поиск и&nbsp;подбор товаров, online оплата</li>
				<li>Баланс расчётов, история заказов, бонусы в&nbsp;личном кабинете</li>
			</ul>
		</div>
		<div class="block-text-image-left__image">
 <img alt="Интернет-магазин ГБО №1" src="/upload/medialibrary/ab5/ab5effb4ed5e1b2649237cc9e729934a.jpg">
		</div>
	</div>
	<p>
		 &nbsp;
	</p>
	<h3>Магазин ГБО</h3>
	<p>
		 В интернет-магазине вы можете купить качественное газобаллонное оборудование (ГБО) для автомобиля от ведущих мировых производителей: OMVL, Emer,&nbsp;SAVER, KME, FARO. Всегда в наличии комплекты ГБО 4 и 4+ поколения, а также отдельные компоненты ГБО и запасные части. Широкий ассортимент пропановых и метановых баллонов российского и зарубежного производства. Профессиональное оборудование для мастеров-установщиков. Одним словом все, что может понадобиться для установки, ремонта и обслуживания ГБО.
	</p>
	<h4>Купить ГБО оптом</h4>
<p><b>Зарегистрируйтесь и заказывайте оборудование самостоятельно</b></p>
<p>Забудьте об ожидании на линии &mdash; оформляйте заявки на газовое оборудование в любое удобное время прямо на сайте. Ваш заказ автоматически поступит менеджеру, закреплённому за вашим регионом. Он свяжется с вами и согласует все детали в течение одного рабочего дня.</p>
<p><b>После регистрации вам станут доступны:</b></p>
<ul>
	<li>оптовые цены на всё оборудование;</li>
	<li>актуальные остатки на вашем складе.</li>
</ul>
<p><b>Как зарегистрироваться?</b></p>
<p>При заполнении формы обязательно выберите тип аккаунта &laquo;Юридическое лицо&raquo;. В течение рабочего дня менеджер проверит данные и активирует оптовые цены в вашем личном кабинете.</p>

	<h4>Купить ГБО в розницу</h4>
	<p>
		 Приобрести комплекты и комплектующие ГБО в розницу можно в нашем интернет-магазине <a href="http://avtogbo.com/">avtogbo.com</a>, а также на маркетплейсах:
	</p>
	<ul>
		<li>OZON — <a href="https://www.ozon.ru/seller/italgaz/products/">ИТАЛГАЗ на Ozon</a></li>
		<li>Wildberries — <a href="https://www.wildberries.ru/seller/898760">ИТАЛГАЗ на Wildberries</a></li>
	</ul>
	 <!-- ===== ПЛАШКА: Важная информация для автовладельцев ===== --> <style>
  .wblock { border: 2px solid #e07b00; border-radius: 10px; background: #fff8f0; overflow: hidden; box-shadow: 0 2px 8px rgba(224,123,0,0.10); margin: 16px 0; }
  .wblock__header { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 20px; cursor: pointer; background: #fff3e0; transition: background 0.2s; user-select: none; }
  .wblock__header:hover { background: #ffe5bb; }
  .wblock__header-left { display: flex; align-items: center; gap: 10px; }
  .wblock__icon { font-size: 22px; flex-shrink: 0; }
  .wblock__title { font-size: 15px; font-weight: 700; color: #c45c00; line-height: 1.4; margin: 0; padding: 0; }
  .wblock__btn { display: flex; align-items: center; gap: 6px; background: #e07b00; color: #fff; border: none; border-radius: 6px; padding: 7px 14px; font-size: 13px; font-weight: 600; cursor: pointer; white-space: nowrap; transition: background 0.2s; flex-shrink: 0; }
  .wblock__btn:hover { background: #c45c00; }
  .wblock__arrow { display: inline-block; transition: transform 0.3s; font-style: normal; }
  .wblock__btn.is-open .wblock__arrow { transform: rotate(180deg); }
  .wblock__body { max-height: 0; overflow: hidden; transition: max-height 0.4s ease, padding 0.3s ease; padding: 0 20px; }
  .wblock__body.is-open { max-height: 900px; padding: 18px 20px 20px; }
  .wblock__divider { border: none; border-top: 1px solid #f0d0a0; margin: 0 0 16px; }
  .wblock__section { margin-bottom: 16px; }
  .wblock__section-title { margin: 0 0 6px; font-size: 14px; font-weight: 700; color: #c45c00; text-transform: uppercase; letter-spacing: 0.03em; }
  .wblock__section-text { margin: 0; font-size: 14px; color: #444; line-height: 1.6; }
  .wblock__section-text a { color: #e07b00; text-decoration: underline; }
  .wblock__section-text a:hover { color: #c45c00; }
  .wblock__footer { margin-top: 16px; padding-top: 14px; border-top: 1px solid #f0d0a0; font-size: 14px; color: #444; }
  .wblock__footer a { color: #e07b00; font-weight: 600; text-decoration: underline; }
  .wblock__footer a:hover { color: #c45c00; }
</style>
	<div class="wblock">
		<div class="wblock__header" onclick="wblockToggle()">
			<div class="wblock__header-left">
 <span class="wblock__icon">⚠️</span> <span class="wblock__title">Важная информация для розничных клиентов (автовладельцев) — обязательно ознакомьтесь перед покупкой</span>
			</div>
 <button class="wblock__btn" id="wblockBtn" onclick="event.stopPropagation(); wblockToggle()">
			Подробнее <i class="wblock__arrow" id="wblockArrow">▼</i> </button>
		</div>
		<div class="wblock__body" id="wblockBody">
			<hr class="wblock__divider">
			<div class="wblock__section">
				<p class="wblock__section-title">
					 Техническая поддержка
				</p>
				<p class="wblock__section-text">
					 Техническая поддержка предоставляется исключительно авторизованным установочным центрам и не распространяется на физических лиц (автовладельцев). По всем техническим вопросам обращайтесь напрямую в авторизованные СТО OMVL или SAVER:&nbsp;<a href="https://omvlgbo.ru/services/" target="_blank">omvlgbo.ru/services/</a>.
				</p>
			</div>
			<div class="wblock__section">
				<p class="wblock__section-title">
					 Гарантия на оборудование
				</p>
				<p class="wblock__section-text">
					 Полная заводская гарантия действует только при условии установки и дальнейшего обслуживания в авторизованном сервисном центре OMVL или SAVER:&nbsp;<a href="https://omvlgbo.ru/services/" target="_blank">omvlgbo.ru/services/</a>.<br>
					 При самостоятельной покупке гарантия распространяется исключительно на отсутствие заводского брака — срок <strong>14 дней</strong>.
				</p>
			</div>
			<div class="wblock__section">
				<p class="wblock__section-title">
					 Подбор оборудования
				</p>
				<p class="wblock__section-text">
					 Подбор комплекта и комплектующих под ваш автомобиль осуществляется только в установочном центре. Специалисты компании не производят подбор оборудования для автовладельцев.
				</p>
			</div>
			<div class="wblock__footer">
				 📍 Список авторизованных СТО OMVL и SAVER:&nbsp;<a href="https://omvlgbo.ru/services/" target="_blank">omvlgbo.ru/services/</a>
			</div>
		</div>
	</div>
	 <script>
  function wblockToggle() {
    var body  = document.getElementById('wblockBody');
    var btn   = document.getElementById('wblockBtn');
    var arrow = document.getElementById('wblockArrow');
    var open  = body.classList.toggle('is-open');
    btn.classList.toggle('is-open', open);
    btn.firstChild.textContent = open ? 'Свернуть ' : 'Подробнее ';
  }
</script> <!-- ===== /ПЛАШКА ===== --> <br>
 <br>
 <br>
	<h4>Установить ГБО</h4>
	<p>
		 Если вы хотите заказать установку ГБО в своем городе, рекомендуем воспользоваться удобным сервисом подбора ближайшего к 
		<!--noindex--><a rel="nofollow" target="_blank" href="https://omvlgbo.ru/services">вам установочного центра ГБО</a><!--/noindex-->.
	</p>
	<p>
		 По всем вопросам можете обращаться по многоканальному телефону +7 495 640-01-03.
	</p>
	<p>
		 &nbsp;
	</p>
 <a href="https://avtogbo.com/" class="button button_secondary">Перейти в интернет-магазин</a><br>
</div>
<br><? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>