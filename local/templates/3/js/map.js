/* $(document).ready(function () {
 ymaps.ready(init);
});
	function init() {
		var myMap = new ymaps.Map('map', {
			center: [55.751574, 37.573856],
			zoom: 9
		}, {
			searchControlProvider: 'yandex#search'
		});

		var placemark = new ymaps.Placemark(myMap.getCenter(), {
			balloonContentBody: '<div class="map-content">' +
				'<div class="map-content__link">' +
				'<a href="#" class="h6 link-underline">Италгаз-Москва</a>' +
				'</div>' +
				'<p>Московская область, Долгопрудный, Лихачевский пр.,д. 33, корп. 1</p>' +
				'<p>+7 (495) 215-07-39</p>' +
				'</div>'
		}, {
			iconLayout: 'default#image',
			iconImageHref: 'css/img/map-active.svg',
			iconImageSize: [54, 67],
			iconImageOffset: [-27, 0],
			hideIconOnBalloonOpen: false
		});

		var placemark2 = new ymaps.Placemark([55.441574, 37.383856], {
			balloonContentBody: '<div class="map-content">' +
				'<div class="map-content__link">' +
				'<a href="#" class="h6 link-underline">Италгаз</a>' +
				'</div>' +
				'<p>Московская область, Долгопрудный, Лихачевский пр.,д. 33, корп. 1</p>' +
				'<p>+7 (495) 215-07-39</p>' +
				'</div>'
		}, {
			iconLayout: 'default#image',
			iconImageHref: 'css/img/map.svg',
			iconImageSize: [54, 67],
			iconImageOffset: [-27, 0],
			hideIconOnBalloonOpen: false
		});

		myMap.geoObjects
			.add(placemark)
			.add(placemark2);
	}
*/
