<!-- Bootstrap -->
<script src="{{ asset('node_modules/bootstrap/dist/js/bootstrap.bundle.js') }}"></script>

<!--  -->
<script src="{{ asset('Package/index.js') }}"></script>

<!-- J Query -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- Data Table -->
<script src="https://cdn.datatables.net/2.0.0/js/dataTables.js"></script>

<script>
    $(function() {
        $.ajaxSetup({
            headers: {
                'CSRFToken': $('meta[name="csrf-token"]').attr('content')
            }
        });
    });
</script>
