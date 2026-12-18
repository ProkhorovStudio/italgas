<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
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
$APPLICATION->SetTitle("Субсидии ГБО");
$APPLICATION->IncludeComponent(
    "neti:inc.header",
    ".default",
    array(
        "COMPONENT_TEMPLATE" => ".default",
        "TEMPLATE_FOR_INC" => "/includes/include_area/subsidies.php"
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

                <? $APPLICATION->IncludeComponent(
                    "bitrix:main.include",
                    "",
                    array(
                        "AREA_FILE_SHOW" => "file",
                        "AREA_FILE_SUFFIX" => "inc",
                        "EDIT_TEMPLATE" => "",
                        "PATH" => "/includes/consulting/consulting-desc.php"
                    )
                ); ?>
            </div>
        </div>
    </div>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>