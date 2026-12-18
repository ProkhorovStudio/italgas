<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("show_content_menu", "Y");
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
$APPLICATION->SetTitle("Клиентам");
$APPLICATION->IncludeComponent(
    "neti:inc.header",
    ".default",
    array(
        "COMPONENT_TEMPLATE" => ".default",
        "TEMPLATE_FOR_INC" => "/includes/include_area/for_clients.php"
    ),
    false
);
?><div class="pt-xx universal">
	<div class="content">
		<div class="mb-l">
			 <?$APPLICATION->IncludeComponent(
	"bitrix:menu",
	"top_standart",
	Array(
		"ALLOW_MULTI_SELECT" => "N",
		"CHILD_MENU_TYPE" => "",
		"COMPONENT_TEMPLATE" => "top_standart",
		"DELAY" => "N",
		"MAX_LEVEL" => "1",
		"MENU_CACHE_GET_VARS" => "",
		"MENU_CACHE_TIME" => "3600",
		"MENU_CACHE_TYPE" => "N",
		"MENU_CACHE_USE_GROUPS" => "Y",
		"ROOT_MENU_TYPE" => "top_standart",
		"USE_EXT" => "N"
	)
);?>
		</div>
		<p class="mb-l">
		</p>
		<p class="block-text-image-left-small">
		</p>
		<div class="block-text-image-left-small__title">
			<div class="block-text-image-left-small__title_block">
			</div>
		</div>
		<div class="block-text-image-left-small__text">
			<h4>Гарантия OMVL и Saver</h4>
			<p>
				 Газобаллонное оборудование (ГБО) OMVL и SAVER, в силу своей популярности, устанавливается многими сервисами, в том числе неавторизованными. Несмотря на высокое качество оборудования OMVL и SAVER, неправильная установка отдельных компонентов может привести к неисправностям или прекращению работы системы. Настоятельно рекомендуем устанавливать ГБО OMVL и SAVER в авторизованных сервисах, указанных на официальных бренд-сайтах <a href="https://omvlgbo.ru/">omvlgbo.ru</a> и <a href="https://saver-gas.com/">saver-gas.com</a>.
			</p>
			<p>
			</p>
			<h4>Гарантия при установке ГБО в авторизованном сервисе</h4>
			<p>
				 Внимание! Убедитесь, что Вам выдали правильно заполненный гарантийный талон, поставляемый с комплектом, с указанием гарантии:
			</p>
			<ul>
				<li>OMVL&nbsp;—&nbsp;5 лет;</li>
				<li>SAVER&nbsp;—&nbsp;3 года.</li>
			</ul>
			<div class="sert">
				<p>
				</p>
				<h4>Образец гарантийного талона OMVL</h4>
 <br>
				<div class="sert">
					<div class="js-fansybox">
 <a href="/upload/medialibrary/8a1/333.jpg" data-fancybox="gallery"> <img width="250" alt="eb763f1ecc38a0694f65c6e6edb6d759.jpg" src="/upload/medialibrary/5b1/p0q1jo47h2yupku8u67djcnttaf4zsux.jpg" height="362" title="eb763f1ecc38a0694f65c6e6edb6d759.jpg"> </a> <a href="/upload/medialibrary/e3a/o2.jpg" data-fancybox="gallery"> <img width="250" alt="15fa6a3e15f219231f9eec065065b8c9.jpg" src="/upload/medialibrary/558/01chgs77yxohb8vyhxcfbag1xchzdxp9.jpg" height="362" title="15fa6a3e15f219231f9eec065065b8c9.jpg"> </a> <a href="/upload/medialibrary/e3a/o3.jpg" data-fancybox="gallery"> <img width="250" alt="fa486fd48b5f73852287159f77a220e5.jpg" src="/upload/medialibrary/e8e/csqt13m9gt8irv2dymiqo8t227xrwanh.jpg" height="362" title="fa486fd48b5f73852287159f77a220e5.jpg"> </a> <a href="/upload/medialibrary/e3a/o4.jpg" data-fancybox="gallery"> <img width="250" alt="622c2fb96bff6a180b2f59531d4dcd94.jpg" src="/upload/medialibrary/1f8/3z3vhktq7zjdihhy3n6hlqaqzxkhdky9.jpg" height="362" title="622c2fb96bff6a180b2f59531d4dcd94.jpg"> </a><br>
 <br>
					</div>
				</div>
				<p>
				</p>
				<p>
					 Гарантия действует при соблюдении правил эксплуатации, указанных в гарантийном талоне, и регламента техобслуживания ГБО. Межсервисный интервал - 10 000 км для ГБО на пропане и 15 000 км для ГБО на метане. Уточняйте заранее стоимость периодического технического обслуживания.
				</p>
				<p>
					 После регистрации гарантийного талона на сайте <a href="https://omvlgbo.ru">omvlgbo.ru</a> Вы получите инструкцию по эксплуатации и сможете оставить отзыв о работе установочного центра. Далее, после подтверждения данных, указанных в зарегистрированном талоне, Вам станет доступна опция <a href="https://omvlgbo.ru/press/edinaya-garantiya/">«Единая Гарантия OMVL/SAVER»</a>! Зарегистрируйте гарантийный талон или убедитесь (<a href="https://omvlgbo.ru/warranty/check/">проверка гарантийного талона</a>), что это уже сделал сотрудник авторизованного сервисного центра.
				</p>
				<p>
					 &nbsp;
				</p>
				<div class="g-col">
					<p>
 <a href="https://omvlgbo.ru/warranty/registration/" class="button button_secondary">Регистрация гарантийного талона</a>
					</p>
				</div>
				<p>
				</p>
				<p>
					 &nbsp;
				</p>
				<h4>Гарантия при установке ГБО в неавторизованном сервисе</h4>
				<p>
					 В данном случае гарантийные обязательства перед конечным потребителем несет непосредственно сервисный центр, установивший оборудование. Условия гарантии, межсервисный интервал и стоимость обслуживания системы в гарантийный период определяются сервисным центром.
				</p>
				<p>
					 &nbsp;
				</p>
				<h4>Порядок обращения по гарантии</h4>
				<p>
					 Претензии к качеству работы ГБО OMVL/SAVER необходимо направлять непосредственно в сервисный центр, выполнивший работы по установке.
				</p>
				<p>
					 В случае невозможности разрешения вопроса по месту установки, пришлите описание претензии, приложив скан/фото всех страниц гарантийного талона. Обращение можно направить по email <a href="mailto:support@italgas.ru">support@italgas.ru</a> либо через форму «Написать претензию».
				</p>
				<p>
					 &nbsp;
				</p>
				<div class="g-col">
					 <script data-b24-form='click/78/h8ap3v' data-skip-moving='true'>
        (function(w,d,u){
                var s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0);
                var h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h);
        })(window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_78_h8ap3v.js');
</script> <a href="#" class="button button_primary">Написать претензию</a>
				</div>
				<p>
				</p>
				<p>
					 &nbsp;
				</p>
				<p>
					 К рассмотрению принимаются претензии только в отношении ГБО OMVL/SAVER, установленного на авторизованном сервисе, и только при наличии правильно заполненного гарантийного талона, поставляемого с комплектом.
				</p>
				<p>
					 Если Вы находитесь вдали от места установки (далее 300 км) и у Вас активирована опция «Единая Гарантия OMVL/SAVER», Вы можете оставить заявку по номеру <a href="tel:88003330717">8 (800) 333-07-17</a>, сообщив данные гарантийного талона или заполните форму на сайте <a href="https://omvlgbo.ru/">omvlgbo.ru</a>&nbsp;- <a href="https://b24-5r52nz.bitrix24.site/crm_form_zxzu3/">Форма обращения по Единой Гарантии</a>. После проверки обращения мы предложим Вам ближайший авторизованный сервис для диагностики ГБО и проведения гарантийного ремонта.
				</p>
				<p>
					 &nbsp;
				</p>
			</div>
		</div>
	</div>
</div>
 <br><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>