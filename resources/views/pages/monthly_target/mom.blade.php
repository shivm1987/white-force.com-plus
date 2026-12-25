<style>
    .mt-10 {
        margin-top: 20px;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>
<div class="p-4">

    <form action="{{ url('save-meeting-tasks') }}" method="post">
        @csrf
        <input type="hidden" name="user" value="{{ $user }}">
        <div class="col-md-12">
            <h5 style="border-bottom: 1px solid #dbdbdb; padding-bottom: 10px; margin-bottom: 10px;">Select Manager</h5>
            <select name="manager" id="parent" class="form-control" required>
                <option value="">Select</option>
                @foreach($allParents as $role => $users)
                    @if(count($users))
                        <optgroup label="{{ $role }}">
                            @foreach($users as $id => $user)
                                <option value="{{ $id }}">{{ $user }}</option>
                            @endforeach
                        </optgroup>
                    @endif
                @endforeach
            </select>
        </div>
        <h5 style="border-bottom: 1px solid #dbdbdb; padding-bottom: 10px; margin-bottom: 10px;mt-2">Add Meeting's Tasks</h5>
        <div id="question-parent">
            <div id="ques-1" class="p-2" style="background: #cccccc31;">
                <button type="button" class="btn-close pull-right" aria-label="Close" onclick='removeQuestion(1)'></button>
                <Label>Task .</Label>
                <p></p>
                <textarea name="tasks[]"  class="form-control" placeholder="Enter Task" cols="10" rows="5" required></textarea>
                <br>
            </div>

        </div>
        <p></p>
        <a href="javascript:void(0);" onclick="addMoreQuestion();" style="color: blue;"> + Add More Tasks</a>
        <p></p>
        <hr>
        <br>
        <button type="submit" class="btn btn-warning pull-right">Save Tasks</button>
    </form>
</div>


<!-- Place the following <script> and <textarea> tags your HTML's <body> -->
<script>


var taskNumber = 2;
function addMoreQuestion(){
    console.log(taskNumber);
    var html = `
    <div id="ques-`+taskNumber+`" class="p-2" style="background: #cccccc31;">
        <button type="button" class="btn-close pull-right" aria-label="Close"
            onclick='removeQuestion(`+taskNumber+`)'></button>
        <Label>Task .</Label>
        <p></p>
        <textarea name="tasks[]" class="form-control" placeholder="Enter task" cols="10" rows="5" required></textarea>
        <p></p>

        <br>
    </div>
    `;
    $('#question-parent').append(html);
    taskNumber++;
    console.log(taskNumber)
}

function removeQuestion(id){
    let check = confirm('Are you sure you want to remove the question and answer?');
   if(check){
       $('#ques-'+id).remove();
   }
}

// $(document).ready(function() {
//     $("#parent").select2({
//         tags: true,
//         tokenSeparators: [','],
//     }).on('select2:open', function () {
//         console.log('Select2 initialized on #parent');
//     });
// });

</script>
