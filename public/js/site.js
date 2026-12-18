function loadModal(url, title) {
    $('#modal').find('.modal-body').html('');
    $('#modal').find('.modal-title').html(title);
    $('#modal').find('.modal-body').load(url, function( response, status, xhr ) {
        if ( status == "error" ) {
            var msg = "Error: ";
            $( "#modal" ).find('.modal-body').html( msg + xhr.status + " " + xhr.statusText );
        }
        else {
            wrapResponsiveTables(document.getElementById('modal'));
            $('#modal [data-toggle=tooltip]').tooltip({html: true});
            $('#modal [data-toggle=toggle]').bootstrapToggle();
            $('#modal .cp').colorpicker({
                'autoInputFallback': false,
                'autoHexInputFallback': false,
                'format': 'auto',
                'useAlpha': true,
                extensions: [{
                    name: 'blurValid'
                }]
            });
        }
    });
    $('#modal').modal('show');
}
/**
 * Wraps each .table in a .table-responsive box so wide tables scroll sideways on phones
 * instead of being cut off by the content area. Tables inside a form, or that hold form fields,
 * are left alone: their rows often get added later (recipe ingredients, loot rewards) and the
 * scroll box would clip the dropdowns in them.
 */
function wrapResponsiveTables(root) {
    $(root || document).find('table.table').each(function () {
        var $table = $(this);
        if ($table.closest('.table-responsive, form').length || $table.find('input, select, textarea').length) {
            return;
        }
        $table.wrap('<div class="table-responsive"></div>');
    });
}

$(function () {
    wrapResponsiveTables(document);
});
