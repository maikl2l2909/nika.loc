/*
$( document ).ready(function() {
    $('#product-url').on('blur', function () {
        let data = $(this).serialize();
        // let data = $(this);
        $.ajax({
           url: '/product/create',
           type: 'POST',
           data:  {url:  data},
           success: function (res) {
               console.log(res);
           },
           error: function () {
               alert('Error!');
           }
        });
    });
});*/
