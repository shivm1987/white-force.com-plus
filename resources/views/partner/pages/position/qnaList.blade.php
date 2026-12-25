<style>
    .mt-10 {
        margin-top: 20px;
    }
</style>
<div class="p-4">
    <h5 style="border-bottom: 1px solid #dbdbdb; padding-bottom: 10px; margin-bottom: 10px;">AI-Powered Question & Answer Generator</h5>
    <form action="{{ url('generate-questionAndAnswer') }}" method="post">
        @csrf
        <input type="hidden" name="position" value="{{ $position }}">
        @if(empty($data->questions ))
        <div class="row">
            <div class="col-8">
                <div id="ques-1" class="p-2" >
                    <Label>Select Language</Label>
                    <select name="language" id="" class="form-control">
                        <option value="English">English</option>
                        <option value="Hindi">Hindi</option>
                        <option value="Malyalam">Malyalam</option>
                        <option value="Tamil">Tamil</option>
                        <option value="Telugu">Telugu</option>
                        <option value="Kannada">Kannada</option>
                        <option value="Marathi ">Marathi</option>
                    </select>
                    <input type="hidden" name="position" class="form-control"
                        value="{{ $position }}">
                </div>
            </div>
            <div class="col-4">
                <button type="submit" class="btn btn-warning pull-right" style="margin-top: 28px;">Save Question And
                    Answer</button>
            </div>
        </div>
        @endif
        <br>
        <div id="question-parent">
            @if(count($data->questions ?? []))
            @foreach ($data->questions as $key => $object)
            <div id="ques-{{ ++$key }}" class="p-2" style="background: #cccccc31;">
                <button type="button" class="btn-close pull-right" aria-label="Close"
                    onclick='removeQuestion("{{ $key }}")'></button>
                <Label>Question {{ $key }}.</Label>
                <p></p>
                <input type="text" name="questions[]" class="form-control"
                    placeholder="Enter Question" value="{{ $object }}">
                <p></p>
                <textarea name="answer[]" class="form-control"
                    placeholder="Enter Answer" cols="10"
                    rows="5">{{ $data->answers[$key-1] }}</textarea>
                <br>
            </div>
            @endforeach

            @endif
        </div>
        <hr>

    </form>
    @if(count($data->questions ?? []))
    <form action="{{ url('save-questionAndAnswer') }}" method="post">
        @csrf
        <input type="hidden" name="position" value="{{ $position }}">
        <div id="question-parent">

                <div id="ques-1" class="p-2" style="background: #cccccc31;">
                    <button type="button" class="btn-close pull-right" aria-label="Close"
                        onclick='removeQuestion(1)'></button>
                    <Label>Question 1.</Label>
                    <p></p>
                    <input type="text" name="questions[]" class="form-control"
                        placeholder="Enter Question" value="">
                    <p></p>
                    <textarea name="answer[]" class="form-control" placeholder="Enter Answer"
                        cols="10" rows="5"></textarea>
                    <br>
                </div>

        </div>
        <p></p>
        <a href="javascript:void(0);" onclick="addMoreQuestion();" style="color: blue;"> + Add More Question and Answer</a>
        <p></p>

        <hr>
        <br>
        <button type="submit" class="btn btn-warning pull-right">Save Question And Answer</button>
    </form>
    @endif
</div>


<!-- Place the following <script> and <textarea> tags your HTML's <body> -->
<script>
 tinymce.init({
    selector: 'textarea.tinymce-editor',
    height: window.innerHeight-180,
    menubar: false,
    plugins: [
        'advlist autolink lists link image charmap print preview anchor',
        'searchreplace visualblocks code fullscreen',
        'insertdatetime media table paste code help wordcount', 'image'
    ],
    toolbar: 'undo redo | formatselect | ' +
        'bold italic backcolor | alignleft aligncenter ' +
        'alignright alignjustify | bullist numlist outdent indent | ' +
        'removeformat | help',
    content_css: '//www.tiny.cloud/css/codepen.min.css'
});

var count = "{{ isset($key) ? $key + 1 : 2 }}";
function addMoreQuestion(){
    var html = `
    <div id="ques-`+count+`" class="p-2" style="background: #cccccc31;">
        <button type="button" class="btn-close pull-right" aria-label="Close"
            onclick='removeQuestion(`+count+`)'></button>
        <Label>Question `+count+`.</Label>
        <p></p>
        <input type="text" name="questions[]" class="form-control" placeholder="Enter Question">
        <p></p>
        <textarea name="answer[]" class="form-control" placeholder="Enter Answer" cols="10" rows="5"></textarea>
        <p></p>

        <br>
    </div>
    `;
    $('#question-parent').append(html);
    count++;
}

function removeQuestion(id){
    let check = confirm('Are you sure you want to remove the question and answer?');
   if(check){
       $('#ques-'+id).remove();
   }
}
</script>
