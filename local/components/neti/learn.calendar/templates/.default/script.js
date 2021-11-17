function getPopupCourse(courseID) {
    $('.js-popup-data--ajax').html('<p>Загрузка данных о курсе...</p>');
    $.get(location.path, { ajax: 'Y', courseID: courseID}, function (data) {
        $('.js-popup-data--ajax').html(data);
    });
}