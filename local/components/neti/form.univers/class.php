<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

use Bitrix\Main\Context;
use \Bitrix\Main\Data\Cache;
use Bitrix\Main\Loader;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Engine\ActionFilter;

class FormUnivers extends \CBitrixComponent implements Controllerable
{

    protected function checkModules()
    {
        if (!Loader::includeModule('iblock')) {
            ShowError(Loc::getMessage('NETI_MESSAGE_FORM_UNIVERS_NO_INCLUDE_MODULES'));
            return false;
        }

        if(empty($this->arParams['IBLOCK_ID'])){
            ShowError(Loc::getMessage('NETI_MESSAGE_FORM_UNIVERS_NO_IBLOCKID'));
            return false;
        }

        return true;
    }


    public function onPrepareComponentParams(array $arParams)
    {
        return $arParams;
    }

    public function executeComponent()
    {

        $this->checkModules();

        $this->arResult = array(
            'TEST_DATA'
        );

        $this->includeComponentTemplate();
    }

    public function configureActions()
    {
        return [
            'sendForm' => [
                '-prefilters' => [
                    ActionFilter\Authentication::class
                ],
            ],
        ];
    }

    public function sendFormAction($post)
    {

        $this->checkModules();

        $result = $this->saveData(json_decode($post['field'], true));

        return $result;
    }


    public function saveData($arFields)
    {

        $setFields = ['NAME' => 'Заявка'];

        foreach ($arFields as $field){

            if(strlen($field['name']) <= 0)continue;

            if(strpos($field['name'], 'PROP_') !== false){
                $propName = str_replace('PROP_', '', $field['name']);
                $setFields['PROPERTY_VALUES'][strtoupper($propName)] = $field['value'];
            }else{

                if($field['name'] == 'form_id'){
                    $setFields['IBLOCK_ID'] = $field['value'];
                }else{
                    $propName = strtoupper($field['name']);
                    $setFields[$propName] = $field['value'];
                }
            }
        }

        $el = new \CIBlockElement;

        if($PRODUCT_ID = $el->Add($setFields))
            return "New ID: ".$PRODUCT_ID;
        else
            return "Error: ".$el->LAST_ERROR;
        
    }
}
?>