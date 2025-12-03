@if(session('success'))
    <script>
        alert("{{ session('success') }}");
        window.location.href = "{{ url('/target-page') }}"; // redirect URL
    </script>
@endif
@if(session('error'))
    <script>
        alert("{{ session('error') }}");
    </script>
@endif  