<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Turn plain text into a clean, printable PDF document.">
    <title>Papertrail — Text to PDF</title>
    <link rel="stylesheet" href="style.css?v=2">
    <script src="script.js?v=2" defer></script>
</head>

<body>
    <header class="topbar">
        <a class="brand" href="index.php" aria-label="Papertrail home"><svg viewBox="0 0 36 36" fill="none" aria-hidden="true">
                <rect width="36" height="36" rx="9" fill="currentColor" />
                <path d="M11 8h10l6 6v14H11V8Z" stroke="#fff9ef" stroke-width="1.6" stroke-linejoin="round" />
                <path d="M21 8v7h6M15 19h8m-8 4h8" stroke="#fff9ef" stroke-width="1.5" stroke-linecap="round" />
            </svg><span>papertrail<span class="brand-dot">.</span></span></a>
        <div class="header-note">A document utility <span class="tiny-dot"></span> PHP + FPDF</div>
    </header>
    <main class="workspace">
        <section class="intro" aria-labelledby="title">
            <div class="eyebrow"><span>01</span> / DOCUMENT TOOLS</div>
            <h1 id="title">From plain text<br>to <em>paper.</em></h1>
            <p>Turn your notes, drafts and text files into clean, printable PDFs. No complicated formatting, just your words on a page.</p>
        </section>
        <section class="studio" aria-label="Text to PDF converter">
            <div class="controls">
                <div class="section-heading"><span class="step">01</span>
                    <div>
                        <h2>Choose your text</h2>
                        <p>Start with a plain text file.</p>
                    </div>
                </div>
                <form id="convert-form" action="converttopdf.php" method="post" enctype="multipart/form-data">
                    <label class="dropzone" id="dropzone" for="file">
                        <input type="file" name="file" id="file" accept=".txt,text/plain" required>
                        <svg class="upload-icon" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                            <rect x="1" y="1" width="46" height="46" rx="14" fill="#f1e7da" />
                            <path d="M24 30V13m-7 7 7-7 7 7M13 30v6h22v-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span class="drop-title">Drop your text file here</span>
                        <span class="drop-sub">or <span class="browse">browse files</span></span>
                        <span class="file-limit">.TXT ONLY &nbsp;·&nbsp; UP TO 10 MB*</span>
                    </label>
                    <div class="file-row" id="file-row" hidden>
                        <span class="file-mark" aria-hidden="true">TXT</span>
                        <div class="file-info"><strong id="file-name"></strong><span id="file-size"></span></div><button type="button" class="remove" id="remove-file" aria-label="Remove selected file">×</button>
                    </div>
                    <div class="settings"><span><strong>Output</strong> PDF document</span><span class="format">A4 · Portrait</span></div>
                    <p class="notice" id="status" role="status" aria-live="polite" hidden></p>
                    <button type="submit" class="primary" id="convert-button"><span>Convert to PDF</span><svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg></button>
                    <div class="download-actions" id="download-actions" hidden><a id="download-link" class="download" download="converted.pdf">Download PDF <span aria-hidden="true">↓</span></a><a id="open-link" target="_blank" rel="noopener">Open PDF ↗</a></div>
                    <noscript>
                        <p class="small-note">JavaScript is disabled. You can still upload and convert using the form.</p>
                    </noscript>
                </form>
                <p class="small-note">*Your hosting server may impose a lower upload limit. Files are processed temporarily; the app does not keep a permanent copy.</p>
            </div>
            <div class="preview" aria-label="Text preview">
                <div class="preview-head">
                    <div class="section-heading"><span class="step">02</span>
                        <div>
                            <h2>On the page</h2>
                            <p>Preview your text before converting.</p>
                        </div>
                    </div><span class="preview-tag" id="preview-tag">SAMPLE</span>
                </div>
                <div class="paper-wrap">
                    <div class="paper">
                        <div class="paper-top"><span>TEXT DOCUMENT</span><span>PREVIEW</span></div>
                        <div class="paper-content" id="paper-content">
                            <h3>A little less noise.</h3>
                            <p>Every great idea starts with a few words. A note, a thought, a simple line of text.</p>
                            <p>Papertrail gives those words a place to live — a clean document, ready to read, print or share.</p>
                            <p>Choose a text file to see its contents here.</p>
                        </div>
                        <div class="paper-bottom"><span>PLAIN TEXT / PDF</span><span>01</span></div>
                    </div>
                </div>
                <p class="preview-caption" id="preview-caption">Illustrative text preview · PDF pagination may differ.</p>
            </div>
        </section>
        <footer class="footer"><span>Designed &amp; built as a portfolio project · Roshan Khatiwada</span><span>Plain text in. PDF out.</span></footer>
    </main>
</body>

</html>