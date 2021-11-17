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
$this->setFrameMode(true);

?>
<div class="tabs js-tabs js-tabs-documentation">
    <div class="tabs-menu">
        <?foreach ($arResult['SECTIONS'] as $index => $section):?>
        <div class="tabs-menu__link js-tabs-link <?=($index == 0 ? 'active is-active' : '');?>" data-href="d-<?=$section['ID']?>">
            <?=$section['NAME'];?>
        </div>
        <?endforeach;?>
    </div>

    <?foreach ($arResult['SECTIONS'] as $section):
        $arSectionItems = array_filter(
                $arResult['ITEMS'],
                function ($item) use ($section) {
                    return $item['IBLOCK_SECTION_ID'] == $section['ID'];
                });

        /*echo 'SectionsItems';
        vardumpA($arSectionItems);*/
        ?>
        <div class="tabs-block js-tabs-block" data-block="d-<?=$section['ID']?>">
            <div class="mb-m scroll-block">
                <table class="table">
                    <thead>
                    <tr>
                        <th>
                            Название
                        </th>
                        <th>
                            Дата обновления
                        </th>
                        <th>
                            Тип
                        </th>
                        <th>
                            Размер
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    <?foreach($arSectionItems as $sectionItem):
                        $itemFile = CFile::GetFileArray($sectionItem['PROPERTIES']['FILE']['VALUE']);
                    ?>
                    <tr>
                        <td><a class = "file-link" href = "<?=$itemFile['SRC']?>"><?=$sectionItem['NAME'];?></a></td>
                        <td><?=$sectionItem['ACTIVE_FROM']?></td>
                        <td><?=\Bitrix\Main\IO\Path::getExtension($itemFile['SRC']);?></td>
                        <td><?=CFile::FormatSize($itemFile['FILE_SIZE'])?></td>
                    </tr>
                    <?endforeach;?>
                    </tbody>
                </table>
            </div>
        </div>
    <?endforeach;?>

</div>