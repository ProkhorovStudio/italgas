$(document).ready(function () {
	if (window.matchMedia('(max-width: 1023px)').matches) {
		$('.js-submenu-link').on("click", function (e) {
			e.preventDefault();
			var $this = $(this);
			var $parent = $this.closest('.js-has-submenu');
			var $submenu = $parent.find('.js-submenu');
			$parent.toggleClass('is-active');
			$submenu.slideToggle();
		});
	}
	if ($.fn.select2 != undefined) {
		$(".js-select").each(function () {
			var $select = $(this);
			$select.select2({
				minimumResultsForSearch: -1,
				width: '100%',
				dropdownParent: $select.closest('.js-input-wrapper').find('.js-select-dropdown')
			})
		});
	}
	$('.js-select').each(function () {
		var $select = $(this);
		if ($select.val() != '') {
			$select.closest('.js-input-wrapper').find('.js-input-label').addClass('is-up');
		} else {
			$select.closest('.js-input-wrapper').find('.js-input-label').removeClass('is-up');
			$select.select2("close");
		}
	});
	$('.js-select').on("focus", function () {
		$(this).closest('.js-input-wrapper').find('.js-input-label').addClass('is-up');
	});
	$('.js-select').on("blur change", function () {
		var $select = $(this);
		if ($select.val() != '') {
			$select.closest('.js-input-wrapper').find('.js-input-label').addClass('is-up');
		} else {
			$select.closest('.js-input-wrapper').find('.js-input-label').removeClass('is-up');
		}
	});
	$('.js-input-label').on("click", function () {
		var $this = $(this);
		$this.addClass('is-up');
		$this.closest('.js-input-wrapper').find('.js-select').select2("open");
	});
	$('.js-select').on('select2:open', function (e) {
		var $select = $(this);
		$select.closest('.js-input-wrapper').addClass('is-top');
	});
	$('.js-select').on('select2:close', function (e) {
		var $select = $(this);
		$select.closest('.js-input-wrapper').removeClass('is-top');
		if ($select.val() != '') {
			$select.closest('.js-input-wrapper').find('.js-input-label').addClass('is-up');
		} else {
			$select.closest('.js-input-wrapper').find('.js-input-label').removeClass('is-up');
		}
	});
	$('.js-input').each(function () {
		var $input = $(this);
		if ($input.val() != '') {
			$input.closest('.js-input-wrapper').find('.js-input-label').addClass('is-up');
		} else {
			$input.closest('.js-input-wrapper').find('.js-input-label').removeClass('is-up');
		}
	});
	$('.js-input').on("focus", function () {
		$(this).closest('.js-input-wrapper').find('.js-input-label').addClass('is-up');
	});
	$('.js-input').on("blur change", function () {
		var $input = $(this);
		if ($input.val() != '') {
			$input.closest('.js-input-wrapper').find('.js-input-label').addClass('is-up');
		} else {
			$input.closest('.js-input-wrapper').find('.js-input-label').removeClass('is-up');
		}
	});
	$('.js-input-label').on("click", function () {
		var $this = $(this);
		$this.addClass('is-up');
		$this.closest('.js-input-wrapper').find('.js-input').focus();
	});
	var $header = $('.js-header');
	function fixedHeader() {
		if ($(window).scrollTop() > 70) {
			$header.addClass("is-up");
		}
		else {
			$header.removeClass("is-up");
		}
	}
	fixedHeader();
	$(window).scroll(function () {
		fixedHeader();
	});
	$(".js-menu-open").on("click", function () {
		$('.js-menu-bg').addClass("is-open");
		$('.js-menu').addClass("is-open");
		$('html').addClass("is-fixed");
	});
	$(".js-menu-close").on("click", function () {
		$('.js-menu').removeClass("is-open");
		$('.js-menu-bg').removeClass("is-open");
		$('html').removeClass("is-fixed");
	});
	$(".js-menu-bg").on("click", function () {
		$('.js-menu').removeClass("is-open");
		$(this).removeClass("is-open");
		$('html').removeClass("is-fixed");
	});

	if (window.matchMedia('(max-width: 1180px)').matches) {
		$('.js-submenu-link').on("click", function () {
			var $this = $(this);
			$this.toggleClass('is-active');
			$this.next('.js-submenu').slideToggle();
		});
	}
	if ($.fn.slick != undefined) {
		$('.js-actions-slider').slick({
			arrows: true,
			infinite: true,
			draggable: true,
			dots: false,
			slidesToShow: 4,
			slidesToScroll: 1,
			autoplay: false,
			swipeToSlide: true,
			swipe: true,
			speed: 700,
			nextArrow: '<div class="slider__arrow slider__arrow_next"><svg><use xlink:href="#icon-slider-arrow"></use></svg></div>',
			prevArrow: '<div class="slider__arrow slider__arrow_prev"><svg><use xlink:href="#icon-slider-arrow"></use></svg></div>',
			responsive: [
				{
					breakpoint: 1441,
					settings: {
						slidesToShow: 3
					}
				},
				{
					breakpoint: 769,
					settings: {
						slidesToShow: 2
					}
				},
				{
					breakpoint: 481,
					settings: {
						slidesToShow: 1
					}
				}
			]
		});
		$('.js-photo-slider').slick({
			arrows: true,
			infinite: true,
			draggable: true,
			dots: false,
			slidesToShow: 6,
			slidesToScroll: 1,
			autoplay: false,
			swipeToSlide: true,
			swipe: true,
			speed: 700,
			nextArrow: '<div class="slider__arrow slider__arrow_small slider__arrow_next"><svg><use xlink:href="#icon-slider-arrow"></use></svg></div>',
			prevArrow: '<div class="slider__arrow slider__arrow_small slider__arrow_prev"><svg><use xlink:href="#icon-slider-arrow"></use></svg></div>',
			responsive: [
				{
					breakpoint: 1441,
					settings: {
						slidesToShow: 4
					}
				},
				{
					breakpoint: 769,
					settings: {
						slidesToShow: 3
					}
				},
				{
					breakpoint: 481,
					settings: {
						slidesToShow: 2
					}
				}
			]
		});
		$('.js-project-slider').slick({
			arrows: true,
			infinite: true,
			draggable: true,
			dots: false,
			slidesToShow: 1,
			slidesToScroll: 1,
			autoplay: false,
			swipeToSlide: true,
			swipe: true,
			speed: 700,
			nextArrow: '<div class="slider__arrow slider__arrow_small slider__arrow_next"><svg><use xlink:href="#icon-slider-arrow"></use></svg></div>',
			prevArrow: '<div class="slider__arrow slider__arrow_small slider__arrow_prev"><svg><use xlink:href="#icon-slider-arrow"></use></svg></div>',
		});
	};
	$('.js-project-preview').on('click', function () {
		var $this = $(this);
		var slide = $this.attr('data-slide');
		$('.js-project-slider').slick('slickGoTo', slide);
	});
	$('.js-tabs-link').on('click', function () {
		var $this = $(this);
		var $parent = $this.closest('.js-tabs');
		var needBlock = $this.attr('data-href');
		$parent.find('.js-tabs-link').removeClass('is-active');
		$parent.find('.js-tabs-block').hide();
		$this.addClass('is-active');
		$parent.find('.js-tabs-block[data-block="' + needBlock + '"]').fadeIn();
		AOS.refresh();
	});
	$('.js-dropdown-button').on("click", function () {
		var $this = $(this);
		if ($this.hasClass('is-active')) {
			$this.removeClass('is-active');
			$this.closest('.js-dropdown').find('.js-dropdown-block').slideUp();
		} else {
			$('.js-dropdown-button').removeClass('is-active');
			$('.js-dropdown-block').slideUp();
			$this.addClass('is-active');
			$this.closest('.js-dropdown').find('.js-dropdown-block').slideDown();
		}
	});
	$(document).on('click', '.js-list-load', function () {
		var $this = $(this);
		var target = $this.attr('data-target');
		var $list = $this.closest('.js-list-wrapper').find('.js-list');
		$.ajax({
			url: target,
			type: "GET",
			success: function (data) {
				if ($(data).length != 0) {
					($(data)).appendTo($list).hide().fadeIn('slow');
				}
			}
		});
	});
	$('.js-popup-link').on('click', function (e) {
		e.preventDefault();
		var $this = $(this);
		var popup = $this.attr('data-link');
		$('.js-popup[data-popup="' + popup + '"]').fadeIn();
		$('html').addClass("is-fixed");
	});
	$('.js-close-popup').on('click', function () {
		$('.js-popup').fadeOut();
		$('html').removeClass("is-fixed");
	});
	$('.js-popup-bg').on('click', function () {
		$('.js-popup').fadeOut();
		$('.js-popup-map').fadeOut();
		$('html').removeClass("is-fixed");
	});
	$('.js-close-map').on('click', function () {
		$('.js-popup-map').fadeOut();
		$('html').removeClass("is-fixed");
	});
	AOS.init({
		once: true,
		offset: 200,
		duration: 1000,
	});
	jQuery(function ($) {
		'use strict';
		(function () {
			var $frame = $('.js-calendar-slider');
			var $slides = $frame.children('.js-calendar-wrapper').eq(0);

			$frame.sly({
				horizontal: 1,
				itemNav: 'basic',
				smart: 1,
				activateOn: 'click',
				mouseDragging: 1,
				touchDragging: 1,
				releaseSwing: 1,
				startAt: 3,
				scrollBy: 1,
				activatePageOn: 'click',
				speed: 300,
				elasticBounds: 1,
				easing: 'easeOutExpo',
				dragHandle: 1,
				dynamicHandle: 1,
				clickBar: 1,
				prevPage: $('.js-calendar-prev'),
				nextPage: $('.js-calendar-next')
			});
		}());
	});
	$('.js-calendar-courses').on('change', function () {
		var param = $(this).val();
		if (param === 'all') {
			$('.js-calendar-event').removeClass('is-hidden');
		} else {
			$('.js-calendar-event').addClass('is-hidden');
			$('.js-calendar-event[data-courses="' + param + '"]').removeClass('is-hidden');
		}
	});
	$('.js-calendar-month').on('change', function () {
		var needMonth = $(this).val();
		$('.js-calendar-slider').sly('toStart', $('.js-calendar-start[data-month="' + needMonth + '"]'));
	});

	$('.js-regions').get()[0].getOfficeState = function () {
		checks = $('.js-office-type');
		res = new Array();
		checks.each(function () {
			if ($(this).is(':checked'))
				res.push( $(this).attr('data-value') );
		});
		return res;
	}

	$('.js-regions').get()[0].assignOffice = function () {
		var states = this.getOfficeState();
		currentValue = $(this).val();
		firstOptionValue = $( $(this).children('option')[0] ).val;
		$(this).children('option').each(function () {
			if (!$(this).is('[data-office-type]')) return;
			offices = $(this).attr('data-office-type').split(',');
			// Ищем хоть одно совпадение массивов

			offices = offices.filter( (el, key) => states.indexOf( el ) > -1 );
			if (offices.length)
				$(this).removeAttr('disabled');
			else $(this).attr('disabled', 'disabled');

			if ( (currentValue == $(this).val()) && $(this).is(':disabled') )
				$('.js-regions').val(0).change();
		});
	}

	$('.js-office-type').on('change', function () {
		$('.js-regions').get()[0].assignOffice();

	});

	$('.js-regions').get()[0].assignOffice();
});