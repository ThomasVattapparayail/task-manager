<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Task Management</title>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-5"></div>
            <div class="col-md-5">
                <br>
                <br>
                <form id="projectForm">
                    @csrf
                    <input type="text" class="form-input" name="project"  placeholder="Enter Your Project">
                    <button type="button" class="btn btn-success" onclick="submitProject(event)">Submit</button>
                </form>

                @if($projects)
                 <select name="projects" onchange="chooseProject()" id="project_id">
                    <option selected disabled>Choose Any Project</option>
                    @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                    @endforeach
                 </select>
                 @endif
                <br>
                <br>

                <form id="taskForm" style="display:none;">
                    @csrf
                    <input type="hidden" name="pro_id" id="pro_id">
                    <input type="text" class="form-input" name="task" id="task" placeholder="Enter Your taskt">
                    <button type="button" class="btn btn-success" onclick="taskSubmit(event)">Submit</button>
                </form>
                 <table id="taskTable" class="table" >
                    <thead>
                        <th>Name</th>
                        <th>Priority</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </thead>
                    <tbody id="sortable" >
                        
                    </tbody>
                 </table>
            </div>
        </div>

        <!-- Button trigger modal -->
            

            <!-- Modal -->
            <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        @csrf
                        @method('put')
                        <input type="hidden" id="taskId"  name="id">
                        <input type="text" id="taskName" name="task">
                   </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="editSubmit(event)">Save changes</button>
                </div>
                </div>
            </div>
            </div>

    </div>
    <script src="https://code.jquery.com/jquery-4.0.0.min.js" integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao=" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/ui/1.14.2/jquery-ui.min.js" integrity="sha256-mblSWfbYzaq/f+4akyMhE6XELCou4jbkgPv+JQPER2M=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script> 
    <script>

     var project_id;
     $('#sortable').sortable({
        update:function(){ 
         let order=[];
         let pro=0;
         $('#sortable tr').each(function(index){
             pro=$(this).data('projectid');
             order.push({
                id:$(this).data('id'),
                position:index+1
             });
             console.log(pro);
             $.ajax({
                url:"{{ route('task-reorder') }}",
                type:"post",
                data:{
                    order:order,
                    _token:"{{ csrf_token() }}"
                },
                success:function(res){
                     taskList(pro);
                }
             });
         });
        }
     });

      taskList();

     function submitProject(e){
        e.preventDefault;
       
        var ProjectData=$('#projectForm').serialize();
        $.ajax({
             url:"{{ route('project-store') }}",
             type:"post",
             data:ProjectData,
             success:function(res){
               location.reload();
             }
        });
     }

     function chooseProject()
     {
        var project_id=$('#project_id').val();
        $('#pro_id').val(project_id);
        $('#taskForm').show();
        taskList(project_id);
        
     }

      function taskSubmit(e){
        e.preventDefault;
        var pro_id=$('#pro_id').val();
        var taskData=$('#taskForm').serialize();
        $.ajax({
             url:"{{ route('task-store') }}",
             type:"post",
             data:taskData,
             success:function(res){
               taskList(pro_id);
               $('#task').val(" ");
             }
        });
     }



     function taskList(id)
     {
       
        $.ajax({
            url:"/task-list/"+id ,
            type:'GET',
            success:function(res){
                var data=res.data;
                var html="";
                if(data)
                {
                    $.each(data,function(i,v){
                      html+=  `<tr data-id="${v.id}" data-projectId="${v.project_id}">
                              <td>${v.name}</td>
                              <td>#${v.position}</td>
                              <td>${v.created_at}</td>
                              <td><button type='button' class="btn btn-primary" onclick="edit(${v.id},'${v.name}')" >
                                    Edit
                                    </button>
                                        <button type='button' class="btn btn-danger" onclick="deleteTask(${v.id})" >
                                    Delete
                                    </button>
                              </td>
                        </tr>`

                    });
                    $('#sortable').empty();
                    $('#sortable').append(html);
                }
            }
        });
     }

     function edit(id,name)
     {
       $('#taskId').val(id);
       $('#taskName').val(name);
       $('#editModal').modal('show');
     }


     function editSubmit(e){
        e.preventDefault;
       var pro_id=$('#pro_id').val();
        var taskData=$('#editForm').serialize();
        $.ajax({
             url:"{{ route('task-update') }}",
             type:"post",
             data:taskData,
             success:function(res){
               taskList(pro_id);
               $('#editModal').modal('hide');
             }
        });
     }

     function deleteTask(id)
     {
        var pro_id=$('#pro_id').val();
        $.ajax({
             url:"{{ route('task-delete') }}",
             type:"post",
             data:{
                id:id,
                _token:"{{ csrf_token() }}"
             },
             success:function(res){
               taskList(pro_id);
               
             }
        });
     }


    </script> 
</body>
</html>