// tooltips start

const tooltipTriggerList = document.querySelectorAll(
  '[data-bs-toggle="tooltip"]'
);
const tooltipList = [...tooltipTriggerList].map(
  (tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl)
);


// tooltips end


$(document).ready(function () {

  $(document).on('click', "#addCart", function () {
    let book_id = $(this).attr('book_id');
    $.ajax({
      type: 'GET',
      url: 'http://localhost:8000/wishlist/toggle/' + book_id,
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
          url: 'http://localhost:8000/wishlist/remove/'+book_id,
          data: {
            book: book_id
          },
          success: function(resp) {
            $(".row_"+resp).addClass('d-none');
            Toast.fire({
              icon: 'success',
              title: "Book removed from wish list successfully!"
            })
          },
          error: function(e) {
            console.log(e);
          }
        })
      }
  });
})

})