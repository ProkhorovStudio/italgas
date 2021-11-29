<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */

//CUtil::InitJSCore();
CJSCore::Init(['fancybox']);
?>

<a data-fancybox data-src="#wp<?=$arParams['FORM_ID']?>" href="javascript:;" class="form-universal__open-link">
    <?=$arParams['FORM_BUTTON_NAME']?>
</a>

<div id="wp<?=$arParams['FORM_ID']?>" style="display: none;" class="wp-form-universal">

    <div class="form-universal" >

        <div  class="form-universal__title"><?=$arParams['FORM_NAME']?></div>

        <form action="" id="<?=$arParams['FORM_ID']?>">
            <input type="hidden" name="form_id" value="<?=$arParams['IBLOCK_ID']?>">
            <div class="form-universal__elements">

                <div class="form-universal__item">
                    <label>Имя</label>
                    <input type="text" name="PROP_NAME" value="Test1">
                </div>

                <div class="form-universal__item">
                    <label>Фамилия</label>
                    <input type="text" name="PROP_LAST_NAME" value="Test2">
                </div>

                <div class="form-universal__item">
                    <label>Телефон</label>
                    <input type="text" name="PROP_PHONE" value="Test3">
                </div>

            </div>
        </form>
        <div class="form-universal__button-submit" onclick="sendFormUnivers('<?= $arParams["FORM_ID"]?>')">Отправить</div>
    </div>

</div>