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
        <header class="d-flex flex-column justify-content-center p-2">
            {{-- TODO: REPLACE WITH ACTUAL DATE --}}
            <h4>MONDAY, 8 SEPTEMBER 2025</h4>
        </header>
        <div class="content d-flex flex-row py-2">
            <div class="left d-flex flex-column">
                <div class="form-group px-3 py-2">
                    <label for="user_id">ID Number</label>
                    <input type="text" name="user_id" id="user_id" class="form-control" autofocus>
                    <p>*Press Enter to Submit</p>
                </div>
                <div class="list d-flex flex-column p-2">
                    <div class="attendance-card">
                        <div class="attendance-content d-flex flex-row">
                            <div class="img-container p-1">
                                <img src="{{ asset('pfp.png') }}" alt="profile picture">
                            </div>
                            <div class="user-details d-flex flex-column">
                                <h4 class="name">Wesley Aldrich</h4>
                                <h4 class="class-code">17 A</h4>
                                <h4 class="type">GO HOME</h4>
                            </div>
                            <div class="right p-1">
                                <div class="timestamp">
                                    <h4 class="hour">17</h4>
                                    <h4 class="minute">03</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="attendance-card">
                        <div class="attendance-content d-flex flex-row">
                            <div class="img-container p-1">
                                <img src="{{ asset('pfp.png') }}" alt="profile picture">
                            </div>
                            <div class="user-details d-flex flex-column">
                                <h4 class="name">Wesley Aldrich</h4>
                                <h4 class="class-code">17 A</h4>
                                <h4 class="type">GO HOME</h4>
                            </div>
                            <div class="right p-1">
                                <div class="timestamp">
                                    <h4 class="hour">17</h4>
                                    <h4 class="minute">03</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="middle d-flex flex-column">
                <div class="pfp-container py-4 d-flex flex-column align-items-center">
                    <img src="{{ asset('pfp.png') }}" alt="profile picture">
                </div>
                <div class="detail-container d-flex flex-column align-items-center justify-content-center">
                    <h4>Wesley Aldrich</h4>
                    <h4>17 A</h4>
                    <h4>17:03</h4>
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
<style>

</style>

</html>
