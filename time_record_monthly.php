<?php include('config/header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monthly Attendance Report Generator</title>
<script src="jquery/jquery-3.6.0.min.js"></script>
<style>
.centered-border {
    border: 2px solid #333;
    width: 50%;
    margin: 50px auto 0;
    padding: 20px;
}
</style>
</head>
<body>

<form id="reportForm">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 centered-border">
            <h3>Monthly Attendance Report Generator</h3>
            <label for="yyyy_mm">Month (YYYY-MM):</label>
            <input type="text" id="yyyy_mm" name="yyyy_mm" placeholder="YYYY-MM" pattern="\d{4}-\d{2}" title="Enter date as YYYY-MM (e.g., 2025-11)">
            <br><br>
            <input type="submit" value="Generate Report">
        </div>
    </div>
</div>  
</form>

<div id="response"></div>

<script>
$(document).ready(function() {
    $('#reportForm').submit(function(e) {
        e.preventDefault();
        var yyyy_mm = $('#yyyy_mm').val();

        $.ajax({
            url: 'report_monthly.php',
            type: 'GET',
            data: { yyyy_mm: yyyy_mm },
            success: function(response) {
                $('#response').html(response);
                $('#reportForm').hide();
                $('#response').append('<button id="printButton">Print</button>');
            },
            error: function(xhr, status, error) {
                console.error('Error generating report:', error);
                $('#response').html('Error generating report. Please try again.');
            }
        });
    });

    $('#response').on('click', '#printButton', function() {
        $('#printButton').hide();
        window.print();
    });
});
</script>
</body>
</html>
