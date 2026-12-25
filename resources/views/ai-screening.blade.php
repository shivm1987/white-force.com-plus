<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>AI Candidate Screening</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f5f6fa;
            }

            .container {
                width: 600px;
                margin: 40px auto;
                background: #fff;
                padding: 25px;
                border-radius: 8px;
            }

            .question {
                font-size: 18px;
                margin-bottom: 20px;
            }

            .options button {
                display: block;
                width: 100%;
                padding: 10px;
                margin-bottom: 10px;
                border: 1px solid #ddd;
                background: #f1f1f1;
                cursor: pointer;
                border-radius: 5px;
            }

            .options button:hover {
                background: #4f46e5;
                color: #fff;
            }

            .hidden {
                display: none;
            }

            .success {
                color: green;
                font-weight: bold;
                text-align: center;
            }
        </style>
    </head>
    <body>

        <div class="container">

            {{-- Upload Section --}}
            <form id="startForm" enctype="multipart/form-data">
                @csrf
                <h2>Upload Job Description (PDF)</h2>
                <input type="file" name="jd_pdf" required>
                <br><br>
                <button type="submit">Start Screening</button>
            </form>

            {{-- Chat Section --}}
            <div id="chatBox" class="hidden">
                <div class="question" id="question"></div>
                <div class="options" id="options"></div>
            </div>

            {{-- Finish Message --}}
            <div id="finishBox" class="hidden success">
                Screening completed. Thank you for your time 🙏
            </div>

        </div>

        <script>
            let SESSION_ID = null;

    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Start screening
    document.getElementById('startForm').addEventListener('submit', function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        fetch("{{ url('/ai/start-screening') }}", {
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': csrf
            },
            body: formData
        })
        .then(res => res.json())
        .then(response => {
            SESSION_ID = response.id;
            document.getElementById('startForm').classList.add('hidden');
            document.getElementById('chatBox').classList.remove('hidden');
            renderQuestion(response);
        });
    });

    // Render question + options
    function renderQuestion(response) {
        if (response.scope.chatFinished === true) {
            document.getElementById('chatBox').classList.add('hidden');
            document.getElementById('finishBox').classList.remove('hidden');
            return;
        }

        document.getElementById('question').innerText = response.data.content;

        let html = '';
        response.data.options.forEach(option => {
            html += `<button onclick="sendReply('${option}')">${option}</button>`;
        });

        document.getElementById('options').innerHTML = html;
    }

    // Send reply
    function sendReply(answer) {
        fetch("{{ url('/ai/reply-screening') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrf
            },
            body: JSON.stringify({
                session_id: SESSION_ID,
                message: answer
            })
        })
        .then(res => res.json())
        .then(renderQuestion);
    }
        </script>

    </body>
</html>
