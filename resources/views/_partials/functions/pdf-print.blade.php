<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   @include('_layouts.sections.branding.ico')
    <title>Print Document</title>
    <style>
        /* Remove margins and padding from the page */
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
        }

        /* Ensure the iframe takes the full size of the viewport */
        iframe {
            display: block; /* Remove inline-block spacing */
            width: 100%;
            height: 100%;
            border: none; /* Remove border around the iframe */
            margin: 0; /* Remove any default margin */
            padding: 0; /* Remove any default padding */
        }
    </style>
</head>
<body>
    <iframe
        id="pdfIframe"
        src="{{ $pdfUrl }}"
        style="width: 100%; height: 100vh; border: none;"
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
