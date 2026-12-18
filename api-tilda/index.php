<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");


    if(isset($_POST['Phone'])) {
        $name = htmlspecialchars($_POST['Name'], ENT_QUOTES, 'UTF-8');
        $phone = htmlspecialchars($_POST['Phone'], ENT_QUOTES, 'UTF-8');
        $region = htmlspecialchars($_POST['Ваш_регион'], ENT_QUOTES, 'UTF-8');
        $company = htmlspecialchars($_POST['Наименование_компанииИП'], ENT_QUOTES, 'UTF-8');
        $title = htmlspecialchars($_POST['formname'], ENT_QUOTES, 'UTF-8');
    }

    $qr = array(
        'fields' => [],
        'params' => array("REGISTER_SONET_EVENT" => "Y")
    );

    /**Добавляем лид*/
    $queryUrl = 'https://bitrix.italgas.ru/rest/20/kb041vjs8ruumkbw/crm.lead.add.json';
    $qr['fields']['TITLE'] = $title;
    $qr['fields']['NAME'] = $name;
    $qr['fields']["PHONE"] = array(
        "n0" => array(
            "VALUE" =>  $phone,
            "VALUE_TYPE" => "MOBILE"
        ),
    );
    $qr['fields']['SOURCE_ID'] = 94;
    $qr['fields']['COMMENTS'] = "Регион: ".$region;
    $qr['fields']['COMMENTS'] .= "<br/>Наименование_компании: ".$company;
    $qr['fields']['ASSIGNED_BY_ID'] = 3863;
    $qr['fields']['UTM_SOURCE'] = htmlspecialchars($_POST['utm_source'], ENT_QUOTES, 'UTF-8');
    $qr['fields']['UTM_MEDIUM'] = htmlspecialchars($_POST['utm_medium'], ENT_QUOTES, 'UTF-8');
    $qr['fields']['UTM_CAMPAIGN'] = htmlspecialchars($_POST['utm_campaign'], ENT_QUOTES, 'UTF-8');
    $qr['fields']['UTM_TERM'] = htmlspecialchars($_POST['utm_term'], ENT_QUOTES, 'UTF-8');
    $qr['fields']['UTM_CONTENT'] = htmlspecialchars($_POST['utm_content'], ENT_QUOTES, 'UTF-8');


    $queryData = http_build_query($qr);

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_SSL_VERIFYHOST => FALSE,
        CURLOPT_POST => 1,
        CURLOPT_HEADER => 0,
        CURLOPT_RETURNTRANSFER => 1,
        CURLOPT_URL => $queryUrl,
        CURLOPT_POSTFIELDS => $queryData,
    ));

    if(!$result = curl_exec($curl))
    {
        $result = curl_error($curl);
    }
    curl_close($curl);

    $result = json_decode($result, true);

    echo $result;


