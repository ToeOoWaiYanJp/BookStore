// tooltips start

const tooltipTriggerList = document.querySelectorAll(
  '[data-bs-toggle="tooltip"]'
);
const tooltipList = [...tooltipTriggerList].map(
  (tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl)
);


// tooltips end

$(document).ready(function () {

  $(document).on('click', "#addWishList", function () {
    let book_id = $(this).attr('book_id');
    $.ajax({
      type: 'GET',
      url: '/wishlist/toggle/' + book_id,
      data: {
        book: book_id
      },
      success: function (resp) {
        Toast.fire({
          icon: 'success',
          title: `Book ${resp} wish list successfully!`
        })
      },
      error: function (e) {
        console.log(e);
      }
    })
  })

  $(document).on('click', '#removeWishList', function () {
    let book_id = $(this).attr('book_id');
    Swal.fire({
      title: 'Are you sure?',
      text: 'You will not be able to recover this post!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!',
      cancelButtonText: 'No, cancel!',
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          type: 'GET',
          url: '/wishlist/remove/' + book_id,
          data: {
            book: book_id
          },
          success: function (resp) {
            $(".row_" + resp).addClass('d-none');
            Toast.fire({
              icon: 'success',
              title: "Book removed from wish list successfully!"
            })
          },
          error: function (e) {
            console.log(e);
          }
        })
      }
    });
  })

  function removeSelected(id) {
    $(id).removeClass('bg-primary');
    $(id).removeClass('bg-opacity-25');
    $(id).removeClass('border-secondary');
    $(id).addClass('border-dark-subtle');
    $(id).addClass('bg-dark-subtle');
    $(id).addClass('opacity-75');
  }

  function Selected(id) {
    $(id).removeClass('border-dark-subtle');
    $(id).removeClass('bg-dark-subtle');
    $(id).removeClass('opacity-75');
    $(id).addClass('bg-primary');
    $(id).addClass('bg-opacity-25');
    $(id).addClass('border-secondary');
  }

  $("#selectFormat1").on("click", function () {
    $('#format').val('1e_1h');
    Selected("#selectFormat1")
    removeSelected("#selectFormat2");
    removeSelected("#selectFormat3");
  });

  $("#selectFormat2").on("click", function () {
    $("#format").val('1e');
    removeSelected("#selectFormat1")
    Selected("#selectFormat2");
    removeSelected("#selectFormat3");
  });

  $("#selectFormat3").on("click", function () {
    $("#format").val('1h');
    removeSelected("#selectFormat1")
    removeSelected("#selectFormat2");
    Selected("#selectFormat3");
  });

  $(document).on('click', '#addCart1', function () {
    let book_id = $(this).attr('book_id');
    var selectedValue = $('input[name="formatBook"]').val();
    $.ajax({
      type: 'GET',
      url: '/cart/book/' + book_id,
      data: {
        format: selectedValue
      },
      success: function (resp) {
        if (resp['status']) {
          Toast.fire({
            icon: 'success',
            title: "Book added to cart successfully!"
          })
        }
        if (resp['increment']) {
          let itemCount = parseInt($("#cartItemCount").text());
          $("#cartItemCount").text(itemCount + 1);
        }
        if(!resp['status']) {
          Toast.fire({
            icon: 'error',
            title: resp['message']
          })
        }
      },
      error: function (e) {
        Toast.fire({
          icon: 'error',
          title: "Book cannot be added to cart!"
        })
      }
    })
  });

  $(document).on('click', '#addCart', function () {
    let book_id = $('#book_id').val();
    var selectedValue = $('input[name="format"]:checked').val();
    $.ajax({
      type: 'GET',
      url: '/cart/book/' + book_id,
      data: {
        format: selectedValue
      },
      success: function (resp) {
        if (resp['status']) {
          $("#closeChooseModal").click();
          Toast.fire({
            icon: 'success',
            title: "Book added to cart successfully!"
          })
        }
        if (resp['increment']) {
          let itemCount = parseInt($("#cartItemCount").text());
          $("#cartItemCount").text(itemCount + 1);
        }
        if(!resp['status']) {
          $("#closeChooseModal").click();
          Toast.fire({
            icon: 'error',
            title: resp['message']
          })
        }
      },
      error: function (e) {
        Toast.fire({
          icon: 'error',
          title: "Book cannot be added to cart!"
        })
      }
    })
  });

  $(document).on('click', '#setBookID', function () {
    let book_id = $(this).attr('book_id');
    $("#book_id").val(book_id);
  });
})