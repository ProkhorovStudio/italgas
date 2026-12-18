<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->AddViewContent('header-dynamic-button', 'Заявка на установку ГБО');
$APPLICATION->AddViewContent('header-button-script', "<script>
    document.addEventListener('DOMContentLoaded', function() {
        var buttons = document.querySelectorAll('.page-top__button a, .page-top__button button');
        buttons.forEach(function(btn) {
            if(btn.textContent.trim() === 'Заявка на установку ГБО') {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    location.href = 'https://italgas.ru/zayavka-na-ustanovky/';
                });
            }
        });
    });
</script>");
$APPLICATION->SetTitle("Установка и обслуживание");
$APPLICATION->IncludeComponent(
    "neti:inc.header",
    ".default",
    array(
        "COMPONENT_TEMPLATE" => ".default",
        "TEMPLATE_FOR_INC" => "/includes/include_area/installation_and_maintenance.php"
    ),
    false
);
?>
    <div class="pt-xxl">

        <div class="content">
            <div class="g-row g-row_wrap">
                <? $APPLICATION->IncludeComponent("bitrix:menu", "universal", array(
                    "ALLOW_MULTI_SELECT" => "N",
                    "CHILD_MENU_TYPE" => "",
                    "COMPONENT_TEMPLATE" => "universal",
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