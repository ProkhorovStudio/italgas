$( document ).ready(function() {
    //---------------------------------------------------------- BURGER MENU START
    $( ".top-fixed-menu__cross" ).hide();
    $( ".top-fixed-menu" ).hide();

    $( ".top-fixed-menu__hamburger" ).click(function() {
        $( ".top-fixed-menu" ).slideToggle( "fast", function() {
            $( ".top-fixed-menu__cross" ).show();
        });
    });
    $( ".top-fixed-menu__cross" ).click(function() {
        $( ".top-fixed-menu" ).slideToggle( "fast", function() {
            $( ".top-fixed-menu__cross" ).hide();
        });
    });
    //---------------------------------------------------------- BURGER MENU END
});