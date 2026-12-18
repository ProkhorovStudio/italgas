<?
use Bitrix\Main\Application;
use Bitrix\Main\EventManager;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Composite\Helper;



global $DOCUMENT_ROOT, $MESS;
Loc::loadMessages(__FILE__);

class Prokhorov_develop extends CModule
{
    var $MODULE_ID = "prokhorov.develop";
    var $MODULE_VERSION;
    var $MODULE_VERSION_DATE;
    var $MODULE_NAME;
    var $MODULE_DESCRIPTION;
    var $PARTNER_URI;
    var $PARTNER_NAME;
    public $errors;

    function __construct()
    {
        $arModuleVersion = array();

        $path = str_replace("\\", "/", __file__);
        $path = substr($path, 0, strlen($path) - strlen("/index.php"));
        include ($path . "/version.php");

        if (is_array($arModuleVersion) && array_key_exists("VERSION", $arModuleVersion)) {
            $this->MODULE_VERSION = $arModuleVersion["VERSION"];
            $this->MODULE_VERSION_DATE = $arModuleVersion["VERSION_DATE"];
        }

        $this->MODULE_NAME = Loc::getMessage("PROKHOROV_DEVELOP_INSTALL_NAME");
        $this->MODULE_DESCRIPTION = Loc::getMessage("PROKHOROV_DEVELOP_INSTALL_DESCRIPTION");
        $this->PARTNER_NAME = Loc::getMessage('PROKHOROV_DEVELOP_PARTNER');
        $this->PARTNER_URI = Loc::getMessage('PROKHOROV_DEVELOP_PARTNER_URI');
    }

    public function DoInstall()
    {
        RegisterModule($this->MODULE_ID);

        $this->registerModuleHandlers();
        $this->addAgents();
        return true;
    }

    public function DoUninstall()
    {
        UnRegisterModule($this->MODULE_ID);

        $this->UnInstallEvents();
        $this->removeAgents();
        return true;
    }

    public function InstallFiles()
    {

    }

    // возвращает список типов и почтовых шаблонов по умолчанию
    function __GetEventTypes()
    {


    }


    // создание/обновление типов и шаблонов почтовых сообщений
    public function __InstallEvents()
    {

    }

    public function InstallEvents()
    {
        return self::__InstallEvents();
    }



    protected function registerModuleHandlers(){

        
        return true;
    }

    protected function unRegisterModuleHandlers()
    {

    }


    public function UnInstallFiles()
    {

    }

    protected function addAgents(){
        \CAgent::AddAgent( "\Prokhorov\Develop\Agents::syncRegions();", $this->MODULE_ID, "N", 60, "", "Y");
        \CAgent::AddAgent( "\Prokhorov\Develop\Agents::syncCities();", $this->MODULE_ID, "N", 60*60*24, "", "Y");
        \CAgent::AddAgent( "\Prokhorov\Develop\Agents::syncSto();", $this->MODULE_ID, "N", 60*60*24, "", "Y");
    }

    protected function removeAgents()
    {
        \CAgent::RemoveModuleAgents($this->MODULE_ID);
    }

}
?>