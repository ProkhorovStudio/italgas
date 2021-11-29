<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Политика конфиденциальности");
$APPLICATION->AddViewContent('header-dynamic-button', 'Задать вопрос');
$APPLICATION->AddViewContent('header-button-script', "<script data-b24-form='click/61/mvjhiv' data-skip-moving='true'>
        (function(w,d,u){
                var s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0);
                var h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h);
        })(window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_61_mvjhiv.js');
</script>");


?>

<div class="pt-xxl pb-x pb-m0 universal">
	<div class="content">
		<div class="mb-l">
			 <?$APPLICATION->IncludeComponent(
                "bitrix:main.include",
                "",
                Array(
                    "AREA_FILE_SHOW" => "file",
                    "AREA_FILE_SUFFIX" => "index_top_title",
                    "COMPONENT_TEMPLATE" => ".default",
                    "EDIT_TEMPLATE" => "",
                    "PATH" => "/includes/privacy_policy/index_top_title.php"
                )
            );?> <?$APPLICATION->IncludeComponent(
                "bitrix:main.include",
                "",
                Array(
                    "AREA_FILE_SHOW" => "file",
                    "AREA_FILE_SUFFIX" => "index_top",
                    "COMPONENT_TEMPLATE" => ".default",
                    "EDIT_TEMPLATE" => "",
                    "PATH" => "/includes/privacy_policy/index_top.php"
                )
            );?>
		</div>

</div>
 <!-- /universal -->


<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>