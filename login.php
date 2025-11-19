<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Login</title>

<link rel="stylesheet" href="config/vendor/bootstrap/css/bootstrap.min.css">

<style>
    body {
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #eef4fb; /* light pastel blue background */
        font-family: "Segoe UI", sans-serif;
    }

    .card {
        width: 380px;
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .card-header {
        background: #ffffff;
        border-bottom: none;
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
        border-radius: 8px;
        padding: 12px;
        border: none;
        font-size: 16px;
        transition: 0.3s;
    }

    .button1:hover {
        background-color: #163b60;
        color: white;
    }

    a {
        color: #1b4b7a;
    }
</style>

</head>

<body>

<div class="card p-3">
    <div class="card-header text-center">
        <h5>UA Face Recognition Attendance<br>Login</h5>
    </div>

    <div class="card-body">
        <form method="post" name="login_sform">
            <div class="form-group">
                <input class="form-control" id="username" alt="username" type="text" placeholder="Username" autocomplete="off">
            </div>

            <div class="form-group mt-3">
                <input class="form-control" id="password" type="password" alt="password" placeholder="Password" autocomplete="off">
            </div>

            <div class="form-group mt-2">
                <label class="custom-control custom-checkbox">
                    <input class="custom-control-input" type="checkbox" onclick="myFunction()">
                    <span class="custom-control-label">Show Password</span>
                </label>
            </div>

            <div id="alert-msg"></div>

            <button class="btn btn-lg btn-block button1 mt-3" id="btn-student">Sign in</button>

            <div class="text-center mt-3">
                <p>Don't have an account?  
                    <a href="register.php">Create one</a>
                </p>
            </div>
        </form>
    </div>
</div>

<script src="config/js/jquery.min.js"></script>

<script>
jQuery(function(){
    $('form[name="login_sform"]').on('submit', function(e){
        e.preventDefault();

        var u_username = $('#username').val();
        var p_password = $('#password').val();

        if (u_username === '' || p_password === ''){
            $('#alert-msg').html('<div class="alert alert-danger mt-2">Please enter username & password</div>');
        } else {
            $.ajax({
                type: 'POST',
                url: 'config/login_auth.php',
                data: { username: u_username, password: p_password },
                beforeSend: function(){ $('#alert-msg').html(''); }
            })
            .done(function(t){
                if (t == 0){
                    $('#alert-msg').html('<div class="alert alert-danger mt-2">Incorrect username or password!</div>');
                } else {
                    $("#btn-student").html('Signing in...');
                    setTimeout(function() {
                        if (t === 'admin') {
                            window.location.href = "admin_dashboard.php";
                        } else {
                            window.location.href = "dashboard.php";
                        }
                    }, 800);
                }
            });
        }
    });
});

function myFunction() {
    var x = document.getElementById("password");
    x.type = (x.type === "password") ? "text" : "password";
}
</script>

</body>
</html>
