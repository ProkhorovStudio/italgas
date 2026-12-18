<?
include_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/urlrewrite.php');
CHTTP::SetStatus("404 Not Found");
@define("ERROR_404","Y");
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("404");
?>
    <div class="error-page__content pt-xxl">
        <div class="content">
            <div class="g-row g-row_wrap g-row_middle g-row_reverse">
                <div class="g-col g-col_50 g-col_m-100">
                    <div class="error-page__image" data-aos="flip-left" data-aos-duration="1200" data-aos-delay="500"
                         data-aos-easing="ease">
                        <img src="<?=SITE_TEMPLATE_PATH?>/css/img/error.png" alt="404">
                    </div>
                </div>
                <div class="g-col g-col_50 g-col_m-100">
                    <div data-aos="fade-right" data-aos-easing="ease-in">
                        <h1 class="mb-s">Страница не найдена</h1>
                        <div class="h6">Возможно, ее никогда не было или страница была удалена</div>
                        <div class="error-page__button">
                            <a href="/" class="button button_primary">Перейти на главную</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>