<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Create Account</title>

<link rel="stylesheet" href="config/vendor/bootstrap/css/bootstrap.min.css">

<style>
body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #eef4fb;
    font-family: "Segoe UI", sans-serif;
}

.card {
    width: 420px;
    border-radius: 12px;
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.card-header h5 {
    color: #1b4b7a;
    font-weight: bold;
}

.form-control {
    border-radius: 8px;
    height: 48px;
}

.button1 {
    background-color: #1b4b7a;
    color: white;
    padding: 12px;
    border-radius: 8px;
    width: 100%;
    border: none;
    font-size: 16px;
}

.button1:hover {
    background-color: #163b60;
}

a {
    color: #1b4b7a;
}
</style>
</head>

<body>

<div class="card p-3">
    <div class="card-header text-center">
        <h5>Create Account</h5>
    </div>

    <div class="card-body">
        <form id="registerForm">

            <div class="form-group">
                <input class="form-control" id="name" name="name" type="text" placeholder="Full Name" required>
            </div>

            <div class="form-group mt-3">
                <input class="form-control" id="username" name="username" type="text" placeholder="Username" required>
            </div>

            <div class="form-group mt-3">
                <input class="form-control" id="password" name="password" type="password" placeholder="Password" required>
            </div>

            <div class="form-group mt-3">
                <select class="form-control" id="user_type" name="user_type" required>
                    <option value="">Select User Type</option>
                    <option value="2">Faculty</option>
                    <option value="3">Staff</option>
                </select>
            </div>

            <div id="alert-msg"></div>

            <button class="button1 mt-3" id="btn-register">Register</button>

            <div class="text-center mt-3">
                <p>Already have an account?  
                    <a href="login.php">Sign in</a>
                </p>
            </div>

        </form>
    </div>
</div>

<script src="config/js/jquery.min.js"></script>

<script>
$('#registerForm').on('submit', function(e){
    e.preventDefault();

    $.ajax({
        type: 'POST',
        url: 'config/register_auth.php',
        data: $(this).serialize(),
        beforeSend: function() {
            $('#alert-msg').html('');
        },
        success: function(response){
            if(response == 1){
                $('#alert-msg').html('<div class="alert alert-success mt-2">Account created successfully!</div>');
                setTimeout(() => { window.location.href = "login.php"; }, 1500);
            } 
            else if(response == 2){
                $('#alert-msg').html('<div class="alert alert-warning mt-2">Username already exists!</div>');
            } 
            else {
                $('#alert-msg').html('<div class="alert alert-danger mt-2">Error creating account!</div>');
            }
        }
    });
});
</script>

</body>
</html>
