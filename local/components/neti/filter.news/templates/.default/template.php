<?
$parentComponent = $this->__component->__parent;
$parentComponent->arResult["FILTER"] = $arResult;

use Bitrix\Main\Context;
$request = Context::getCurrent()->getRequest();
$activeTab = $request->get('SECTION_ID');
?>

    <div class="tabs-menu__link js-tabs-link <?=($activeTab ? '' : 'active is-active');?>" onclick="jsFilterCase.setValue('SECTION_ID', 'false', this, 'is-active')" data-href="1">Все новости</div>

    <?foreach ($arResult["SECTION"] as $section):?>
        <div class="tabs-menu__link js-tabs-link <?=($section['ID'] == $activeTab ? 'active is-active' : '');?>" onclick="jsFilterCase.setValue('SECTION_ID', <?=$section['ID']?>, this, 'is-active')" data-href="<?=$section['ID']?>"><?=$section["NAME"]?></div>
    <?endforeach;?>