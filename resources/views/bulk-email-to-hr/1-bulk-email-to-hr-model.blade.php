    <link href="{{ url('assets/css/jobpoststyle.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>

    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Bulk Email To Hr</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ url('bulk-email-to-hr') }}" method="POST" enctype="multipart/form-data">@csrf
                <div class="modal-body" style="max-height: calc(100vh - 200px); overflow-y: auto; border-radius:10px;">


                    <div class="row align-items-center mb-3">
                        <div class="col-sm-2">
                            <label for="subject" class="col-form-label">Subject</label>
                        </div>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="subject" id="subject"
                                placeholder="Enter subject ...">
                        </div>
                    </div>

                    <div class="row align-items-center mb-3">
                        <div class="col-sm-2">
                            <label for="email_to" class="col-form-label">Email To</label>
                        </div>
                        <div class="col-sm-10">
                            <input id="email_to" name="email_to" placeholder="Enter recipient emails"
                                class="form-control">
                        </div>
                    </div>



                    <div class="row align-items-center mb-3">
                        <div class="col-sm-2">
                            <label for="subject" class="col-form-label">CC</label>
                        </div>
                        <div class="col-sm-10">
                                <input id="cc" name="cc" placeholder="Enter CC emails" class="form-control">
                        </div>
                    </div>

                    <div class="row align-items-start">
                        <div class="col-sm-2">
                            <label for="email_sms" class="col-form-label">Email SMS</label>
                        </div>
                        <div class="col-sm-10">
                            <input type="hidden" name="email_sms" id="email_sms">
                            <div id="div_editor1"></div>
                        </div>
                    </div>

                    <input type="hidden" name="pipeline_id" id="pipeline_id" value="{{ implode(',', $pipelineIds) }}">
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Send</button>
                </div>

            </form>
        </div>
    </div>

    <link rel="stylesheet" href="{{ url('assets/texteditor/rte_theme_default.css') }}" />
    <script type="text/javascript" src="{{ url('assets/texteditor/rte.js') }}"></script>
    <script type="text/javascript" src="{{ url('assets/texteditor/all_plugins.js') }}"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"
        integrity="sha512-rstIgDs0xPgmG6RX1Aba4KV5cWJbAMcvRCVmglpam9SoHZiUCyQVDdH2LPlxoHtrv17XWblE/V/PP+Tr04hbtA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link href="https://white-force.com/onrole/assets/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        var editor1 = new RichTextEditor("#div_editor1");
        editor1.attachEvent("change", function() {
            document.getElementById("email_sms").value = editor1.getHTMLCode();
        });
    </script>
