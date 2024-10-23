@component('mail::message')
    You received a {{ $value }}$ gift card from {{ $name }}. Here is your gift card code
    <strong>{{ $code }}</strong>. Enter it when you check out the books in order to use it.
    <br> A message from your friend: <br>
    <strong>{{ $message }}</strong>
    <br>
    Thanks for using our service,<br>
    BookStore
@endcomponent
