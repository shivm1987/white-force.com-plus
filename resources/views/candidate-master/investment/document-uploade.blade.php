<div class="modal-dialog">
    <div class="modal-content" style="border-radius:10px !important;">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="staticBackdropLabel">{{ $investor->name ?? '-' }}</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ url('candidate-master/uploade-document', $investor->id) }}" method="post"
            enctype="multipart/form-data">@csrf
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-12">
                        <lable>Document Name</lable>
                        <input name="name" class="form-control" type="text">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12">
                        <lable>Document Uploade</lable>
                        <input name="doc_file" class="form-control" type="file">
                    </div>
                </div>

                <center><button class="btn btn-primary mt-3">Submit</button>
                    <center>
            </div>
        </form>
    </div>
</div>
