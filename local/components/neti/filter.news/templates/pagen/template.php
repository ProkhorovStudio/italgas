
<div class="block-news-pagenation mb-20">

    <div class="block-news-pagenation-month">
        <?foreach ($arResult["MONTH"] as $month):?>
            <div class="block-news-pagenation-month__link <?if($month["VALUE"] == $arResult["LAST_MONTH"]["VALUE"]){echo 'active';}?>" onclick="jsFilterCase.setMonthes('PROPERTY_MONTH', <?=$month["VALUE"]?>, this, 'block-news-pagenation-month__link')"><?=$month["NAME"]?></div>
        <?endforeach;?>
    </div>

    <div class="block-news-pagenation-year">
        <?foreach ($arResult["YEAR"] as $year):?>
            <div class="block-news-pagenation-month__year <?if($year["VALUE"] == $arResult["LAST_YEAR"]["VALUE"]){echo 'active';}?>" onclick="jsFilterCase.setYearses('PROPERTY_YEAR', <?=$year["VALUE"]?>, this, 'block-news-pagenation-month__year')"><?=$year["NAME"]?></div>
        <?endforeach;?>
    </div>

</div>
