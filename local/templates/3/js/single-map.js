$(document).ready(function () {
	ymaps.ready(function () {
		var myMap = new ymaps.Map('mapSingle', {
				center: [55.75, 37.65],
				zoom: 9
			}, {
				searchControlProvider: 'yandex#search'
			}),
			placemark = new ymaps.Placemark(null),
			longitude, latitude;
		myMap.geoObjects.add(placemark);
		$('.js-show-map').each(function () {
			var self = $(this);
			self.bind({
				click: function (e) {
					console.log('I am here!');
					e.preventDefault();
					longitude = self.attr('data-longitude');
					latitude = self.attr('data-latitude');

					placemark.geometry.setCoordinates([longitude, latitude]);
					placemark.options.set({
						iconLayout: 'default#image',
						iconImageHref: 'css/img/map-active.svg',
						iconImageSize: [54, 67],
						iconImageOffset: [-27, 0]
					});
					myMap.setCenter(placemark.geometry.getCoordinates());
					$('.js-popup-map').fadeIn();
					$('html').addClass("is-fixed");
				}
			})
		});
	});
});

// ymaps.ready(init);

// function init() {
// 	var myMap = new ymaps.Map('map', {
// 		center: [55.751574, 37.573856],
// 		zoom: 9
// 	}, {
// 		searchControlProvider: 'yandex#search'
// 	});

	// var placemark = new ymaps.Placemark(myMap.getCenter(), {
	// 	balloonContentBody: '<div class="map-content">' +
	// 		'<div class="map-content__link">' +
	// 		'<a href="#" class="h6 link-underline">Италгаз-Москва</a>' +
	// 		'</div>' +
	// 		'<p>Московская область, Долгопрудный, Лихачевский пр.,д. 33, корп. 1</p>' +
	// 		'<p>+7 (495) 215-07-39</p>' +
	// 		'</div>'
	// }, {
	// 	iconLayout: 'default#image',
	// 	iconImageHref: 'css/img/map-active.svg',
	// 	iconImageSize: [54, 67],
	// 	iconImageOffset: [-27, 0],
	// 	hideIconOnBalloonOpen: false
	// });

// 	myMap.geoObjects.add(placemark);
// }

