# Papertrail – Text to PDF

A responsive PHP application that converts plain text files into printable PDF documents using FPDF. The redesigned editorial-style interface includes drag-and-drop upload, a text preview and direct PDF downloads.

## Live demo

[Open Papertrail](https://roshan-khatiwada.site.je/Text_2_PDF/)

## Features

- Select or drag and drop `.txt` files
- Preview text and file details before conversion
- Asynchronous conversion with clear feedback
- Download or open the generated PDF
- A4 portrait layout, automatic page breaks and page numbers
- Server-side upload validation and temporary file processing
- Responsive desktop and mobile layout

## Technologies

PHP, FPDF, HTML5, CSS3, JavaScript (Fetch, FormData and Blob APIs), Git and InfinityFree.

## Setup

Place the existing FPDF library in `fpdf/` so `fpdf/fpdf.php` is available. Keep its font files and licence. FPDF is not bundled with this UI upgrade.

```bash
php -S localhost:8000
```

Open http://localhost:8000. For larger files on localhost, use:

```bash
php -d upload_max_filesize=10M -d post_max_size=12M -S localhost:8000
```

## Structure

- `index.php` – upload interface
- `style.css` – responsive styling
- `script.js` – text preview, upload and download workflow
- `converttopdf.php` – validation and FPDF generation
- `fpdf/` – existing FPDF dependency (not included in upgrade)

## Limitations

Supports plain UTF-8 `.txt` files smaller than 10 MB, subject to server limits. FPDF's built-in fonts support ASCII and Windows-1252 characters, not full Unicode; unsupported characters are rejected rather than silently corrupted. The on-screen text preview is illustrative, not an exact PDF rendering. Production deployments need additional resource limits and rate limiting.

## Author

Roshan Khatiwada — software development portfolio.
