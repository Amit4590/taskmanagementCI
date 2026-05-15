<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
<div class="container">
    <div class="row justify-content-center align-items-center vh-100">
        <div class="col-md-5">
            <div class="card border-0 shadow rounded-4">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold"> Register </h2>
                        <p class="text-muted"> Create your account </p>
                    </div>
                    <div id="alertBox"></div>
                    <form id="registerForm">
                        <div class="mb-3">
                            <label class="form-label"> Full Name </label>
                            <input type="text" name="name" class="form-control form-control-lg" placeholder="Enter Name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"> Email Address </label>
                            <input type="email" name="email" class="form-control form-control-lg" placeholder="Enter Email" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label"> Password </label>
                            <input type="password" name="password" class="form-control form-control-lg" placeholder="Enter Password" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">
                                Register
                            </button>
                        </div>
                    </form>
                    <div class="text-center mt-4">
                        <p class="mb-0"> Already have an account?
                            <a href="<?= base_url('auth/login') ?>" class="text-decoration-none fw-semibold"> Login </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$('#registerForm').submit(function(e){
    e.preventDefault();
    $.ajax({
        url:'<?= base_url("auth/register") ?>',
        type:'POST',
        data:$(this).serialize(),
        dataType:'json',
        beforeSend:function(){
            $('button[type="submit"]').html('Please Wait...').attr('disabled', true);
        },

        success:function(response){
            if(response.status){
                $('#alertBox').html(`
                    <div class="alert alert-success">
                        ${response.message}
                    </div>
                `);

                setTimeout(function(){
                    window.location.href = '<?= base_url("auth/login") ?>';
                },1000);
            } else {
                $('#alertBox').html(`
                    <div class="alert alert-danger">
                        ${response.message}
                    </div>
                `);
            }
        },
        error:function(){
            $('#alertBox').html(`
                <div class="alert alert-danger">
                    Something went wrong
                </div>
            `);
        },
        complete:function(){
            $('button[type="submit"]').html('Register').attr('disabled', false);
        }
    });
});

</script>
</body>
</html>