<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Гарантия на ГБО"); ?>
<?LocalRedirect("/supply-of-gbo/warranty/for_clients/"); ?>
    <div class="pt-xx">
        <div class="content">
            <div class="mb-l">
                <? $APPLICATION->IncludeComponent(
                    "bitrix:menu",
                    "top_standart",
                    array(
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
                ); ?>
            </div>
        </div>
    </div>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>