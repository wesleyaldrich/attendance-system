<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>BLI Attendance System</title>

    <link rel="stylesheet" href="css/index.css">

    {{-- BOOTSTRAP v5.3 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</head>

<body>
    <div class="app-content-container quicksand px-1 py-2">
        @session('success')
            <p id="flash-success" class="fixed-top alert alert-success">{{ session('success') }}</p>
        @endsession
        @session('error')
            <p id="flash-error" class="fixed-top alert alert-danger">{{ session('error') }}</p>
        @endsession
        <header class="d-flex flex-column justify-content-center p-2">
            <h4>{{ now('Asia/Jakarta')->format('l, j F Y') }}</h4>
        </header>
        <div class="content d-flex flex-row py-2">
            <div class="left d-flex flex-column">
                <div class="form-group px-3 py-2">
                    <form id="attendance-form" method="POST" action="{{ route('attendance.submit') }}">
                        @csrf
                        <label for="student_id">ID Number</label>
                        <input type="text" name="student_id" id="student_id" class="form-control" autofocus>
                        <p>*Press Enter to Submit</p>
                    </form>
                    <script>
                        document.getElementById('student_id').addEventListener('keydown', function(e) {
                            if (e.key === 'Enter') {
                                e.preventDefault();
                                document.getElementById('attendance-form').submit();
                            }
                        });
                    </script>
                </div>
                <div class="list d-flex flex-column p-2">
                    @foreach (collect($entries)->reverse() as $e)
                        <x-attendance-card :entry="$e" />
                    @endforeach
                </div>
            </div>
            <div class="middle d-flex flex-column">
                <div class="pfp-container py-4 d-flex flex-column align-items-center">
                    <img src="{{ asset('pfp.png') }}" alt="profile picture">
                </div>
                <div class="detail-container d-flex flex-column align-items-center justify-content-center">
                    @php
                        $last = end($entries);
                    @endphp

                    @if ($last)
                        <h4>{{ $last['name'] }}</h4>
                        <h4>{{ $last['class'] }}</h4>
                        <h4>{{ \Carbon\Carbon::parse($last['clock_time'])->format('H:i') }}</h4>
                    @endif
                </div>
            </div>
            <div class="right d-flex flex-column py-2">
                <h5>Attendance Report</h5>
                <div class="reports d-flex flex-column px-2">
                    <div class="ontime">
                        <h4>567</h4>
                        <h4>On Time</h4>
                    </div>
                    <div class="late">
                        <h4>0</h4>
                        <h4>Late</h4>
                    </div>
                    <div class="absent">
                        <h4>0</h4>
                        <h4>Absent</h4>
                    </div>
                    <div class="total">
                        <h4>567</h4>
                        <h4>Total</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer class="pb-3">
        <div class="footer-container d-flex flex-row align-items-center justify-content-evenly">
            <h4 class="brand">Team Cloud</h4>
            <h4>|</h4>
            <h4>Daniel Budiono (PPBP 8)</h4>
            <h4>Leonardo Alexander Wijaya (PPTI 21)</h4>
            <h4>Wesley Aldrich (PPTI 17)</h4>
        </div>
    </footer>
</body>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const flashes = document.querySelectorAll("#flash-success, #flash-error");

        flashes.forEach(flash => {
            setTimeout(() => {
                flash.style.transition = "opacity 0.5s ease, transform 0.5s ease";
                flash.style.opacity = "0";
                flash.style.transform = "translateY(-20px)";
                setTimeout(() => flash.remove(), 500);
            }, 3000);
        });
    });
</script>

</html>
