$(document).ready(function(){

    $(document).on('click', '.load_more', function(){
        console.log(jsFilterCase);
        var targetContainer = $('.news-list'),          //  Контейнер, в котором хранятся элементы
            url =  $('.load_more').attr('data-url');    //  URL, из которого будем брать элементы

        if (url !== undefined) {
            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'html',
                data: jsFilterCase.filter,
                success: function(data){

                    //  Удаляем старую навигацию
                    $('.load_more').remove();
                    //  Ищем навигацию

                    //targetContainer.append(elements);   //  Добавляем посты в конец контейнера
                    targetContainer.append(data); //  добавляем навигацию следом

                }
            })
        }

    });

});