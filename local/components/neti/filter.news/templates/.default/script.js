window.addEventListener('DOMContentLoaded', () => {
    jsFilterCase.init();
});

var jsFilterCase = {
    'init': function () {

    //Применить фильтр
    // $('#form-case-filter .select').on('click', function () {
    //     // jsFilterCase.filterApply();
    // });
    },
    'filter': {},
    /*
    * Собрать данные с формы фильтра и применить его
    */
    'filterApply': function (clearAll = false) {

        //Данные select с формы
        // var formData = JSON.stringify($('#form-news-filter').serializeArray());

        //Отправляем данные в компонент для формирования массива фильтра

        BX.ajax.runComponentAction('neti:filter.news',
            'sendForm', {
                mode: 'class',
                data: {
                    post: {
                        field: jsFilterCase.filter,
                    }
                },
            })
            .then(function(response) {



                    //Обновляем список элементов с учетом фильтра
                    BX.ajax.post (//Выполняем POST запрос
                        '#',
                        {filter: response.data},
                        function (data) {
                            $('.ajax_reload_area').html(data);
                        });
                }
            );
    },
    'setValue': function (name, val, el, elClass) {
        jsFilterCase.filter[name] = val;
        $("."+elClass).removeClass('active');
        $(el).addClass('active');
        jsFilterCase.filterApply();
    },
    'setSearch': function (name, elClass) {
        jsFilterCase.filter[name] = $("."+elClass).val();
        jsFilterCase.filterApply();
    },
    'setPeriod': function (val) {
        jsFilterCase.filter['DATE_PERIOD'] = val;
        jsFilterCase.filterApply();
    },
};










