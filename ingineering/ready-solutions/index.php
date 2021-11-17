<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Готовые решения");
$APPLICATION->AddViewContent('header-dynamic-button', 'Оставить заявку');
$APPLICATION->AddViewContent('header-button-script', "<script data-b24-form='click/66/62uq00' data-skip-moving='true'  > (function(w,d,u){ var
s=d.createElement('script');s.async=true;s.src=u+'?'+(Date.now()/180000|0); var
h=d.getElementsByTagName('script')[0];h.parentNode.insertBefore(s,h); })
(window,document,'https://bitrix.italgas.ru/upload/crm/form/loader_66_62uq00.js'); </script>");
$APPLICATION->IncludeComponent(
    "neti:inc.header",
    ".default",
    array(
        "COMPONENT_TEMPLATE" => ".default",
        "TEMPLATE_FOR_INC" => "/includes/include_area/ready_solutions.php"
    ),
    false
);
?>
<div class="pt-xxl">
    <div class="content">
        <div class="g-row g-row_wrap">
            <? $APPLICATION->IncludeComponent("bitrix:menu", "ready_submenu", array(
                "ALLOW_MULTI_SELECT" => "N",
                "CHILD_MENU_TYPE" => "",
                "COMPONENT_TEMPLATE" => "ready_submenu",
                "DELAY" => "N",
                "MAX_LEVEL" => "1",
                "MENU_CACHE_GET_VARS" => "",
                "MENU_CACHE_TIME" => "3600",
                "MENU_CACHE_TYPE" => "N",
                "MENU_CACHE_USE_GROUPS" => "Y",
                "ROOT_MENU_TYPE" => "left",
                "USE_EXT" => "N",
            ),
                false
            ); ?>
        </div>
    </div>
</div>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>
