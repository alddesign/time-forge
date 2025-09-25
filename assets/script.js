$(document).ready(function()
{
    let $mainnav = $('#mainnav');
    let $typeRadio = $('form input[name="type"]');

    $('#nav-toggle').on('click', function()
    {
        $mainnav.toggleClass('max');
    });

    $typeRadio.on('change', function()
    {
        let type = $typeRadio.filter(':checked').val();
        $('form .show-type').hide();
        $(`form .type-${type}`).show();
    });

    $('input.toggle').on('change', function()
    {
        let toggles = $(this).attr('data-toggles');
        $(toggles).toggleClass('d-none');

    });
});