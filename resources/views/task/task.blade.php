<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet">
    
    

    
</head>
<body>

<div class="container">
    <div class="card mt-5">
        <h5 class="card-header p-3">Laravel Ajax Crud Tasks</h5>
        <div class="card-body">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                <i class="fa-solid fa-plus"></i> Create Task
            </button>

            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Title</th>
                    <th scope="col">Description</th>
                    <th scope="col" width='250px'>Action</th>
                    </tr>
                </thead>
                <tbody id="taskTableList">

                </tbody>
                </table>

        </div>
    </div>
</div>

<div class="modal fade" id="createTaskModal" tabindex="-1" aria-labelledby="createTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createTaskModalLabel">Add Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="createTaskForm">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="saveTaskBtn" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editTaskModal" tabindex="-1" aria-labelledby="editTaskModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editTaskModalLabel">Edit Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editTaskForm">
                    <input type="hidden" id="task-id-edit"> 
                    <div class="mb-3">
                        <label for="title-edit" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title-edit">
                    </div>
                    <div class="mb-3">
                        <label for="description-edit" class="form-label">Description</label>
                        <textarea class="form-control" id="description-edit" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="editTaskBtn" class="btn btn-primary">Update</button>
            </div>
        </div>
    </div>
</div>

</body>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function(){

        fecthTasks();
        function fecthTasks(){
            $.ajax({
                type: 'GET',
                url: '/tasks',
                dataType: 'json',
                success: function(response){
                    let row = '';

                    order = response.tasks.sort((a, b) => a.id - b.id);

                    $.each(order, function(key, task){
                        row += `<tr>
                            <td>${task.id}</td>
                            <td>${task.title}</td>
                            <td>${task.description}</td>
                            <td>
                                <button data-id="${task.id}" class="btn btn-info btn-sm edit-task"><i class="fa-solid fa-pen"></i> Edit</button>
                                <button data-id="${task.id}" class="btn btn-danger btn-sm delete-task"><i class="fa-solid fa-trash"></i> Delete</button>
                            </td>
                        </tr>`;
                    });
                    $('#taskTableList').html(row);
                },
                error: function(error){
                    console.log(error);
                }
            });

        }

        $("body").on("click", ".edit-task", function(){
            let taskId = $(this).attr("data-id");
            $.ajax({
                type: 'GET',
                url: '/tasks/' + taskId,
                dataType: 'json',
                success: function(response){
                    console.log(response);
                    $('#title-edit').val(response.task.title);
                    $('#description-edit').val(response.task.description);
                    $('#task-id-edit').val(response.task.id);
                    $('#editTaskModal').modal('show');

                },
                error: function(error){
                    console.log(error);
                }
            });
        });

        $("body").on("click", ".delete-task", function(){
            let taskId = $(this).attr("data-id");
            if(confirm("Are you sure you want to delete this task?")){
                $.ajax({
                    type: 'DELETE',
                    url: '/tasks/' + taskId,
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    dataType: 'json',
                    success: function(response){
                        fecthTasks();
                    },
                    error: function(error){
                        console.log(error);
                    }
                });
            }
        });

        $('#editTaskBtn').click(function(){

            let formData = {
                title: $('#title-edit').val(),
                description: $('#description-edit').val(),
                _token: $('meta[name="csrf-token"]').attr('content')
            };

            $(".error-message").remove();

            $.ajax({
                url: '/tasks/' + $('#task-id-edit').val(),
                type: 'PUT',
                data: formData,
                dataType: 'json',
                success: function(response){
                    if(response.errors){
                        $.each(response.errors, function(key, value){
                            $("#"+key+"-edit").after('<span class="text-danger error-message">'+value+'</span>');
                        });
                    } else {
                        $('#editTaskModal').modal('hide');
                        fecthTasks();
                        $('#title').val('');
                        $('#description').val('');
                    }
                    
                },
                error: function(xhr){
                    console.log(xhr.responseText);
                }
            });
        });

        $('#saveTaskBtn').click(function(){

            let formData = {
                title: $('#title').val(),
                description: $('#description').val(),
                _token: $('meta[name="csrf-token"]').attr('content')
            };

            $(".error-message").remove();

            $.ajax({
                url: '/tasks',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response){
                    if(response.errors){
                        $.each(response.errors, function(key, value){
                            $("#"+key).after('<span class="text-danger error-message">'+value+'</span>');
                        });
                    } else {
                        $('#createTaskModal').modal('hide');
                        fecthTasks();
                        $('#title').val('');
                        $('#description').val('');
                    }
                    
                },
                error: function(xhr){
                    console.log(xhr.responseText);
                }
            });
        });
    });
</script>

</html>