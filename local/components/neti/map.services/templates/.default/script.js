$( document ).ready(function(){
    $( ".filter-block__button-pre-filtr" ).click(function(){
        $('.filter-block__button-pre-filtr-block').toggleClass('open');
    });


    $( ".filter-block__button-pre-filtr" ).click(function(){
        $('.filter-block__button-pre-filtr-block').toggleClass('open');
    });
    //filter-block__button

    $( ".tabs-contact-point__button-map" ).click(function(){
        $('.tabs-contact-point__button-map').addClass('active');
        $('.tabs-contact-point__map').addClass('active');
        $('.tabs-contact-point__button-list').removeClass('active');
        $('.tabs-contact-point__list').removeClass('active');
    });

    $( ".tabs-contact-point__button-list" ).click(function(){
        $('.tabs-contact-point__button-list').addClass('active');
        $('.tabs-contact-point__list').addClass('active');
        $('.tabs-contact-point__button-map').removeClass('active');
        $('.tabs-contact-point__map').removeClass('active');
    });

    $(".js-regions").select2({
        placeholder: 'Выберите город',
        width: '100%',
    });

    $('.js-regions').on('change', function () {
        filterApply();
    });

    $('.filter-block__button-pre-filtr-block__element').on('change', function () {
        filterApply();
    });


    setTimeout(function () {
        filterApply();
    }, 2000);
});

var gMapInit = {
    objectsManager: null,
    pins: {},
    center: '',
    zoom: '',
    mapSelector: '',
    pathToSvg: '',
    clusterIcons: '',
    iconImageHref: '',
    balloonContentLayout: '',
    map: null,
    mapOptions: [],
    MyBalloonContentLayout: [],
    MyBalloonLayout: [],
    geoObjects: [],
    clusterer: [],
    arParams: {},
    // lang:'en_US',
    init: function(options) {
        var _this = this;
        this.pins = options.pins || {};
        this.arParams = options.arParams || {};
        this.center = options.center || {};
        this.zoom = options.zoom || 11;
        this.mapSelector = options.mapSelector || '';
        this.pathToSvg = options.pathToSvg || '';
        this.clusterIcons = options.clusterIcons || '';
        this.iconImageHref = options.iconImageHref || '';
        this.balloonContentLayout = options.balloonContentLayout || '';
        if (typeof ymaps != 'undefined') {

            _this.mapOptions = {
                center: _this.center,
                zoom: _this.zoom,
                controls: ['zoomControl', 'geolocationControl'],
            };
            ymaps.ready(function() {
                _this.map = new ymaps.Map($(_this.mapSelector)[0], _this.mapOptions);
                _this.map.behaviors.disable('scrollZoom');
                _this.map.events.add('click', function onMapClick() {
                    if (_this.map.behaviors.isEnabled('scrollZoom')) {
                        // _this.map.events.remove('click', onMapClick);
                    } else {
                        _this.map.behaviors.enable('scrollZoom');
                    }
                });

                if ($(window).width() < 740) {
                    _this.map.behaviors.disable('scrollZoom');
                }

                _this.MyBalloonLayout = ymaps.templateLayoutFactory.createClass(
                    '<div class="placemark">' +
                    '$[[options.contentLayout observeSize]]' +
                    '</div>',
                    {
                        /**
                         * Строит экземпляр макета на основе шаблона и добавляет его в родительский HTML-элемент.
                         */
                        build: function() {
                            this.constructor.superclass.build.call(this);
                            this._$element = $('.placemark__wrapper', this.getParentElement());
                            this.applyElementOffset();
                            this.setMaxSize(420, 'auto');
                            this._$element.find('.js-map-balloon-close').
                            on('click', $.proxy(this.onCloseClick, this));
                            if ($('.placemark__wrapper').outerHeight() <
                                $('.placemark__content').outerHeight() - 30) {
                                $('.placemark__content').
                                css('height', $('.placemark__wrapper').outerHeight());
                            }

                            if ($('.mobile-flag').is(':visible') == true) {
                                $('.js-filters-open').hide();
                                $('.js-proposal-open').hide();
                                $('.js-search').hide();
                            }
                        },

                        setMaxSize: function (width, height) {
                            this._$ymaps = this._$element.parent().parent();
                            if (this._$ymaps) {
                                this._$ymaps.css('min-width', width);
                                this._$ymaps.css('min-height', height);
                            }
                        },

                        /**
                         * Удаляет содержимое макета из DOM.
                         */
                        clear: function() {
                            this._$element.find('.button--medium').off('click');
                            this.constructor.superclass.clear.call(this);

                            if ($('.mobile-flag').is(':visible') == true) {
                                $('.js-filters-open').show();
                                $('.js-proposal-open').show();
                                $('.js-search').show();
                            }
                        },

                        /**
                         * Метод будет вызван системой шаблонов АПИ при изменении размеров вложенного макета.
                         */
                        onSublayoutSizeChange: function() {
                            _this.MyBalloonLayout.superclass.onSublayoutSizeChange.apply(
                                this, arguments);
                            if (!this._isElement(this._$element)) {
                                return;
                            }
                            this.applyElementOffset();
                            this.events.fire('shapechange');
                        },
                        /**
                         * Сдвигаем балун, чтобы "хвостик" указывал на точку привязки.
                         */
                        applyElementOffset: function() {
                            this._$element.css({
                                left: -(this._$element[0].offsetWidth) / 2,
                                top: -(this._$element[0].offsetHeight),
                            });
                        },

                        /**
                         * Закрывает балун при клике на крестик, кидая событие "userclose" на макете.
                         */
                        onCloseClick: function(e) {
                            e.preventDefault();
                            this.events.fire('userclose');
                        },

                        /**
                         * Используется для автопозиционирования (balloonAutoPan).
                         */
                        getShape: function() {
                            if (!this._isElement(this._$element)) {
                                return _this.MyBalloonLayout.superclass.getShape.call(this);
                            }
                            var position = this._$element.position();
                            return new ymaps.shape.Rectangle(
                                new ymaps.geometry.pixel.Rectangle([
                                    [position.left + 20, position.top], [
                                        position.left + this._$element[0].offsetWidth,
                                        position.top + this._$element[0].offsetHeight,
                                    ],
                                ]));
                        },

                        /**
                         * Проверяем наличие элемента (в ИЕ и Опере его еще может не быть).
                         */
                        _isElement: function(element) {
                            return element && element[0];
                        },
                    }
                );
                // Создание вложенного макета содержимого балуна.
                _this.MyBalloonContentLayout = ymaps.templateLayoutFactory.createClass(
                    _this.balloonContentLayout
                );
                _this.clusterer = new ymaps.Clusterer({
                    hasBalloon: false,
                    clusterIcons: [
                        {
                            href: _this.clusterIcons,
                            size: [48, 48],
                            offset: [-24, -24],
                        }],
                });
                _this.add();
            });
        }
        return this;
    },
    add: function() {
        var _this = this;

        _this.geoObjects = [];
        for (var i = 0, l = _this.pins.length; i < l; i++) {
            var pointData = _this.pins[i];
            //console.log(pointData);
            if (pointData.props.logo) {
                var geoObject = new ymaps.Placemark([pointData[0], pointData[1]],
                    pointData.props,
                    {
                        balloonShadow: false,
                        balloonLayout: _this.MyBalloonLayout,
                        balloonContentLayout: _this.MyBalloonContentLayout,
                        balloonPanelMaxMapArea: 0,
                        iconLayout: 'default#image',
                        iconImageHref: _this.iconImageHref,
                        iconImageSize: [32, 45],
                        iconImageOffset: [-16, -45],
                        hideIconOnBalloonOpen: false,
                        balloonOffset: [16, -20],
                    });
            } else {
                var geoObject = new ymaps.Placemark([pointData[0], pointData[1]],
                    pointData.props,
                    {
                        balloonShadow: false,
                        balloonLayout: _this.MyBalloonLayout,
                        balloonContentLayout: _this.MyBalloonContentLayout,
                        balloonPanelMaxMapArea: 0,
                        preset: 'islands#dotIcon',
                        iconColor: '#0562d0',
                        hideIconOnBalloonOpen: false,
                        balloonOffset: [16, -20],
                    });
            }

            var setMapData = function(props) {
                var html = _this.balloonContentLayout;
                $.each(props, function(index, value) {
                    html = html.replace('$[properties.' + index + ']', value);
                });
                $('.js-map-side-balloon').html(html);
                $('.js-map-side-balloon').addClass('active');
            };

            geoObject.events.add('click', function(e) {
                var target = e.get('target');

                if ($('.js-map-side-balloon').length > 0) {
                    e.preventDefault();
                    var $balloon = $('.js-map-side-balloon');
                    var props = target.properties._data;
                    if ($balloon.hasClass('active')) {
                        $('.js-map-side-balloon').removeClass('active');
                        setTimeout(function() {
                            setMapData(props);
                        }, 400);
                    } else {
                        setMapData(props);
                    }

                    _this.map.setCenter(e.get('coords'));
                    var newcoord = _this.map.getGlobalPixelCenter();

                    if ($('.g-map__balloon').length > 0) {
                        newcoord[0] -= 200;

                    } else if ($('.g-map__balloon--side-right').length > 0) {
                        newcoord[0] += 200;
                    }

                    _this.map.setGlobalPixelCengetGlobalPixelCenterter(newcoord);
                } else {

                }
            });

            _this.geoObjects[i] = geoObject;
        }

        _this.clusterer.add(_this.geoObjects);
        _this.map.geoObjects.add(_this.clusterer);
    },
    update: function(options) {
        var _this = this;
        this.center = options.center || {};
        this.pins = options.pins || {};
        this.map.geoObjects.removeAll();
        this.clusterer.removeAll();

        if (this.pins.length > 0) {
            _this.add();

            this.map.setBounds(_this.map.geoObjects.getBounds(), {
                checkZoomRange: true,
            }).then(function() {
                // setTimeout(function() {
                //     _this.map.setZoom(_this.zoom);
                // }, 0);
            });
        }
    },

};


function filterApply() {

    var typePointVal = [];

    $('.filter-block__button-pre-filtr-block__element').each(function(index,value){
        typePointVal.push($(value).find(':checked').attr('data-value'));
    });

    BX.ajax.runComponentAction('neti:map.services',
        'sendForm', {
            mode: 'class',
            data: {post: {
                    region: $('.js-regions').val(),
                    typePoint:typePointVal,
                    arParams: gMapInit.arParams
                }},
        })
        .then(function(response) {
            if(response.data.length !== 0){

                gMapInit.update(response.data);

                $('.filter-contacts-list').html('');
                var arrProp = response.data.pins;
                var tempVar = '';
                $.each(arrProp,function(index,value){
                    tempVar = '';
                    tempVar += '<div class="filter-contacts-list-item">';

                        tempVar += '<div class="filter-contacts-list-item-title">'+value.props.name+'</div>';

                        tempVar += '<div class="filter-contacts-list-item-img">';
                            tempVar += '<div class="filter-contacts-list-item-img-wrapper">';
                                tempVar += '<img src="'+value.props.img+'" alt="">';
                            tempVar += '</div>';
                        tempVar += '</div>';

                        tempVar += '<div class="filter-contacts-list-item-info">';
                            tempVar += '<div class="filter-contacts-list-item-info-address">'+value.props.address+'</div>';
                            tempVar += '<div class="filter-contacts-list-item-info-phone">';
                                var arrPropPhone = value.props.phone;
                                $.each(arrPropPhone,function(index,valuePhon){
                                    tempVar += '<div class="tabs-contact-point__list-phone"><a href="tel:'+valuePhon+'">'+valuePhon+'</a></div>';
                                });
                            tempVar += '</div>';
                        tempVar += '</div>';

                    tempVar += '</div>';

                    $('.filter-contacts-list').append(tempVar);

                });
            }
        });
}


function searchOnMap() {

    var typePointVal = [];

    $('.filter-block__button-pre-filtr-block__element').each(function(index,value){
        typePointVal.push($(value).find(':checked').attr('data-value'));
    });

    BX.ajax.runComponentAction('neti:map.services',
        'sendForm', {
            mode: 'class',
            data: {post: {
                    searchval: $('#filter-block-map-search-value').val(),
                    typePoint:typePointVal,
                    arParams: gMapInit.arParams
                }},
        })
        .then(function(response) {
            if(response.data.length !== 0){
                gMapInit.update(response.data);

                $('.tabs-contact-point__list ul').html('');
                var arrProp = response.data.pins;
                var tempVar = '';
                $.each(arrProp,function(index,value){
                    tempVar = '';
                    tempVar += '<li>';
                    tempVar += '<div class="tabs-contact-point__list-title">'+value.props.name+'</div>';
                    tempVar += '<div class="tabs-contact-point__list-address">'+value.props.address+'</div>';
                    tempVar += '<div class="tabs-contact-point__list-phones">';
                    var arrPropPhone = value.props.phone;
                    $.each(arrPropPhone,function(index,valuePhon){
                        tempVar += '<div class="tabs-contact-point__list-phone"><a href="tel:'+valuePhon+'">'+valuePhon+'</a></div>';
                    });
                    tempVar += '</div>';
                    tempVar += '</li>';
                    $('.tabs-contact-point__list ul').append(tempVar);
                });
            }
        });
}