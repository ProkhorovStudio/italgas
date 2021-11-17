<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("ГМТ и ГБО");
$APPLICATION->AddViewContent('header-dynamic-button', 'Записаться на установку');
$APPLICATION->AddViewContent('header-button-script', "<script data-b24-form='click/58/8345wy' data-skip-moving='true'> (function(w,d,u){ var
            s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0); var
            h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h); })
        (window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_58_8345wy.js'); </script>");
?><?$APPLICATION->IncludeComponent(
	"neti:inc.header",
	".default",
	Array(
		"COMPONENT_TEMPLATE" => ".default",
		"TEMPLATE_FOR_INC" => "/includes/include_area/gmt_i_gbo.php"
	)
);?>
<div class="tabs js-tabs">
	<div class="pt-xx">
		<div class="content">
			<div class="mb-xxl">
				<div class="g-row g-row_s-narrow">
					<div class="g-col g-col_33 g-col_s-full">
						<div class="link-button is-active js-tabs-link" data-href="1">
							Пропан
						</div>
					</div>
					<div class="g-col g-col_33 g-col_s-full">
						<div class="link-button js-tabs-link" data-href="2">
							Метан
						</div>
					</div>
					<div class="g-col g-col_33 g-col_s-full">
						<div class="link-button js-tabs-link" data-href="3">
							ГБО
						</div>
					</div>
				</div>
			</div>
	
		<!-- /content -->
	</div>
	 <?$APPLICATION->IncludeComponent(
	"bitrix:main.include",
	"",
	Array(
		"AREA_FILE_RECURSIVE" => "Y",
		"AREA_FILE_SHOW" => "file",
		"AREA_FILE_SUFFIX" => "inc",
		"EDIT_TEMPLATE" => "",
		"PATH" => "/includes/gmt_gbo/propan.php"
	)
);?> <?$APPLICATION->IncludeComponent(
	"bitrix:main.include",
	"",
	Array(
		"AREA_FILE_RECURSIVE" => "Y",
		"AREA_FILE_SHOW" => "file",
		"AREA_FILE_SUFFIX" => "inc",
		"EDIT_TEMPLATE" => "",
		"PATH" => "/includes/gmt_gbo/meatn.php"
	)
);?> <?$APPLICATION->IncludeComponent(
	"bitrix:main.include",
	"",
	Array(
		"AREA_FILE_RECURSIVE" => "Y",
		"AREA_FILE_SHOW" => "file",
		"AREA_FILE_SUFFIX" => "inc",
		"EDIT_TEMPLATE" => "",
		"PATH" => "/includes/gmt_gbo/gbo.php"
	)
);?>
</div><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>