<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if(!CModule::IncludeModule("iblock"))
    return;

$arIBlockType = CIBlockParameters::GetIBlockTypes();
$arIBlock=array(
    "-" => GetMessage("IBLOCK_ANY"),
);

$rsIBlock = CIBlock::GetList(Array("sort" => "asc"), Array("TYPE" => $arCurrentValues["IBLOCK_TYPE"], "ACTIVE"=>"Y"));
while($arr=$rsIBlock->Fetch())
{
    $arIBlock[$arr["ID"]] = "[".$arr["ID"]."] ".$arr["NAME"];
}

if(!function_exists('randomString')){
    function randomString()
    {
        $characters = 'abcdefghijklmnopqrstuvwxyz';
        $randstring = [];
        for ($i = 0; $i < 10; $i++) {
            $randstring[] = $characters[rand(0, strlen($characters))];
        }

        return implode($randstring);
    }
}

$arComponentParameters = array(
	"GROUPS" => array(
	),
	"PARAMETERS" => array(
        "IBLOCK_TYPE" => array(
            "PARENT" => "BASE",
            "NAME" => GetMessage("IBLOCK_TYPE"),
            "TYPE" => "LIST",
            "VALUES" => $arIBlockType,
            "REFRESH" => "Y",
        ),
        "IBLOCK_ID" => array(
            "PARENT" => "BASE",
            "NAME" => GetMessage("IBLOCK_IBLOCK"),
            "TYPE" => "LIST",
            "VALUES" => $arIBlock,
            "REFRESH" => "Y",
        ),
        "FORM_ID" => array(
            "PARENT" => "BASE",
            "NAME" => GetMessage('NETI_COMPONENT_FORM_UNIVERS_PARAM_MESSAGE_1'),
            'DEFAULT' => randomString(),
            "VALUES" => '',
        ),
        "FORM_NAME" => array(
            "PARENT" => "BASE",
            "NAME" => GetMessage('NETI_COMPONENT_FORM_UNIVERS_PARAM_MESSAGE_2'),
            'DEFAULT' => 'Форма обратной связи',
            "VALUES" => '',
        ),
        "FORM_BUTTON_NAME" => array(
            "PARENT" => "BASE",
            "NAME" => GetMessage('NETI_COMPONENT_FORM_UNIVERS_PARAM_MESSAGE_4'),
            'DEFAULT' => 'Открыть форму',
            "VALUES" => '',
        ),
        "FORM_SEND_MAIL_TYPE" => array(
            "PARENT" => "BASE",
            "NAME" => GetMessage('NETI_COMPONENT_FORM_UNIVERS_PARAM_MESSAGE_3'),
            'DEFAULT' => '',
            "VALUES" => '',
        ),
		"CACHE_TIME"  =>  Array("DEFAULT"=>3600000),
	),
);
?>
