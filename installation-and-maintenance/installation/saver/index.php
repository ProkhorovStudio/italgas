<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("SAVER");
$APPLICATION->AddViewContent('header-dynamic-button', 'Записаться на установку');
$APPLICATION->AddViewContent('header-button-script', "<script>
    document.addEventListener('DOMContentLoaded', function() {
        var buttons = document.querySelectorAll('.page-top__button a, .page-top__button button');
        buttons.forEach(function(btn) {
            if(btn.textContent.trim() === 'Записаться на установку') {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    location.href = 'https://italgas.ru/zayavka-na-ustanovky/';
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
        "TEMPLATE_FOR_INC" => "/includes/include_area/saver.php"
    ),
    false
);
?><div class="pt-xx">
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
		"ROOT_MENU_TYPE" => "left",
		"USE_EXT" => "N"
	)
);?>
		</div>
		<div class="mb-l">
			<div class="small-link-block h5">
			</div>
			<p style="text-align: center;">
 <img alt="banner1.png" src="/upload/medialibrary/55b/saver_banner_Монтажная область 1.png" title="banner1.png" align="middle">
			</p>
 <br>
 <b><span style="color: #ee1d24;">ГБО SAVER<br>
 </span></b><b><span style="color: #ee1d24;"><br>
 </span></b>Торговая марка SAVER принадлежит российской компании ITALGAS — ведущему разработчику и поставщику газобаллонного оборудования в Россию и страны ЕАЭС. В результате технической экспертизы популярных и востребованных газотопливных систем, накопленной в компании ITALGAS c 2002 года, и глубокого анализа потребностей рынка, в 2015 году появился бренд SAVER. Основной целью, которую компания поставила перед брендом, стало создание полностью самостоятельного продукта, максимально обеспечивающего потребности профессионалов отрасли и пользователей газовых автомобилей:<br>
 <br>
 <br>
 <br>
			<table cellpadding="1" cellspacing="1">
			<tbody>
			<tr>
				<td>
					 &nbsp;<img width="40" alt="chulo.png" src="/upload/medialibrary/aa1/aa13e69fab3592d8e50fd75e8e06c39e.png" height="52" title="chulo.png">
				</td>
				<td>
					 &nbsp;
				</td>
				<td>
					 доступное и функциональное программное обеспечение;
				</td>
			</tr>
			<tr>
				<td>
					 &nbsp;<img width="40" alt="chulo.png" src="/upload/medialibrary/aa1/aa13e69fab3592d8e50fd75e8e06c39e.png" height="52" title="chulo.png">&nbsp; &nbsp;&nbsp;<br>
				</td>
				<td>
					 &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;
				</td>
				<td>
					 совместимость с компонентами ГБО разных брендов;
				</td>
			</tr>
			<tr>
				<td>
					 &nbsp;<img width="40" alt="chulo.png" src="/upload/medialibrary/aa1/aa13e69fab3592d8e50fd75e8e06c39e.png" height="52" title="chulo.png">
				</td>
				<td>
					 &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;
				</td>
				<td>
					 надежные исполнительные компоненты — редукторы и инжекторы;
				</td>
			</tr>
			<tr>
				<td>
 <img width="40" alt="chulo.png" src="/upload/medialibrary/aa1/aa13e69fab3592d8e50fd75e8e06c39e.png" height="52" title="chulo.png">
				</td>
				<td>
					 &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;
				</td>
				<td>
					 простота установки и настройки систем;
				</td>
			</tr>
			<tr>
				<td>
					 &nbsp;<img width="40" alt="chulo.png" src="/upload/medialibrary/aa1/aa13e69fab3592d8e50fd75e8e06c39e.png" height="52" title="chulo.png">
				</td>
				<td>
					 &nbsp;
				</td>
				<td>
					 высококачественные запасные части для популярных компонентов ГБО.
				</td>
			</tr>
			</tbody>
			</table>
			<p>
				 &nbsp; &nbsp; &nbsp; &nbsp;
			</p>
			<p>
				 Компоненты и комплекты ГБО SAVER изготавливают по заказу компании ITALGAS. Учитывая климатические особенности и специфику газового топлива в России, вся продукция SAVER проходит тщательные испытания и адаптацию, что гарантирует длительный ресурс эксплуатации и минимальную стоимость обслуживания оборудования SAVER.<br>
			</p>
 <br>
 <b>ИННОВАЦИОННЫЕ&nbsp;БЛОКИ УПРАВЛЕНИЯ&nbsp;<span style="color: #ee1d24;">SAVER<br>
 </span></b><br>
			 Для установки на самые современные двигатели Евро-5/6 с распределенным и прямым впрыском.<br>
 <br>
 <br>
			<table cellpadding="1" cellspacing="1">
			<tbody>
			<tr>
				<td>
 <img width="103" alt="1.jpg" src="/upload/medialibrary/15a/15a619c4e9c0f15af1f86c13fc10a126.jpg" height="107" title="1.jpg">
				</td>
				<td>
					 &nbsp;
				</td>
				<td>
 <b>ЛЮБЫЕ СОВРЕМЕННЫЕ ДВИГАТЕЛИ<br>
 </b>
					<p>
						 Контроллеры SAVER DIRECT предназначены для непосредственного впрыска. Контроллеры MAX и SKY — для двигателей 4/6/8 цилиндров.<b><br>
 </b>
					</p>
 <b> </b>
				</td>
			</tr>
			<tr>
				<td>
 <img width="103" alt="2.jpg" src="/upload/medialibrary/e51/e51c6dbdb5b386ebcda85651a65f0244.jpg" height="107" title="2.jpg">
				</td>
				<td>
					 &nbsp; &nbsp; &nbsp;
				</td>
				<td>
 <b>НОВЕЙШИЙ ДВУХЪЯДЕРНЫЙ ПРОЦЕССОР</b><br>
					<p>
						 Automative CPU точно и быстро обрабатывает сигналы впрыска, что позволяет быстро откалибровать подачу газа и обеспечивает великолепную динамику и экономичность.
					</p>
				</td>
			</tr>
			<tr>
				<td>
 <img width="103" alt="3.jpg" src="/upload/medialibrary/123/123bbf2059b46ea047f0ad0a44d1ac7e.jpg" height="107" title="3.jpg">
				</td>
				<td>
					 &nbsp;
				</td>
				<td>
 <b><br>
 </b><b>УДОБНЫЙ ИНТЕРФЕЙС</b><br>
					<p>
						 Вас порадует улучшенный, интуитивно понятный интерфейс с графиком. Любой новичок легко сориентируется в нем. При этом навигация максимально схожа с прежним интерфейсам, что не затруднит работу для адептов SAVER.<b><br>
 </b>
					</p>
 <b> </b>
				</td>
			</tr>
			<tr>
				<td>
 <img width="103" alt="4.jpg" src="/upload/medialibrary/78f/78f50f1d86aac4fa21101a4bb8150589.jpg" height="107" title="4.jpg">
				</td>
				<td>
					 &nbsp;
				</td>
				<td>
 <b>ЗАЩИТА ОТ ВЛАГИ И КОНДЕНСАТА</b><br>
					<p>
						 Новый водонепроницаемый корпус с «дышащей» мембраной надежно защищает электронную плату от влаги и конденсата.<b><br>
 </b>
					</p>
 <b> </b>
				</td>
			</tr>
			<tr>
				<td>
 <img width="103" alt="5.jpg" src="/upload/medialibrary/ad1/ad11430dc729f59e3042dd102585e646.jpg" height="107" title="5.jpg">
				</td>
				<td>
					 &nbsp;
				</td>
				<td>
 <b>УДОБНЫЙ МОНТАЖ БЛОКА</b><b><br>
 </b>
					<p>
						 Герметичный 48-контактный разъем контроллеров DIRECT и MAX позволяет подключать жгут проводки под углом 90° к оси разъема.<b><br>
 </b>
					</p>
 <b> </b>
				</td>
			</tr>
			<tr>
				<td>
 <img width="103" alt="6.jpg" src="/upload/medialibrary/95d/95d99386e2b5ac3c6a5004f4a76321c0.jpg" height="107" title="6.jpg">
				</td>
				<td>
					 &nbsp; &nbsp; &nbsp;
				</td>
				<td>
 <b>ПОЛЕЗНЫЕ ФУНКЦИИ</b><br>
					<p>
						 Эмулятор уровня и давления топлива, автоматический сброс ошибок OBD — полная диагностика и эмуляция без дополнительных устройств.<b><br>
 </b>
					</p>
 <b> </b>
				</td>
			</tr>
			</tbody>
			</table>
			<h3 style="text-align: center;">
			Установка ГБО SAVER SKY на МОСКВИЧ 3 </h3>
			<p>
			</p>
 <figure data-aos="fade-up" data-aos-easing="ease-in">
			<div class="video">
				 <iframe width="560" height="315" src="https://rutube.ru/play/embed/7ccbee9f61501fd000400b4749d25073/" style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
			</div>
 <figcaption><i><br>
 </i><i>На МОСКВИЧ установлен Миникит SAVER-4 SKY 32 (NORDIC XP, рампа OMVL GEMINI).</i> <br>
 </figcaption> </figure>
		</div>
		<p>
			 &nbsp;
		</p>
		<p>
 <br>
		</p>
		
	</div>
</div>
 <br><? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>