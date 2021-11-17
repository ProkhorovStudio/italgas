function sendFormUnivers(name) {

    BX.ajax.runComponentAction('neti:form.univers',
        'sendForm', {
            mode: 'class',
            data: {post: {
                    field: JSON.stringify($('#'+name).serializeArray()),
                }},
        })
        .then(function(response) {
            $.fancybox.close();
        });

}