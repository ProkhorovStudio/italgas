<?
$parentComponent = $this->__component->__parent;
$parentComponent->arResult["FILTER"] = $arResult;
?>

    <div class="tabs-menu__link js-tabs-link active is-active" onclick="jsFilterCase.setValue('SECTION_ID', 'false', this, 'is-active')" data-href="1">Все проекты</div>

    <?foreach ($arResult["SECTION"] as $section):?>
        <div class="tabs-menu__link js-tabs-link" onclick="jsFilterCase.setValue('SECTION_ID', <?=$section['ID']?>, this, 'is-active')" data-href="<?=$section['ID']?>"><?=$section["NAME"]?></div>
    <?endforeach;?>