<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");?>

    <div class="block-separator">Верхнее стандартное меню</div>

    <?$APPLICATION->IncludeComponent("bitrix:menu", "top_standart", Array(
        "ALLOW_MULTI_SELECT" => "N",
        "CHILD_MENU_TYPE" => "",
        "COMPONENT_TEMPLATE" => "top_standart",
        "DELAY" => "N",
        "MAX_LEVEL" => "1",
        "MENU_CACHE_GET_VARS" => "",
        "MENU_CACHE_TIME" => "3600",
        "MENU_CACHE_TYPE" => "N",
        "MENU_CACHE_USE_GROUPS" => "Y",
        "ROOT_MENU_TYPE" => "top_standart",
        "USE_EXT" => "N",
    ),
        false
    );?>



    <div class="block-separator">Универсальное меню</div>

    <?$APPLICATION->IncludeComponent("bitrix:menu", "universal", Array(
        "ALLOW_MULTI_SELECT" => "N",
        "CHILD_MENU_TYPE" => "",
        "COMPONENT_TEMPLATE" => "universal",
        "DELAY" => "N",
        "MAX_LEVEL" => "1",
        "MENU_CACHE_GET_VARS" => "",
        "MENU_CACHE_TIME" => "3600",
        "MENU_CACHE_TYPE" => "N",
        "MENU_CACHE_USE_GROUPS" => "Y",
        "ROOT_MENU_TYPE" => "left",
        "USE_EXT" => "N",
    ),
        false
    );?>
    <?$APPLICATION->IncludeComponent("bitrix:menu", "universal", Array(
        "ALLOW_MULTI_SELECT" => "N",
        "CHILD_MENU_TYPE" => "",
        "COMPONENT_TEMPLATE" => "universal",
        "DELAY" => "N",
        "MAX_LEVEL" => "1",
        "MENU_CACHE_GET_VARS" => "",
        "MENU_CACHE_TIME" => "3600",
        "MENU_CACHE_TYPE" => "N",
        "MENU_CACHE_USE_GROUPS" => "Y",
        "ROOT_MENU_TYPE" => "leftb",
        "USE_EXT" => "N",
    ),
        false
    );?>

    <div class="block-separator">Заголовки</div>

        <h1>Заголовок H1</h1>
        <h2>Заголовок H2</h2>
        <h3>Заголовок H3</h3>
        <h4>Заголовок H4</h4>
        <h5>Заголовок H5</h5>
        <h6>Заголовок H6</h6>


        <div>text-default</div>
        <div class="text-small">text-small</div>

    <div class="block-separator">Блок с текстом и картинкой с права</div>

    <div class="block-text-image-left">
        <div class="block-text-image-left__title">
            <div class="block-text-image-left__title_block h4">
                ИСТОРИЯ КОМПАНИИ
            </div>
        </div>
        <div class="block-text-image-left__text">
            ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» в партнерстве переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков. <br>
            <br>
            «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель. Прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани.ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани.
        </div>
        <div class="block-text-image-left__image">
            <img src="/upload/medialibrary/4bc/4bce75d1a4dd8eb1e46ecfdc6980b83a.png" alt="">
        </div>
    </div>




    <div class="block-separator">Блок с текстом и картинкой слева</div>

    <div class="block-text-image-right">
        <div class="block-text-image-right__title">
            <div class="block-text-image-right__title_block h4">
                ИСТОРИЯ КОМПАНИИ
            </div>
        </div>
        <div class="block-text-image-right__image">
            <img src="/upload/medialibrary/4bc/4bce75d1a4dd8eb1e46ecfdc6980b83a.png" alt="">
        </div>
        <div class="block-text-image-right__text">
            ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» в партнерстве переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков. <br>
            <br>
            «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель. Прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани.ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани.
        </div>
    </div>



    <div class="block-separator">Блок с текстом и картинками с права</div>

    <div class="block-text-image-left-small">
        <div class="block-text-image-left-small__title">
            <div class="block-text-image-left-small__title_block">
            </div>
        </div>
        <div class="block-text-image-left-small__text">
            ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» в партнерстве переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков.
            <br><br>
            «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель. Прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани.ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель (газ — метан). «Магнит» на газодизель (газ и. ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков.«Магнит» на гаИталгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков.«Магнит» на газодизель (газ и. ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузоодизель (газ и. ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков.Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» в партнерстве переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков.
            <br><br>
            «Магнит» на газодизель (газ и. ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков.
            <br><br>
            «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» в партнерстве с ООО «Магнит» на газодизель (газ и. ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков.«Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель. Прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани.ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани.
        </div>
        <div class="block-text-image-left-small__image">
            <a class="popup_image" href="/upload/medialibrary/e3a/e3aa306c6583f45401195c48a88a4645.png">
                <img  src="/upload/medialibrary/e3a/e3aa306c6583f45401195c48a88a4645.png" alt="">
            </a>
            <a class="popup_image" href="/upload/medialibrary/e3a/e3aa306c6583f45401195c48a88a4645.png">
                <img  src="/upload/medialibrary/e3a/e3aa306c6583f45401195c48a88a4645.png" alt="">
            </a>
        </div>
    </div>




    <div class="block-separator">Блок с текстом и картинкой с лева 2</div>

    <div class="block-text-image-alt">
        <div class="block-text-image-alt-right__image">
            <img src="/upload/medialibrary/1fd/1fd5497a0e639d0b8b89a35937ea9bd3.png" alt="">
        </div>
        <div class="block-text-image-alt-right__text">
            <h2>Редуктор №1</h2><br>
            <p>
                Фирменный установочный центр «ИТАЛГАЗ ИНЖИНИРИНГ» устанавливает и обслуживает автомобильное газобаллонное оборудование с 2004 года. В техцентре работают высококлассные опытные специалисты, прошедшие обучение у итальянских производителей ГБО.<br><br>

                Мы выполняем работы любой сложности и находим технические решения для самых современных автомобилей класса Евро-4/5. «ИТАЛГАЗ ИНЖИНИРИНГ» первый в России освоил установку газобаллонного оборудования на дизельные автомобили
            </p>
        </div>
    </div>



    <div class="block-separator">Текстовый блок с заголовком</div>

    <div class="block-text">
        <div class="block-text__title">
            <div class="block-text__title_block h4">
                Про дилерскую сеть
            </div>
        </div>
        <div class="block-text__text">
            ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» в партнерстве переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков.
            <br><br>
            «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани. ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель. Прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани.ООО «Италгаз Инжиниринг» в партнерстве с ООО «Компания Альфа» переведут 250 грузовиков «Магнит» на газодизель (газ — метан). Пройдены успешные испытания прототипа MAN TGX 28.360 и собраны первые 3 грузовика в Казани.
        </div>

    </div>




    <div class="block-separator">Раскрывающийся блок</div>

    <div class="drop-block">
        <div class="drop-block-title h4">
            Заголовок
            <div class="drop-block-title-close h6" onclick="jsMain.dropBlock(this)">Закрыть</div>
        </div>
        <div class="drop-block-button-more h6" onclick="jsMain.dropBlock(this)">Подробнее ></div>
        <div class="drop-block-text">
            <div class="drop-block-text-wrap">
                <div class="drop-block-content">
                    Lorem ipsum dolor sit amet, consectetur adipisicing elit. A aut blanditiis corporis cum eligendi ex laboriosam magnam minus mollitia nisi pariatur perferendis quasi qui sed tempora velit, veniam. Illum, minima?
                </div>
                <div class="drop-block-img">
                    <img src="/upload/medialibrary/e3a/e3aa306c6583f45401195c48a88a4645.png" alt="">
                </div>
            </div>
        </div>
    </div>




    <div class="block-separator">Блок с табами пример 1</div>

    <div class="tabs">

        <ul class="tabs__caption h4">
            <li class="active">1-я вкладка</li>
            <li>2-я вкладка</li>
        </ul>

        <div class="tabs__content active">
            Содержимое первого блока
        </div>

        <div class="tabs__content">
            Содержимое второго блока
        </div>

    </div>




    <div class="block-separator">Блок с табами пример 2</div>

    <div class="tabs">
        <ul class="tabs__caption h4">
            <li class="active">Об СТО</li>
            <li>Цены</li>
            <li>Акции</li>
        </ul>


        <div class="tabs__content active">
            <p style="text-align: center;">
                <img alt="banner1.png" src="/upload/medialibrary/39b/39b07a5fe8455473a2b70b1cd8902355.png"
                     title="banner1.png" align="middle">
            </p>
            <p>
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Asperiores, est necessitatibus non nulla sed soluta tempore! Amet et exercitationem, fugiat impedit incidunt, magni molestias nam nisi quisquam rerum ut voluptatum.
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Asperiores, est necessitatibus non nulla sed soluta tempore! Amet et exercitationem, fugiat impedit incidunt, magni molestias nam nisi quisquam rerum ut voluptatum.
            </p>
            <br>
            <div class="block-buttons">
                <a href="#" class="button-red">Записаться на установку</a> <a href="#" class="button-red">Записаться на ремонт или ТО</a>
            </div>
        </div>

        <div class="tabs__content">
            <p style="text-align: center;">
                <img alt="banner1.png" src="/upload/medialibrary/39b/39b07a5fe8455473a2b70b1cd8902355.png"
                     title="banner1.png" align="middle">
            </p>
            <p>
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Dignissimos, dolorum earum et ex explicabo iusto laboriosam magni molestias nostrum, nulla quas quod quos sit tempore, voluptas. Aliquid, delectus maiores! Repudiandae.
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Dignissimos, dolorum earum et ex explicabo iusto laboriosam magni molestias nostrum, nulla quas quod quos sit tempore, voluptas. Aliquid, delectus maiores! Repudiandae.
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Dignissimos, dolorum earum et ex explicabo iusto laboriosam magni molestias nostrum, nulla quas quod quos sit tempore, voluptas. Aliquid, delectus maiores! Repudiandae.
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Dignissimos, dolorum earum et ex explicabo iusto laboriosam magni molestias nostrum, nulla quas quod quos sit tempore, voluptas. Aliquid, delectus maiores! Repudiandae.
            </p>
            <br>
            <div class="block-buttons">
                <a href="#" class="button-red">Записаться на установку</a> <a href="#" class="button-red">Записаться на ремонт или ТО</a>
            </div>
        </div>

        <div class="tabs__content">
            <p style="text-align: center;">
                <img alt="banner1.png" src="/upload/medialibrary/39b/39b07a5fe8455473a2b70b1cd8902355.png"
                     title="banner1.png" align="middle">
            </p>
            <p>
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cupiditate illo molestias tempora! A accusantium, architecto aspernatur cum deleniti, laborum laudantium molestias mollitia nobis odio quisquam, quos rerum sed sequi voluptatum?
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cupiditate illo molestias tempora! A accusantium, architecto aspernatur cum deleniti, laborum laudantium molestias mollitia nobis odio quisquam, quos rerum sed sequi voluptatum?
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cupiditate illo molestias tempora! A accusantium, architecto aspernatur cum deleniti, laborum laudantium molestias mollitia nobis odio quisquam, quos rerum sed sequi voluptatum?
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cupiditate illo molestias tempora! A accusantium, architecto aspernatur cum deleniti, laborum laudantium molestias mollitia nobis odio quisquam, quos rerum sed sequi voluptatum?
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cupiditate illo molestias tempora! A accusantium, architecto aspernatur cum deleniti, laborum laudantium molestias mollitia nobis odio quisquam, quos rerum sed sequi voluptatum?
                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cupiditate illo molestias tempora! A accusantium, architecto aspernatur cum deleniti, laborum laudantium molestias mollitia nobis odio quisquam, quos rerum sed sequi voluptatum?
            </p>
            <br>
            <div class="block-buttons">
                <a href="#" class="button-red">Записаться на установку</a> <a href="#" class="button-red">Записаться на ремонт или ТО</a>
            </div>
        </div>
    </div>




    <div class="block-separator">Блок с кнопками</div>

    <div class="block-buttons">
        <a href="#" class="button-red">Записаться на установку</a> <a href="#" class="button-red">Записаться на ремонт или ТО</a>
    </div>




    <div class="block-separator">Блок с навигационными ссылками</div>

    <div class="small-link-block h4">
        <a href="#test">Об СТО</a>
        <a href="#test">Цены</a>
        <a href="#test">Акции</a>
    </div>



    <div class="block-separator">Блок с большими красными цифрами</div>


    <div class="block-big-red-num">
        <div class="block-big-red-num-item">
            <div class="block-big-red-num__val">90 <div class="suffix">%</div></div>
            <div class="block-big-red-num__text">клиентов приезжают
                по рекомендации </div>
        </div>
        <div class="block-big-red-num-item">
            <div class="block-big-red-num__val">12 <div class="suffix">лет</div></div>
            <div class="block-big-red-num__text">опыт работы</div>
        </div>
        <div class="block-big-red-num-item">
            <div class="block-big-red-num__val">5 <div class="suffix">лет</div></div>
            <div class="block-big-red-num__text">гарантии на все
                виды работ</div>
        </div>
    </div>




    <div class="block-separator">Стандартная таблица</div>

    <div class="table-wrap">
        <table style="margin: auto;">
            <tr>
                <td></td>
                <td><b>4 цилиндра</b></td>
                <td><b>6 цилиндров</b></td>
                <td><b>8 цилиндров</b></td>
            </tr>
            <tr>
                <td>OMVL</td>
                <td>45000 рублей</td>
                <td>55000 рублей</td>
                <td>35000 рублей</td>
            </tr>
            <tr>
                <td>Saver</td>
                <td>30000 рублей</td>
                <td>45000 рублей</td>
                <td>40000 рублей</td>
            </tr>
        </table>
    </div>


    <div class="block-separator">Раскрывающийся блок с картинкой</div>

    <div class="drop-block-image">
        <div class="drop-block-image-wrap-image">
            <img alt="banner1.png" src="/upload/medialibrary/3ea/3eae750f3004efe18e13f13e5c8b1850.png">
        </div>
        <div class="drop-block-image-wrap">
            <div class="drop-block-image-title h5">
                Заголовок
                <div class="drop-block-image-title-close h6" onclick="jsMain.dropBlockImage(this)">Закрыть</div>
            </div>
            <div class="drop-block-preview">
                Предложение действительно до 31.12.2020
            </div>
            <div class="drop-block-image-button-more h6" onclick="jsMain.dropBlockImage(this)">Подробнее ></div>
            <div class="drop-block-image-text">
                <div class="drop-block-image-text-wrap">
                    <div class="drop-block-image-content">
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit. A aut blanditiis corporis cum eligendi ex laboriosam magnam minus mollitia nisi pariatur perferendis quasi qui sed tempora velit, veniam. Illum, minima?
                    </div>
                    <div class="drop-block-image-img">
                        <img src="/upload/medialibrary/e3a/e3aa306c6583f45401195c48a88a4645.png" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>




    <div class="block-separator">Блок тех поддержки</div>

    <div class="bock-support">
        <div class="bock-support-item">
            <div class="bock-support-icon"><img src="/local/templates/italgas/img/telegram_app.svg" alt=""></div>
            <div class="bock-support-name h5">telegram</div>
            <div class="bock-support-text">Чат-бот в телеграм</div>
            <div class="bock-support-button"><a href="#" class="button-red">Начать чат</a></div>
        </div>
        <div class="bock-support-item">
            <div class="bock-support-icon"><img src="/local/templates/italgas/img/chat.svg" alt=""></div>
            <div class="bock-support-name h5">Чат</div>
            <div class="bock-support-text">Консультация онлайн с 9 до 17 по Москве</div>
            <div class="bock-support-button"><a href="#" class="button-red">Начать чат</a></div>
        </div>
        <div class="bock-support-item">
            <div class="bock-support-icon"><img src="/local/templates/italgas/img/mail.svg" alt=""></div>
            <div class="bock-support-name h5">Электронная почта</div>
            <div class="bock-support-text">Ответим на вопросы в течение 24 часов</div>
            <div class="bock-support-button"><a href="#" class="button-red">Отправить e-mail</a></div>
        </div>
        <div class="bock-support-item">
            <div class="bock-support-icon"><img src="/local/templates/italgas/img/com.svg" alt=""></div>
            <div class="bock-support-name h5">ВКОНТАКТЕ</div>
            <div class="bock-support-text">Задавайте вопросы и получайте ответы прямо в социальной сети</div>
            <div class="bock-support-button"><a href="#" class="button-red">Задать вопрос</a></div>
        </div>
    </div>




    <div class="block-separator">Блок галлерея изображений</div>


    <div class="block-gallery">
        <a class="block-gallery-item" href="/upload/medialibrary/e3a/e3aa306c6583f45401195c48a88a4645.png" data-fancybox="gallery">
            <div class="block-gallery-item-wrap">
                <img src="/upload/medialibrary/e3a/e3aa306c6583f45401195c48a88a4645.png" alt="">
            </div>
        </a>
        <a class="block-gallery-item" href="/upload/medialibrary/e3a/e3aa306c6583f45401195c48a88a4645.png" data-fancybox="gallery">
            <div class="block-gallery-item-wrap">
                <img src="/upload/medialibrary/e3a/e3aa306c6583f45401195c48a88a4645.png" alt="">
            </div>
        </a>
        <a class="block-gallery-item" href="/upload/medialibrary/e3a/e3aa306c6583f45401195c48a88a4645.png" data-fancybox="gallery">
            <div class="block-gallery-item-wrap">
                <img src="/upload/medialibrary/e3a/e3aa306c6583f45401195c48a88a4645.png" alt="">
            </div>
        </a>
    </div>


    <div class="block-separator">Блок с иконками горизонтальный</div>

        <div class="block-icon-hor">
            <div class="block-icon-hor-item">
                <div class="block-icon-hor-icon"><img src="/local/templates/italgas/img/icon/administrator_male.svg" alt=""></div>
                <div class="block-icon-hor-title h5">Юридические лица</div>
                <div class="block-icon-hor-text">Text</div>
            </div>
            <div class="block-icon-hor-item">
                <div class="block-icon-hor-icon"><img src="/local/templates/italgas/img/icon/account.svg" alt=""></div>
                <div class="block-icon-hor-title h5">Физические лица (старше 18 лет)</div>
                <div class="block-icon-hor-text">Text</div>
            </div>
        </div>



    <div class="block-separator">Блок с иконками вертикальный</div>


    <div class="block-icon-vert">
        <div class="block-icon-vert-wrap">
            <div class="block-icon-vert-item">
                <div class="block-icon-vert-icon"><img src="/local/templates/italgas/img/icon/maintenance.svg" alt=""></div>
                <div class="block-icon-vert-title h4">Обратитесь в аккредитованный пункт переоборудования</div>
            </div>
            <div class="block-icon-vert-item">
                <div class="block-icon-vert-icon"><img src="/local/templates/italgas/img/icon/sale.svg" alt=""></div>
                <div class="block-icon-vert-title h4">Установите ГБО OMVL со скидкой в размере субсидии</div>
            </div>
            <div class="block-icon-vert-item">
                <div class="block-icon-vert-icon"><img src="/local/templates/italgas/img/icon/gas.svg" alt=""></div>
                <div class="block-icon-vert-title h4">Получите бонусы от ГАЗПРОМ Газомоторное топливо</div>
            </div>
        </div>
    </div>



    <div class="block-separator">Блок с иконками горизонтальный со стрелками</div>


    <div class="block-icon-hor-arrow">
        <div class="block-icon-hor-arrow-item">
            <div class="block-icon-hor-arrow-icon"><img src="/local/templates/italgas/img/icon/administrator_male.svg" alt=""></div>
            <div class="block-icon-hor-arrow-title h5">Юридические лица</div>
        </div>
        <div class="block-icon-hor-arrow-item-smal">
            <div class="block-icon-hor-arrow-icon"><img src="/local/templates/italgas/img/icon/up_arrow.svg" alt=""></div>
        </div>
        <div class="block-icon-hor-arrow-item">
            <div class="block-icon-hor-arrow-icon"><img src="/local/templates/italgas/img/icon/receive_cash.svg" alt=""></div>
            <div class="block-icon-hor-arrow-title h5">Государственная субсидия до 2/3 стоимости оборудования ГБО и работ</div>
        </div>
        <div class="block-icon-hor-arrow-item-smal">
            <div class="block-icon-hor-arrow-icon"><img src="/local/templates/italgas/img/icon/up_arrow.svg" alt=""></div>
        </div>
        <div class="block-icon-hor-arrow-item">
            <div class="block-icon-hor-arrow-icon"><img src="/local/templates/italgas/img/icon/wallet.svg" alt=""></div>
            <div class="block-icon-hor-arrow-title h5">Выплата до 48 000 р. за рекламу + 10% скидка на КПГ</div>
        </div>
    </div>




    <div class="block-separator">Блок слайдер</div>

    <div class="swiper-slider">
        <div class="swiper-container" style="width: 100%;height: 360px;">
            <div class="swiper-wrapper">
                <div class="swiper-slide"><img src="/upload/medialibrary/7e6/7e69cc50d2044350fe3a6a83e3b37397.png" alt=""></div>
                <div class="swiper-slide"><img src="/upload/medialibrary/df3/df3ba1b4cdace51d90926d89691a9197.png" alt=""></div>
                <div class="swiper-slide"><img src="/upload/medialibrary/df3/df3ba1b4cdace51d90926d89691a9197.png" alt=""></div>
                <div class="swiper-slide"><img src="/upload/medialibrary/df3/df3ba1b4cdace51d90926d89691a9197.png" alt=""></div>
                <div class="swiper-slide"><img src="/upload/medialibrary/df3/df3ba1b4cdace51d90926d89691a9197.png" alt=""></div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>




    <div class="block-separator">Двойной текстовый блок</div>

    <div class="block-double-text">
        <div class="block-double-text-item">
            <h4>Вы получаете топливную карту ЭкоГаз+ с лимитом бонусов (до 48 000 бонусов) всместе с комплектом документов на ГБО в ППТО </h4>
            <br>
            <p>
                без дополнительных платежей<br>
                1 бонус = 1 рубль<br>
                бонусами можно оплатить 50% стоимости КПГ в сети АГНКС ГГМТ<br>
                получите инструкцию по активации карты в ППТО<br>
            </p>
        </div>
        <div class="block-double-text-item">
            <h4>Вы получаете топливную карту ЭкоГаз+ с лимитом бонусов (до 48 000 бонусов) всместе с комплектом документов на ГБО в ППТО </h4>
            <br>
            <p>
                необходимо заключить договор на размещение рекламы с ООО ГМТ<br>
                срок размещения рекламы - 30 календарных дней<br>
                Вы получаете скидку 10% на лимитированный объем топлива (КПГ)<br>
                необходимо заключить договор поставки КПГ либо доп.соглашение к действующему договору с ООО ГММТ
                срок предоставления скидки - 1 год<br>
            </p>
        </div>
    </div>



    <div class="block-separator">Блок с контактами</div>

    <div class="block-contacts">
        <div class="block-contacts-data">
            <div class="block-contacts-data-title h2">Италгаз Москва</div>
            <div class="block-contacts-data-item">
                <div class="block-contacts-data-icon"><img src="/local/templates/italgas/img/icon/place_marker.svg" alt=""></div>
                <div class="block-contacts-data-wrap">
                    <div class="block-contacts-data-name">Адрес</div>
                    <div class="block-contacts-data-text">Московская область, Долгопрудный, Лихачевский пр.,д. 33, корп. 1,</div>
                </div>
            </div>
            <div class="block-contacts-data-item">
                <div class="block-contacts-data-icon"><img src="/local/templates/italgas/img/icon/phone.svg" alt=""></div>
                <div class="block-contacts-data-wrap">
                    <div class="block-contacts-data-name">Телефон</div>
                    <div class="block-contacts-data-text"><a href="tel:+79202535273">+7 (920) 253-52-73</a></div>
                </div>
            </div>
            <div class="block-contacts-data-item">
                <div class="block-contacts-data-icon"><img src="/local/templates/italgas/img/icon/email.svg" alt=""></div>
                <div class="block-contacts-data-wrap">
                    <div class="block-contacts-data-name">Эл. почта</div>
                    <div class="block-contacts-data-text"><a href="mailto:info@italgas.ru">info@italgas.ru</a></div>
                </div>
            </div>
        </div>
        <div class="block-contacts-map">
            <?$APPLICATION->IncludeComponent(
                "bitrix:map.yandex.view",
                ".default",
                array(
                    "API_KEY" => "",
                    "CONTROLS" => array(
                        0 => "ZOOM",
                        1 => "MINIMAP",
                        2 => "TYPECONTROL",
                        3 => "SCALELINE",
                    ),
                    "INIT_MAP_TYPE" => "MAP",
                    "MAP_DATA" => "a:5:{s:10:\"yandex_lat\";d:55.73829999999371;s:10:\"yandex_lon\";d:37.59459999999997;s:12:\"yandex_scale\";i:10;s:10:\"PLACEMARKS\";a:1:{i:0;a:3:{s:3:\"LON\";d:37.61039284667966;s:3:\"LAT\";d:55.74972629745275;s:4:\"TEXT\";s:27:\"Тестовая точка\";}}s:9:\"POLYLINES\";a:0:{}}",
                    "MAP_HEIGHT" => "500",
                    "MAP_ID" => "",
                    "MAP_WIDTH" => "",
                    "OPTIONS" => array(
                        0 => "ENABLE_SCROLL_ZOOM",
                        1 => "ENABLE_DBLCLICK_ZOOM",
                        2 => "ENABLE_DRAGGING",
                    ),
                    "COMPONENT_TEMPLATE" => ".default"
                ),
                false
            );?>



        </div>
    </div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>