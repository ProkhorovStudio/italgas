<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Техподдержка и обслуживание");
$APPLICATION->AddViewContent('header-dynamic-button', 'Отправить заявку');
$APPLICATION->AddViewContent('header-button-script', "<script data-b24-form='click/61/mvjhiv' data-skip-moving='true'> (function(w,d,u){ var
s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0); var
h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h); })
(window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_61_mvjhiv.js'); </script>");
$APPLICATION->IncludeComponent(
    "neti:inc.header",
    ".default",
    array(
        "COMPONENT_TEMPLATE" => ".default",
        "TEMPLATE_FOR_INC" => "/includes/include_area/technical_support_and_service.php"
    ),
    false
);
?><div class="pt-xx">
	<div class="content">
		<div class="mb-m h2">
			 Вы можете обращаться к нам в любое время
		</div>
		<div class="h6 mb-l m-hidden">
			 Мы с радостью поможем и ответим на любой Ваш вопрос
		</div>
		<div class="g-row g-row_wrap">
			<div class="g-col g-col_33 g-col_m-50 g-col_s-100">
				<div class="relation" data-aos="fade-up" data-aos-easing="ease-in">
					<div class="mb-s h6 s-hidden">
						 Телеграм
					</div>
 <a href="tg://resolve?domain=name" class="relation__icon"> </a>
					<div class="relation__content">
						<div class="relation__text h6 mb-m">
							 Пишите нам в телеграм. Быстро и удобно
						</div>
						<div class="relation__button">
 <a href="https://t.me/ITALGAS_Moscow" class="button button_primary">Продолжить в Telegram</a>
						</div>
					</div>
				</div>
				 <!-- /relation -->
			</div>
			 <!-- /g-col -->
			<div class="g-col g-col_33 g-col_m-50 g-col_s-100">
				<div class="relation" data-aos="fade-up" data-aos-easing="ease-in" data-aos-delay="200">
					<div class="mb-s h6 s-hidden">
						 Чат
					</div>
					<div class="relation__icon">
					</div>
					<div class="relation__content">
						<div class="relation__text h6 mb-m">
							 Консультация онлайн с 9 до 18 по Москве
						</div>
						<div class="relation__button">
 <a href="#" class="btn-start-chat button button_primary">Начать чат</a>
						</div>
					</div>
				</div>
				 <!-- /relation -->
			</div>
			 <!-- /g-col -->
			<div class="g-col g-col_33 g-col_m-50 g-col_s-100">
				<div class="relation" data-aos="fade-up" data-aos-easing="ease-in" data-aos-delay="400">
					<div class="mb-s h6 s-hidden">
						 Электронная почта
					</div>
 <a href="mailto:Support6@avtogbo.com" class="relation__icon"> </a>
					<div class="relation__content">
						<div class="relation__text h6 mb-m">
							 Ответим на вопросы в течение 24 часов
						</div>
						<div class="relation__button">
 <a href="mailto:Support6@avtogbo.com" class="button button_primary">Написать письмо</a>
						</div>
					</div>
				</div>
				 <!-- /relation -->
			</div>
			 <!-- /g-col -->
			<div class="g-col g-col_33 g-col_m-50 g-col_s-100">
				<div class="relation" data-aos="fade-up" data-aos-easing="ease-in" data-aos-delay="100">
					<div class="mb-s h6 s-hidden">
						 Вконтакте
					</div>
 <a href="https://vk.com/write-41467669" target="_blank" class="relation__icon"> </a>
					<div class="relation__content">
						<div class="relation__text h6 mb-m">
							 Задавайте вопросы и получайте ответы в социальной сети
						</div>
						<div class="relation__button">
 <a href="https://vk.com/write-41467669" class="button button_primary">Задать вопрос</a>
						</div>
					</div>
				</div>
				 <!-- /relation -->
			</div>
			 <!-- /g-col -->
			<div class="g-col g-col_33 g-col_m-50 g-col_s-100">
				<div class="relation" data-aos="fade-up" data-aos-easing="ease-in" data-aos-delay="300">
					<div class="mb-s h6 s-hidden">
						 FAQ
					</div>
 <a href="/installation-and-maintenance/technical-support-and-service/faq/" class="relation__icon"> </a>
					<div class="relation__content">
						<div class="relation__text h6 mb-m">
							 Вы можете найти ответ на интересующий вас вопрос
						</div>
					</div>
					<div class="relation__button">
 <a href="https://italgas.ru/installation-and-maintenance/technical-support-and-service/faq/" class="button button_primary"> Перейти в раздел</a>
					</div>
					<div class="relation__content">
					</div>
				</div>
				 <!-- /relation -->
			</div>
			 <!-- /g-col -->
			<div class="g-col g-col_33 g-col_m-50 g-col_s-100">
				<div class="relation" data-aos="fade-up" data-aos-easing="ease-in" data-aos-delay="500">
					<div class="mb-s h6 s-hidden">
						 Инструкции
					</div>
 <a href="https://italgas.ru/documentation/" class="relation__icon"> </a>
					<div class="relation__content">
						<div class="relation__text h6 mb-m">
							 Мы собрали для вас инструкции для вашего удобства
						</div>
					</div>
					<div class="relation__button">
 <a href="https://italgas.ru/documentation/" class="button button_primary"> Перейти в раздел</a>
					</div>
					<div class="relation__content">
					</div>
				</div>
				 <!-- /relation -->
			</div>
			 <!-- /g-col -->
		</div>
		 <!--<br>
    <h2>Техподдержка и обслуживание</h2>
    <br><br><br><br>
    <div class="bock-support">
        <div class="bock-support-item">
            <div class="bock-support-icon"><img src="/local/templates/italgas/img/telegram_app.svg" alt=""></div>
            <div class="bock-support-name">telegram</div>
            <div class="bock-support-text">Чат-бот в телеграм</div>
            <div class="bock-support-button"><a href="#" class="button-red">Начать чат</a></div>
        </div>
        <div class="bock-support-item">
            <div class="bock-support-icon"><img src="/local/templates/italgas/img/chat.svg" alt=""></div>
            <div class="bock-support-name">Чат</div>
            <div class="bock-support-text">Консультация онлайн с 9 до 17 по Москве</div>
            <div class="bock-support-button"><a href="#" class="button-red">Начать чат</a></div>
        </div>
        <div class="bock-support-item">
            <div class="bock-support-icon"><img src="/local/templates/italgas/img/mail.svg" alt=""></div>
            <div class="bock-support-name">Электронная почта</div>
            <div class="bock-support-text">Ответим на вопросы в течение 24 часов</div>
            <div class="bock-support-button"><a href="#" class="button-red">Отправить e-mail</a></div>
        </div>
        <div class="bock-support-item">
            <div class="bock-support-icon"><img src="/local/templates/italgas/img/com.svg" alt=""></div>
            <div class="bock-support-name">ВКОНТАКТЕ</div>
            <div class="bock-support-text">Задавайте вопросы и получайте ответы прямо в социальной сети</div>
            <div class="bock-support-button"><a href="#" class="button-red">Задать вопрос</a></div>
        </div>
    </div>
<br><br><br><br>
    <h2>Единый телефон </h2>
    <br>
    <a href="tel::88003330717" style="color: black;"><b>8 800 333 07 17</b></a><br><br>
    <a href="tel::+79153000717"  style="color: black;"><b>+7 (915) 300-07-17</b></a><br><br>
    <p>бесплатно с городских и мобильных телефонов местных сотовых операторов</p>
    <br><br><br><br>-->
	</div>
</div>
 <br><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>