jQuery(function()
{
    let $mainnav = $('#mainnav');

    $('#nav-toggle').on('click', function()
    {
        $mainnav.toggleClass('max');
    });

    $('input[data-hide]').each(function()
    {
        $($(this).attr('data-hide')).addClass('hidden');
    });
    $('input[data-show]:checked').each(function()
    {
        $($(this).attr('data-show')).removeClass('hidden');
    });
    $('input[data-show]').on('change', function()
    {
        let e = $(this);
        let is = e.is(':checked');
        
        $(e.attr('data-hide')).addClass('hidden');
        if(is) 
            $(e.attr('data-show')).removeClass('hidden');
    });
});