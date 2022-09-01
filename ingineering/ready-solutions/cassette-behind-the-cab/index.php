<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Кассета за кабину");
$APPLICATION->AddViewContent('header-dynamic-button', 'Рассчитать проект');
$APPLICATION->AddViewContent('header-button-script', "<script data-b24-form='click/66/62uq00' data-skip-moving='true'  > (function(w,d,u){ var
s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0); var
h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h); })
(window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_66_62uq00.js'); </script>");
$APPLICATION->IncludeComponent(
    "neti:inc.header",
    ".default",
    array(
        "COMPONENT_TEMPLATE" => ".default",
        "TEMPLATE_FOR_INC" => "/includes/include_area/cassette_behind.php"
    ),
    false
);
?><div class="pt-xx universal">
	<div class="content">
		<div class="block-text-image-left">
			<div class="block-text-image-left__text">
				<h3>Кассета за кабину «ITALGAS» (КЗК ITALGAS)</h3>
				<p>
					 Кассета за кабину (далее – КЗК ITALGAS) - это решение продиктованное временем и запросом потребителей.
				</p>
				<p>
					 &nbsp;
				</p>
				<div class="mb-l">
					<div class="g-row g-row_s-narrow">
						<div class="g-col g-col_50">
 <figure data-aos="fade-up" data-aos-easing="ease-in"> <img alt="1.jpg" src="/upload/medialibrary/072/3lv4ssowye7c9dnxj4ukvw79coga964u.jpg" title="1.jpg"> <figcaption>Установка двухрядной кассеты за кабину на SCANIA R410A6X2LA</figcaption> </figure>
						</div>
						<div class="g-col g-col_50">
 <figure data-aos="fade-up" data-aos-easing="ease-in"> <img alt="IMG-20200402-WA0023.jpg" src="/upload/medialibrary/34b/ab5bz765vxyv2mwkeg8ue4k8gexuk996.jpg" title="IMG-20200402-WA0023.jpg"> <figcaption>Кассета за кабину «ITALGAS» </figcaption> </figure>
						</div>
					</div>
				</div>
				<p>
				</p>
				<p>
				</p>
				 Ключевой аспект для транспортной компании – время, а значит(следовательно) автомобиль должен двигаться с минимальным количеством остановок и заправок.
				<p>
				</p>
				<p>
 <b>Решение ITALGAS</b> позволяет увеличить пробег газового автомобиля более чем в полтора раз, обеспечив свыше 1200 км безостановочного движения.
				</p>
				<p>
 <b>ООО «Автогаз Инжиниринг» </b> - является ведущей инжиниринговой компанией в России по разработке технологий для перевода техники на газовое топливо и доработке серийных автомобилей.
				</p>
				<p>
					 КЗК ITALGAS - это воплощение инженерной мысли собственного конструкторского бюро, зарекомендовавшее себя на рынке как эталон качества и технологий. Решение выпускается в промышленных масштабах, а нашими клиентами являются десятки компаний, такие как Скания Русь, Алроса, DELCO и другие.
				</p>
				<p>
					 Решение выпускается в промышленных масштабах и установлено на сотнях автомобилей крупнейших перевозчиков России.
				</p>
 <br>
				 <iframe width="1200" height="650" src="https://www.youtube.com/embed/cxBDrup-ckc" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen="">
				</iframe> <br>
 <br>
				<h4>Преимущества решения КЗК ITALGAS:</h4>
 <br>
				<ul>
					<li> Экономия до 40000 рублей в месяц за счёт сокращения количества заправок и увеличения пробега; </li>
					<li> Серийное производство и типовая схема установки;</li>
					<li>Компоненты OEM качества и передовые технологии;</li>
					<li>Оперативная поставка полного комплекта и постоянное наличие запасных частей; </li>
					<li>Крупнейшая в России дилерская сеть. </li>
				</ul>
 <br>
 <br>
			</div>
 <br>
			<div class="pt-xxl">
				<div class="content">
					<div class="mb-l">
						<div class="g-row g-row_between g-row_middle g-row_m-wrap">
							<div class="g-col g-col_m-100 mb-mm">
								<div class="h2">
									 Фотогалерея реализованных проектов «Кассета за кабину»
								</div>
							</div>
							<div class="g-col g-col_m-100">
 <a href="https://new.italgas.ru/ingineering/completed-projects/?bitrix_include_areas=N" class="button button_fourth">Все работы</a>
							</div>
						</div>
					</div>
					 <? $GLOBALS['arrFilter'] = array("SECTION_ID" => 11);

            $APPLICATION->IncludeComponent(
	"bitrix:news.list", 
	"photo-work", 
	array(
		"COMPONENT_TEMPLATE" => "photo-work",
		"IBLOCK_TYPE" => "info",
		"IBLOCK_ID" => "19",
		"NEWS_COUNT" => "4",
		"SORT_BY1" => "ACTIVE_FROM",
		"SORT_ORDER1" => "DESC",
		"SORT_BY2" => "SORT",
		"SORT_ORDER2" => "ASC",
		"FILTER_NAME" => "arrFilter",
		"FIELD_CODE" => array(
			0 => "",
			1 => "",
		),
		"PROPERTY_CODE" => array(
			0 => "",
			1 => "",
		),
		"CHECK_DATES" => "Y",
		"VIEW_MODE" => "LINE",
		"SHOW_PARENT_NAME" => "Y",
		"DETAIL_URL" => "",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"CACHE_TYPE" => "A",
		"CACHE_TIME" => "36000000",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"PREVIEW_TRUNCATE_LEN" => "",
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"SET_TITLE" => "N",
		"SET_BROWSER_TITLE" => "Y",
		"SET_META_KEYWORDS" => "Y",
		"SET_META_DESCRIPTION" => "Y",
		"SET_LAST_MODIFIED" => "N",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"ADD_SECTIONS_CHAIN" => "Y",
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"PARENT_SECTION" => "",
		"PARENT_SECTION_CODE" => "",
		"INCLUDE_SUBSECTIONS" => "Y",
		"STRICT_SECTION_CHECK" => "N",
		"PAGER_TEMPLATE" => ".default",
		"DISPLAY_TOP_PAGER" => "N",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"PAGER_TITLE" => "Новости",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"SET_STATUS_404" => "N",
		"SHOW_404" => "N",
		"MESSAGE_404" => ""
	),
	false
);
            ?>
				</div>
			</div>
 <br>
		</div>
 <br>
	</div>
</div>
 <br><? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>