// pwntb-theme/assets/js/main.js (minimal)
(function($){
    $(function(){
        // simple counter animation
        $('.count').each(function(){
            var $el = $(this);
            var val = parseInt($el.text(),10) || 0;
            $el.text('0');
            $({countNum:0}).animate({countNum: val}, {
                duration: 1500,
                easing:'swing',
                step: function(){ $el.text(Math.floor(this.countNum)); },
                complete: function(){ $el.text(this.countNum); }
            });
        });
    });
})(jQuery);
