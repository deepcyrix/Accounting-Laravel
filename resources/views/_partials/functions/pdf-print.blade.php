<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   @include('_layouts.sections.branding.ico')
    <title>Print Document</title>
    <style>
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body>
    <iframe
        id="pdfIframe"
        src="{{ $pdfUrl }}"
        style="display: block;width: 100%; height: 100vh; border: none; margin: 0;padding: 0"
        onload="triggerPrint()">
    </iframe>

    <script>
        function triggerPrint() {
            const iframe = document.getElementById('pdfIframe');
            if (iframe) {
                iframe.contentWindow.focus(); // Focus is necessary for some browsers
                iframe.contentWindow.print(); // Trigger print dialog
            }
        }
    </script>
</body>
</html>
