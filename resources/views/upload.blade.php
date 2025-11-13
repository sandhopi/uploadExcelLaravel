<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="{{ asset('document.png') }}" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">

    <title>@yield('title', 'Document Upload')</title>
</head>
<body>
    <h1>Please upload here.</h1>

    <script type="text/javascript" src="//code.jquery.com/jquery-1.10.2.min.js"></script>

    <div class="file-upload">
    <div class="file-select">
        <div class="file-select-button" id="fileName">Choose File</div>
        <div class="file-select-name" id="noFile">No file chosen...</div>
        <input type="file" name="chooseFile" id="chooseFile">
    </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://js.pusher.com/8.3.0/pusher.min.js"></script>

    <div id="status"></div>

    <script>
        const fileInput = document.getElementById('chooseFile');
        const outputDiv = document.getElementById('output');

        fileInput.addEventListener('change', handleFile, false);

        function handleFile(e) {
            const file = e.target.files[0];
            const reader = new FileReader();
            reader.onload = async function(event) {
                const data = new Uint8Array(event.target.result);
                const workbook = XLSX.read(data, { type: 'array' });
                const sheetName = workbook.SheetNames[0];
                const worksheet = workbook.Sheets[sheetName];
                const jsonData = XLSX.utils.sheet_to_json(worksheet, { header: 1 });

                outputDiv.innerHTML = `<pre>${JSON.stringify(jsonData, null, 2)}</pre>`;
                await axios.post('/api/excel-stream', { data: jsonData });
            };
            reader.readAsArrayBuffer(file);

        }

        // Terima broadcast realtime
        Pusher.logToConsole = true;
        const pusher = new Pusher('local', {
            cluster: 'mt1',
            wsHost: '127.0.0.1',
            wsPort: 6001,
            forceTLS: false,
            disableStats: true,
            enabledTransports: ['ws'],
        });
        let channel = pusher.subscribe('excel-data');

        pusher.connection.bind('connected', function() {
            console.log('Terhubung ke Pusher');
        });
        channel.bind_global(function(eventName, data) {
            console.log('📡 Event diterima:', eventName, data);
        });

        channel.bind('excel-status', (e)=> {
            console.log(e)
            let d = new Date();
            if (e.status === 'processing') {
                statusDiv.innerText = d+' Processing...';

            } else if (e.status === 'success') {
                statusDiv.innerText = d+' Finished!';

            } else if (e.status === 'failed') {
                statusDiv.innerText = d+' Failed!';
            }
        });


        pusher.connection.bind('error', function(err) {
            console.error('Pusher error:', err);
        });
    </script>
</body>
</html>
