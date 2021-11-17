<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

//Данные параметры нужны для добавления компонента в список компонентов при редактировании страницы
$arComponentDescription = array(
	"NAME" => GetMessage("NETI_MESSAGE_NAME_GEO_MAP_CONTEXT"),
	"DESCRIPTION" => GetMessage("NETI_MESSAGE_DESC_GEO_MAP_CONTEXT"),
	"CACHE_PATH" => "Y",
	"SORT" => 10,
	"PATH" => array(
		"ID" => GetMessage("NETI_MESSAGE_SECTION_NAME_GEO_MAP_CONTEXT"),
	),
);

?>