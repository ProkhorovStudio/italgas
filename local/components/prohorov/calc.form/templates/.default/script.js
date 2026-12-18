BX.ready(function() {

    $('.cookie-modal .close').click(function(){
        $('.cookie-modal,.wrp-form').removeClass('show');
    })

    $('.thanks-modal-form .close').click(function(){
        $('.thanks-modal-form,.wrp-form').removeClass('show');
    })


    $('#lead-form #politika').click(function(e){
        if($(this).is(':checked')){
            e.preventDefault();
            $('.cookie-modal,.wrp-form').addClass('show');
        }
    })

    $('.cookie-modal .accept').click(function(){
        $('#lead-form #politika').addClass('open');
        $('#lead-form #politika').prop('checked', true);
        $('.cookie-modal,.wrp-form').removeClass('show');
    })


    let form = BX("w0");
    BX.bind(form, "submit", BX.proxy(sendSms, this));


    function sendSms(e){
        e.preventDefault();

        var form = e.currentTarget || e.target;

        var data = {};

        new FormData(form).forEach(function(value, key) {
            data[key] = value;
        });

        if(data){
            BX.ajax.runComponentAction('prohorov:calc.form', 'sendSms', {
                mode: 'class',
                dataType: 'json',
                data: { dataSms: data }
            })
                .then(function(response) {
                    if(response.status == 'success' && response.data){
                        $('.thanks-modal-form,.wrp-form').addClass('show');
                        setTimeout(function (){location.reload()},1000);
                    }
                    else{

                    }
                })
                .catch(function(error) {
                    console.error('AJAX ошибка:', error);
                });
        }

    }



    // Находим элемент по ID
    var regionSelect = BX('leadform-region_id');
    var sitySelect = BX('leadform-city_id');
    var stoSelect = BX('leadform-dealer_id');

        BX.bind(regionSelect, 'change', function() {
            var regionId = this.value;
            var citySelect = BX('leadform-city_id');
            var stoSelect = BX('leadform-dealer_id');
            if (regionId) {
                BX.ajax.runComponentAction('prohorov:calc.form', 'getCity', {
                    mode: 'class',
                    data: { idRegion: regionId }
                })
                    .then(function(response) {
                        if(response.status == 'success' && response.data){
                            for (var i = citySelect.options.length - 1; i >= 1; i--) {
                                citySelect.remove(i);
                            }
                            for (var i = stoSelect.options.length - 1; i >= 1; i--) {
                                stoSelect.remove(i);
                            }
                            // Добавляем новые города из ответа
                            //citySelect.remove(1);
                            //stoSelect.remove(1);
                            response.data.forEach(function(city) {
                                var option = document.createElement('option');
                                option.value = city.ID;
                                option.text = city.NAME;
                                citySelect.appendChild(option);
                            });
                        }
                        else{

                            while(citySelect.options.length > 1){
                                citySelect.remove(1);
                            }
                        }
                    })
                    .catch(function(error) {
                        console.error('AJAX ошибка:', error);
                    });
            }
        });

    BX.bind(sitySelect, 'change', function() {
        var cityId = this.value;
        var stoSelect = BX('leadform-dealer_id');
        if (cityId) {
            BX.ajax.runComponentAction('prohorov:calc.form', 'getSto', {
                mode: 'class',
                data: { idCity: cityId }
            })
                .then(function(response) {
                    if(response.status == 'success' && response.data){

                        for (var i = stoSelect.options.length - 1; i >= 1; i--) {
                            stoSelect.remove(i);
                        }
                        // Добавляем новые города из ответа
                        //stoSelect.remove(1);
                        response.data.forEach(function(city) {
                            var option = document.createElement('option');
                            option.value = city.ID;
                            option.text = city.NAME;
                            stoSelect.appendChild(option);
                        });
                    }
                    else{

                        while(stoSelect.options.length > 1){
                            stoSelect.remove(1);
                        }
                    }
                })
                .catch(function(error) {
                    console.error('AJAX ошибка:', error);
                });
        }
    });




});


