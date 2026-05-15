<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
</head>

<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold"> Task Dashboard </h2>
            <p class="text-muted mb-0"> Manage your tasks </p>
        </div>
        <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger"> Logout </a>
    </div>

    <div class="card border-0 shadow rounded-4 mb-4">
        <div class="card-body p-4">
            <h4 class="mb-4"> Add New Task </h4>
            <div id="alertBox"></div>
            <form id="taskForm">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label"> Title </label>
                        <input type="text" name="title" class="form-control" placeholder="Enter Title" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label"> Due Date </label>
                        <input type="date" name="due_date" class="form-control">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label"> Description </label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Enter Description"></textarea>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label"> Status </label>
                        <select name="status" class="form-select">
                            <option value="Pending"> Pending </option>
                            <option value="Completed"> Completed </option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"> Add Task </button>
            </form>
        </div>
    </div>
    <div class="card border-0 shadow rounded-4">
        <div class="card-body p-4">
            <table id="taskTable" class="table table-bordered table-hover">
                <thead class="table-dark">
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th width="120">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach($tasks as $task): ?>
                <tr>
                    <td><?= $task->title ?></td>
                    <td><?= $task->description ?></td>
                    <td>
                        <?php if($task->status == 'Completed'): ?>
                            <span class="badge bg-success"> Completed </span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark"> Pending </span>
                        <?php endif; ?>
                    </td>
                    <td><?= $task->due_date ?></td>
                    <td>
                        <button class="btn btn-sm btn-danger deleteBtn" data-id="<?= $task->id ?>"> Delete </button>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$('#taskTable').DataTable({
    responsive:true,
    dom:'Bfrtip',
    buttons:[
        'excel',
    ]
});

$('#taskForm').submit(function(e){
    e.preventDefault();
    $.ajax({
        url:'<?= base_url("tasks/store") ?>',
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
                    location.reload();
                },1000);
            } else {
                $('#alertBox').html(`
                    <div class="alert alert-danger">
                        ${response.message}
                    </div>
                `);
            }
        },
        complete:function(){
            $('button[type="submit"]').html('Add Task').attr('disabled', false);
        }
    });
});

$('.deleteBtn').click(function(){
    if(confirm('Are you sure?')){
        let id = $(this).data('id');
        $.ajax({
            url:'<?= base_url("tasks/delete/") ?>'+id,
            type:'GET',
            dataType:'json',
            success:function(response){
                if(response.status){
                    location.reload();
                } else {
                    alert(response.message);
                }
            }
        });
    }
});

</script>
</body>
</html>