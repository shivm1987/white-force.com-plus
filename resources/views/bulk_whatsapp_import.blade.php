<!-- resources/views/job_import.blade.php -->

<!DOCTYPE html>
<html>
    <head>
        <title>Excel Job Import</title>
    </head>
    <body>

        <h2>Bulk WhatsApp (Hindi Utility) 📤</h2>

        @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
        @endif

        @if(session('failed'))
        <div style="color:red">
            <b>Failed Rows:</b>
            <ul>
                @foreach(session('failed') as $f)
                <li>{{ $f }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('job.import') }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            <input type="file" name="file" required>
            <button type="submit">Upload & Send</button>
        </form>

        <hr>

        <h4>Excel Format:</h4>
        <pre>
name | mobile | position | location | salary
Rahul | 8269417032 | आईटीआई फिटर | पुणे | ₹18,500 + पीएफ + ईएसआईसी
</pre>

    </body>
</html>
