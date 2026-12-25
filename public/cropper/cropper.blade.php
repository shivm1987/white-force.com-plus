<link rel="stylesheet" href="{{ url('cropper/css/cropper.min.css') }}">
<link rel="stylesheet" href="{{ url('cropper/css/main.css') }}">
<script src="{{ url('cropper/js/cropper.min.js') }}"></script>
<script src="{{ url('cropper/js/Global.js') }}"></script>
<script type="text/javascript">
    $(document).ready(function() {
        var urlPath = "{{ Request::route()->getName() }}"
        var result = $('.result'),
            img_result = $('.img-result'),
            img_w = $('.img-w'),
            img_h = $('.img-h'),
            options = $('.options'),
            save = $('.save'),
            cropped = $('.cropped'),
            dwn = $('.download'),
            upload = $('#file-input'),
            cropper = '';
        var roundedCanvas;

        $('#file-input').change(function(e) {
            if (e.target.files.length) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    if (e.target.result) {
                        var img = document.createElement('img');
                        img.id = 'image';
                        img.src = e.target.result;
                        result.children().remove();
                        result.append(img);
                        options.removeClass('hide');
                        cropper = new Cropper(img);
                        cropper.setAspectRatio(1.1 / 1); //Set Image Size From Here (Define Ratio)
                        if (urlPath == 'edit-profile' || urlPath == 'admin.user.edit' || urlPath ==
                            'admin.testimonial.create' || urlPath == 'admin.testimonial.edit') {
                            cropper.setAspectRatio(1 / 1); //Set Image Size From Here (Define Ratio)
                        }
                        if (urlPath == 'admin.home-slider.create' || urlPath ==
                            'admin.home-slider.edit') {
                            cropper.setAspectRatio(1920 / 1080);
                        }

                        $('#cropbtn_setting').find('.btn').removeAttr("disabled");
                        $('#btncrop_download').attr("disabled", "true");
                        $('#save_toserver').attr("disabled", "true");
                        save.removeAttr("disabled");
                        $('#btn_RotateLeft').click(function() {
                            cropper.rotate(90);
                        });
                        $('#btn_RotateRight').click(function() {
                            cropper.rotate(-90);
                        });
                        $('#btn_RotateReset').click(function() {
                            cropper.reset();
                        });
                        $('#btn_Compresed').click(function() {});
                    }
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });
        $('#save').click(function(e) {
            e.preventDefault();
            var imgSrc = cropper.getCroppedCanvas({
                width: img_w.value // input value
            }).toDataURL();
            cropped.removeClass('hide');
            img_result.removeClass('hide');
            cropped.attr('src', imgSrc);
            dwn.removeClass('hide');
            dwn.download = 'imagename.png';
            dwn.attr('href', imgSrc);
            $('#btncrop_download').removeAttr("disabled");
            $('#save_toserver').removeAttr("disabled");
        });

    });

    $(document).ready(function() {
        $(document).on('change', '.btn-file :file', function() {
            var input = $(this),
                label = input.val().replace(/\\/g, '/').replace(/.*\//, '');
            input.trigger('fileselect', [label]);
        });

        $('.btn-file :file').on('fileselect', function(event, label) {

            var input = $(this).parents('.input-group').find(':text'),
                log = label;

            if (input.length) {
                input.val(log);
            } else {
                if (log) alert(log);
            }

        });

        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('#img-upload').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        $("#imgInp").change(function() {
            readURL(this);
        });
    });

    function upload_profile() {
        $('#modal_crop').modal('toggle');
        $('.modal-backdrop').removeClass('show').addClass('hide');
        var file = $('#image_frout').attr('src');
        $('#myresultimage').attr('src', file);
        $('#myimage').val(file);
    }


    $('#save').click(function(e) {
        e.preventDefault();

        var canvas = cropper.getCroppedCanvas();

        var width = canvas.width;
        var height = canvas.height;

        // Show size
        $('#img-size').html("Image Size: " + width + " x " + height);

        // Min size rule
        if (width < 225 || height < 465) {
            alert("Minimum size required: 225 x 465");
            return false;
        }

        var imgSrc = canvas.toDataURL();
        cropped.removeClass('hide');
        img_result.removeClass('hide');
        cropped.attr('src', imgSrc);
    });
</script>
<div class="col-sm-12">
    <div class="modal" id="modal_crop">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Crop Your Image</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <main class="page">
                        <div class="box">
                            <label for="">Select Image (<small>File Size Only <b>8 MB Max </b>
                                    *</small>)</label>

                            <div class="input-group">
                                <input type="file" class="form-control" id="file-input" name="file+"
                                    onchange="ChangeSetImage(this, image_frout, file_text_frount);">
                                <input type="text" id="file_text_frount" class="form-control" style="display: none"
                                    readonly="">
                            </div>
                            {{-- <img src="{{ url('public/images/testimonials/').'/'.$data->image }}" class="img-fluid img-thumbnail" width="150"> --}}
                            <div class="d-flex">

                            </div>
                            <p class="note_forcrop">

                            </p>
                        </div>
                        <div class="box-2">
                            <div class="result">
                                <img class="cropped" id="image_frout1" src="{{ url('front-end/assets/notfound.gif') }}"
                                    alt="">
                            </div>
                        </div>
                        <div class="box-2 img-result hide">
                            <img class="cropped" id="image_frout" src="" alt="">
                        </div>
                        <div class="box" id="cropbtn_setting">

                        </div>
                    </main>
                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-success save btn-c" id="save" disabled="disabled"><i
                            class="mdi mdi-crop basic_icon_margin"></i>Crop It!
                    </button>
                    <button type="button" onclick="upload_profile();" class="btn btn-primary btn-c" disabled="disabled"
                        id="save_toserver" disabled="disabled"><i
                            class="mdi mdi-account-check basic_icon_margin"></i>Set
                    </button>
                    {{-- <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button> --}}
                </div>

            </div>
        </div>
    </div>
    <input type="hidden" name="imageBaseString" id="myimage">
    <div class="col-sm-12">
        <div class="upload_image_box">
            <div class="upload_caption">
                <small><b> Upload photos from your computer</b></small>
            </div>
            <div class="btn-group" data-toggle="modal" data-target="#modal_crop">
                <button type="button" class="btn  btn-success btn-sm res_btn">Browse Photo
                </button>
            </div>
            <hr>
            <div class="upload_caption">
            </div>
            <div class="btn-group" data-toggle="modal" data-target="#modal_crop">

            </div>
            <br>
        </div>

    </div>
    <div class="box-2 img-result hide">
        <p id="img-size"></p>
        <img class="cropped" id="image_frout" src="" alt="">
    </div>
</div>
