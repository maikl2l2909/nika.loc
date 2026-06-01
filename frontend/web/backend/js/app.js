$(function() {
    let resStatus = $('select[name="status"]');

    console.log('hi');

    function updateReservationStatus(id, value) {
        $.ajax({
            url: '/product/update-status-change',
            type: 'post',
            data: {
                id: id,
                value: value
            },
        })
    }

    resStatus.on('change', function () {
        let id = $(this).data('id');
        let value = $(this).val();

        updateReservationStatus(id, value);
    });


});