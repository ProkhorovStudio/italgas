<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
$arComponentDescription = array(
    "NAME" => GetMessage("Вывод текста"),
    "DESCRIPTION" => GetMessage("Вывод текста в хедере под тайтлом"),
    "PATH" => array(
        "ID" => "inc.header",
        "CHILD" => array(
            "ID" => "curdate",
            "NAME" => "Вывод текста"
        )
    ),
    "ICON" => "/images/icon.gif",
);